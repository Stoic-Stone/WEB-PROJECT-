<?php

namespace Controllers;

use Core\Controller;

class HomeController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
        }

        switch ($_SESSION['role']) {
            case 'admin':
                $this->redirect('admin/dashboard');
                break;
            case 'seller':
                $this->redirect('sales/new');
                break;
            case 'supplier':
                $this->redirect('supplier/inventory');
                break;
            default:
                $this->redirect('login');
        }
    }
}
