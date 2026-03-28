<?php

namespace Models;

use Core\Model;
use PDO;

class Product extends Model {
    public function getAll() {
        $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                ORDER BY p.name ASC";
        return $this->db->query($sql)->fetchAll();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT p.*, c.name as category_name, s.name as supplier_name 
                                    FROM products p 
                                    LEFT JOIN categories c ON p.category_id = c.id 
                                    LEFT JOIN suppliers s ON p.supplier_id = s.id 
                                    WHERE p.id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $sql = "INSERT INTO products (name, description, purchase_price, selling_price, category_id, supplier_id, stock_quantity, alert_threshold) 
                VALUES (:name, :description, :purchase_price, :selling_price, :category_id, :supplier_id, :stock_quantity, :alert_threshold)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function update($id, $data) {
        $fields = [];
        foreach ($data as $key => $value) {
            $fields[] = "$key = :$key";
        }
        $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = :id";
        $data['id'] = $id;
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function decrementStock($id, $quantity) {
        $stmt = $this->db->prepare("UPDATE products SET stock_quantity = stock_quantity - :q1 WHERE id = :id AND stock_quantity >= :q2");
        return $stmt->execute(['id' => $id, 'q1' => $quantity, 'q2' => $quantity]);
    }

    public function getLowStock() {
        $stmt = $this->db->query("SELECT * FROM products WHERE stock_quantity <= alert_threshold");
        return $stmt->fetchAll();
    }

    public function search($query, $category_id = null, $supplier_id = null) {
        $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                LEFT JOIN suppliers s ON p.supplier_id = s.id 
                WHERE p.name LIKE :query";
        $params = ['query' => "%$query%"];
        
        if ($category_id) {
            $sql .= " AND p.category_id = :category_id";
            $params['category_id'] = $category_id;
        }
        if ($supplier_id) {
            $sql .= " AND p.supplier_id = :supplier_id";
            $params['supplier_id'] = $supplier_id;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Get total valuation of current inventory
     */
    public function getInventoryValuation() {
        $sql = "SELECT 
                    SUM(stock_quantity * purchase_price) as total_cost,
                    SUM(stock_quantity * selling_price) as total_value,
                    SUM(stock_quantity * (selling_price - purchase_price)) as potential_profit
                FROM products";
        return $this->db->query($sql)->fetch();
    }

    /**
     * Get product distribution by category
     */
    public function getCategoryStats() {
        $sql = "SELECT c.name, COUNT(p.id) as product_count, SUM(p.stock_quantity) as total_stock
                FROM categories c
                LEFT JOIN products p ON c.id = p.category_id
                GROUP BY c.id";
        return $this->db->query($sql)->fetchAll();
    }
}
