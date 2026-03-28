<?php

namespace Models;

use Core\Model;
use Exception;
use PDO;

class SaleManager extends Model {
    public function recordSale($seller_id, $items, $total_price) {
        $this->db->beginTransaction();
        try {
            // 1. Insert into sales table
            $stmt = $this->db->prepare("INSERT INTO sales (seller_id, total_price) VALUES (:seller_id, :total_price)");
            $stmt->execute([
                'seller_id' => $seller_id,
                'total_price' => $total_price
            ]);
            $sale_id = $this->db->lastInsertId();

            // 2. Insert into sale_items and decrement stock
            $productModel = new Product();
            foreach ($items as $item) {
                // $item: {product_id, quantity, unit_price}
                $stmt = $this->db->prepare("INSERT INTO sale_items (sale_id, product_id, quantity, unit_price) 
                                           VALUES (:sale_id, :product_id, :quantity, :unit_price)");
                $stmt->execute([
                    'sale_id' => $sale_id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price']
                ]);

                // Update stock
                if (!$productModel->decrementStock($item['product_id'], $item['quantity'])) {
                    throw new Exception("Stock insuffisant pour le produit ID: " . $item['product_id']);
                }
            }

            $this->db->commit();
            return $sale_id;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function getSalesHistory($user_id = null) {
        $sql = "SELECT s.*, u.full_name as seller_name 
                FROM sales s 
                LEFT JOIN users u ON s.seller_id = u.id";
        $params = [];
        if ($user_id) {
            $sql .= " WHERE s.seller_id = :user_id";
            $params['user_id'] = $user_id;
        }
        $sql .= " ORDER BY s.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getSaleDetails($sale_id) {
        $stmt = $this->db->prepare("SELECT si.*, p.name as product_name 
                                    FROM sale_items si 
                                    LEFT JOIN products p ON si.product_id = p.id 
                                    WHERE si.sale_id = :sale_id");
        $stmt->execute(['sale_id' => $sale_id]);
        return $stmt->fetchAll();
    }

    public function getTotalRevenue() {
        $stmt = $this->db->query("SELECT SUM(total_price) as total FROM sales");
        return $stmt->fetch()['total'] ?? 0;
    }

    /**
     * Get statistics for the dashboard
     */
    public function getDashboardStats() {
        // Daily Revenue (Today)
        $today = date('Y-m-d');
        $stmt = $this->db->prepare("SELECT SUM(total_price) as total FROM sales WHERE DATE(created_at) = :today");
        $stmt->execute(['today' => $today]);
        $daily = $stmt->fetch()['total'] ?? 0;

        // Monthly Revenue
        $month = date('Y-m');
        $stmt = $this->db->prepare("SELECT SUM(total_price) as total FROM sales WHERE created_at LIKE :month");
        $stmt->execute(['month' => "$month%"]);
        $monthly = $stmt->fetch()['total'] ?? 0;

        // Sales count today
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM sales WHERE DATE(created_at) = :today");
        $stmt->execute(['today' => $today]);
        $salesToday = $stmt->fetch()['count'] ?? 0;

        return [
            'daily_revenue' => $daily,
            'monthly_revenue' => $monthly,
            'sales_today_count' => $salesToday
        ];
    }

    /**
     * Get top selling products
     */
    public function getTopProducts($limit = 5) {
        $sql = "SELECT p.name, SUM(si.quantity) as total_sold, SUM(si.quantity * si.unit_price) as total_revenue
                FROM sale_items si
                JOIN products p ON si.product_id = p.id
                GROUP BY si.product_id
                ORDER BY total_sold DESC
                LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
