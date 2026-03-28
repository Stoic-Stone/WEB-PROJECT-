<?php

namespace Controllers;

use Core\Controller;
use Models\Product;

class SupplierController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        if ($_SESSION['role'] !== 'supplier') {
            $this->redirect('/admin/dashboard');
        }
    }

    public function inventory() {
        $productModel = new Product();
        // For a full implementation, the user should be linked to a supplier_id in the DB.
        // For this demo, we'll show all products that have a non-null supplier (or all if simplified)
        // Ideally: $products = $productModel->findBySupplier($_SESSION['supplier_id']);
        $products = $productModel->getAll(); 

        $this->view('supplier/inventory', ['products' => $products]);
    }
}
