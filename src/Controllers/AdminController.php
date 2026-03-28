<?php

namespace Controllers;

use Core\Controller;
use Models\User;
use Models\Product;
use Models\SaleManager;

class AdminController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    public function dashboard() {
        $productModel = new Product();
        $saleManager = new SaleManager();

        $stats = $saleManager->getDashboardStats();
        $inventory = $productModel->getInventoryValuation();

        $data = [
            'title' => 'Dashboard',
            'productCount' => count($productModel->getAll()),
            'lowStock' => $productModel->getLowStock(),
            'revenue' => $saleManager->getTotalRevenue(),
            'stats' => $stats,
            'inventory' => $inventory,
            'topProducts' => $saleManager->getTopProducts(5),
            'recentSales' => array_slice($saleManager->getSalesHistory(), 0, 5)
        ];

        $this->view('admin/dashboard', $data);
    }

    public function listUsers() {
        if ($_SESSION['role'] !== 'admin') {
            $this->redirect('/admin/dashboard');
        }

        $userModel = new User();
        $users = $userModel->getAll();

        $this->view('admin/users', ['users' => $users]);
    }

    public function deleteUser() {
        if ($_SESSION['role'] !== 'admin') {
            $this->redirect('/admin/dashboard');
        }
        $id = $_GET['id'] ?? null;
        if ($id) {
            $userModel = new User();
            $userModel->delete($id);
        }
        $this->redirect('/admin/users');
    }
}
