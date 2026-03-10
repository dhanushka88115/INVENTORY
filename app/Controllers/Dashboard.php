<?php
namespace Controllers;
use Core\Controller;

class Dashboard extends Controller {
    
    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/auth/login');
        }
    }

    public function index() {
        $itemModel = $this->model('Item');
        $transactionModel = $this->model('Transaction');
        $auditModel = $this->model('Audit');

        $data = [
            'total_items' => $itemModel->getTotalCount(),
            'total_issued' => $transactionModel->getTotalIssuedItems(),
            'low_stock_items' => $itemModel->getLowStockItems(),
            'recent_transactions' => $transactionModel->getRecentTransactions(5),
            'recent_audits' => $auditModel->getLatestLogs(5)
        ];

        $this->view('dashboard/index', $data);
    }
}
