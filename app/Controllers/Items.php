<?php
namespace Controllers;
use Core\Controller;

class Items extends Controller {
    private $itemModel;
    private $categoryModel;
    private $auditModel;

    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/auth/login');
        }
        $this->itemModel = $this->model('Item');
        $this->categoryModel = $this->model('Category');
        $this->auditModel = $this->model('Audit');
    }

    public function index() {
        // Handle search
        $term = isset($_GET['search']) ? $_GET['search'] : '';
        $cat_id = isset($_GET['category']) ? $_GET['category'] : '';

        if($term != '' || $cat_id != '') {
            $items = $this->itemModel->search($term, $cat_id);
        } else {
            $items = $this->itemModel->getItems();
        }

        $data = [
            'items' => $items,
            'categories' => $this->categoryModel->getCategories(),
            'search' => $term,
            'cat_selected' => $cat_id
        ];

        $this->view('items/index', $data);
    }

    public function export() {
        $items = $this->itemModel->getItems();
        
        $filename = "inventory_items_" . date('Ymd') . ".csv";
        
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");
        
        $file = fopen('php://output', 'w');
        
        $header = array("ID", "SKU", "Barcode", "Name", "Category", "Quantity", "Min Stock Level", "Price", "Supplier", "Date Added");
        fputcsv($file, $header);
        
        foreach($items as $item) {
            $row = array(
                $item->id,
                $item->sku,
                $item->barcode,
                $item->name,
                $item->category_name,
                $item->quantity,
                $item->min_stock_level,
                $item->price,
                $item->supplier,
                $item->created_at
            );
            fputcsv($file, $row);
        }
        
        fclose($file);
        exit;
    }

    public function add() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'name' => trim($_POST['name']),
                'category_id' => trim($_POST['category_id']),
                'sku' => trim($_POST['sku']),
                'barcode' => trim($_POST['barcode']),
                'quantity' => trim($_POST['quantity']),
                'min_stock_level' => trim($_POST['min_stock_level']),
                'price' => trim($_POST['price']),
                'supplier' => trim($_POST['supplier'])
            ];

            $id = $this->itemModel->addItem($data);
            if($id) {
                $this->auditModel->log('create', 'items', $id, null, $data);
                header('Location: ' . URLROOT . '/items');
            } else {
                die('Something went wrong');
            }
        } else {
            $data = [
                'categories' => $this->categoryModel->getCategories()
            ];
            $this->view('items/add', $data);
        }
    }

    public function edit($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Sanitize
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'name' => trim($_POST['name']),
                'category_id' => trim($_POST['category_id']),
                'sku' => trim($_POST['sku']),
                'barcode' => trim($_POST['barcode']),
                'quantity' => trim($_POST['quantity']),
                'min_stock_level' => trim($_POST['min_stock_level']),
                'price' => trim($_POST['price']),
                'supplier' => trim($_POST['supplier'])
            ];

            $old_data = $this->itemModel->getItemById($id);

            if($this->itemModel->updateItem($data)) {
                $this->auditModel->log('update', 'items', $id, $old_data, $data);
                header('Location: ' . URLROOT . '/items');
            } else {
                die('Something went wrong');
            }
        } else {
            $item = $this->itemModel->getItemById($id);
            $categories = $this->categoryModel->getCategories();

            $data = [
                'item' => $item,
                'categories' => $categories
            ];

            $this->view('items/edit', $data);
        }
    }

    public function delete($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $old_data = $this->itemModel->getItemById($id);

            if($this->itemModel->deleteItem($id)) {
                $this->auditModel->log('delete', 'items', $id, $old_data, null);
                header('Location: ' . URLROOT . '/items');
            } else {
                die('Something went wrong');
            }
        } else {
            header('Location: ' . URLROOT . '/items');
        }
    }
}
