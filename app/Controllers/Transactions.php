<?php
namespace Controllers;
use Core\Controller;

class Transactions extends Controller {
    private $transactionModel;
    private $itemModel;
    private $auditModel;

    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/auth/login');
        }
        $this->transactionModel = $this->model('Transaction');
        $this->itemModel = $this->model('Item');
        $this->auditModel = $this->model('Audit');
    }

    public function index() {
        $transactions = $this->transactionModel->getRecentTransactions(100);
        $this->view('transactions/index', ['transactions' => $transactions]);
    }

    public function view_details($id) {
        $transaction = $this->transactionModel->getTransactionById($id);
        if($transaction) {
            $this->view('transactions/view', ['transaction' => $transaction]);
        } else {
            header('Location: ' . URLROOT . '/transactions');
        }
    }

    public function export() {
        $transactions = $this->transactionModel->getRecentTransactions(1000); // Export up to 1000
        
        $filename = "transactions_history_" . date('Ymd') . ".csv";
        
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        
        $file = fopen('php://output', 'w');
        
        $header = array("Transaction ID", "Type", "Reference No", "Total Items", "Total Price", "Handled By User", "Date");
        fputcsv($file, $header);
        
        foreach($transactions as $tx) {
            $row = array(
                $tx->id,
                $tx->type,
                $tx->reference_no,
                $tx->total_items,
                $tx->total_price,
                $tx->user_name,
                $tx->created_at
            );
            fputcsv($file, $row);
        }
        
        fclose($file);
        exit;
    }

    public function create() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            
            // Check if cart is empty
            if(empty($_SESSION['cart'])) {
                die('Cart is empty');
            }

            $type = $_POST['type'];
            $reference_no = trim($_POST['reference_no']);
            $total_items = 0;
            $total_price = 0;
            $items = [];

            foreach($_SESSION['cart'] as $item_id => $details) {
                $total_items += $details['quantity'];
                $total_price += ($details['price'] * $details['quantity']);
                $items[] = [
                    'item_id' => $item_id,
                    'quantity' => $details['quantity'],
                    'price' => $details['price']
                ];
            }

            $data = [
                'user_id' => $_SESSION['user_id'],
                'type' => $type,
                'total_items' => $total_items,
                'total_price' => $total_price,
                'reference_no' => $reference_no
            ];

            $transaction_id = $this->transactionModel->createTransaction($data, $items);

            if($transaction_id) {
                $this->auditModel->log('create', 'transactions', $transaction_id, null, $data);
                unset($_SESSION['cart']);
                header('Location: ' . URLROOT . '/transactions/view_details/' . $transaction_id);
            } else {
                die('Transaction failed over insufficient stock or database error.');
            }

        } else {
            if(!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            $items = $this->itemModel->getItems();
            $data = [
                'items' => $items,
                'cart' => $_SESSION['cart']
            ];
            $this->view('transactions/create', $data);
        }
    }

    // Ajax Cart Actions
    public function add_to_cart() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $item_id = $_POST['item_id'];
            $quantity = $_POST['quantity'];
            
            $item = $this->itemModel->getItemById($item_id);
            if($item) {
                if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
                
                if(isset($_SESSION['cart'][$item_id])) {
                    $_SESSION['cart'][$item_id]['quantity'] += $quantity;
                } else {
                    $_SESSION['cart'][$item_id] = [
                        'name' => $item->name,
                        'price' => $item->price,
                        'quantity' => $quantity,
                        'current_stock' => $item->quantity
                    ];
                }
                echo json_encode(['status' => 'success']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Item not found']);
            }
        }
    }

    public function remove_from_cart() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $item_id = $_POST['item_id'];
            if(isset($_SESSION['cart'][$item_id])) {
                unset($_SESSION['cart'][$item_id]);
                echo json_encode(['status' => 'success']);
            }
        }
    }

    public function get_cart_html() {
        if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
            echo "<tr><td colspan='5' class='text-center'>Cart is empty</td></tr>";
            return;
        }

        $total = 0;
        foreach($_SESSION['cart'] as $id => $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            echo "<tr>
                    <td>{$item['name']}</td>
                    <td>{$item['price']}</td>
                    <td>{$item['quantity']}</td>
                    <td>{$subtotal}</td>
                    <td><button type='button' class='btn btn-sm btn-danger' onclick='removeFromCart({$id})'><i class='bi bi-trash'></i></button></td>
                  </tr>";
        }
        echo "<tr><th colspan='3'>Total</th><th colspan='2'>{$total}</th></tr>";
    }

    public function search_barcode() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $barcode = trim($_POST['barcode']);
            $item = $this->itemModel->searchItemByCode($barcode);
            if($item) {
                echo json_encode(['status' => 'success', 'item' => $item]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Item not found']);
            }
        }
    }
}
