<?php

namespace Controllers;

use Core\Controller;
use Models\Product;
use Models\SaleManager;
use Exception;

class SalesController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
    }

    public function newSale() {
        $productModel = new Product();
        $products = $productModel->getAll();

        $this->view('sales/new', ['products' => $products]);
    }

    public function submitSale() {
        // This is usually an AJAX request for better UX.
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (!$data || empty($data['items'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Vente invalide']);
            return;
        }

        $saleManager = new SaleManager();
        try {
            $sale_id = $saleManager->recordSale($_SESSION['user_id'], $data['items'], $data['total_price']);
            echo json_encode(['success' => true, 'sale_id' => $sale_id]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function history() {
        $saleManager = new SaleManager();
        $history = $saleManager->getSalesHistory($_SESSION['role'] === 'seller' ? $_SESSION['user_id'] : null);

        $this->view('sales/history', ['history' => $history]);
    }
}
