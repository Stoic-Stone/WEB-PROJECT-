<?php

namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\Category;
use Models\Supplier;

class ProductController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        if ($_SESSION['role'] !== 'admin') {
            $this->redirect('/admin/dashboard');
        }
    }

    public function index() {
        $productModel = new Product();
        $products = $productModel->getAll();

        $this->view('products/index', ['products' => $products]);
    }

    public function add() {
        $categoryModel = new Category();
        $supplierModel = new Supplier();
        
        $data = [
            'title' => 'Ajouter un Produit',
            'categories' => $categoryModel->getAll(),
            'suppliers' => $supplierModel->getAll()
        ];

        $this->view('products/add', $data);
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productModel = new Product();
            $data = [
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'purchase_price' => $_POST['purchase_price'],
                'selling_price' => $_POST['selling_price'],
                'category_id' => $_POST['category_id'] ?: null,
                'supplier_id' => $_POST['supplier_id'] ?: null,
                'stock_quantity' => $_POST['stock_quantity'],
                'alert_threshold' => $_POST['alert_threshold']
            ];
            $productModel->create($data);
            $this->redirect('/products');
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $productModel = new Product();
            $productModel->delete($id);
        }
        $this->redirect('/products');
    }
}
