<?php
namespace Controllers;
use Core\Controller;

class Categories extends Controller {
    private $categoryModel;
    private $auditModel;

    public function __construct() {
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/auth/login');
        }
        $this->categoryModel = $this->model('Category');
        $this->auditModel = $this->model('Audit');
    }

    public function index() {
        $categories = $this->categoryModel->getCategories();
        $this->view('categories/index', ['categories' => $categories]);
    }

    public function add() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description'])
            ];

            $id = $this->categoryModel->addCategory($data);
            if($id) {
                $this->auditModel->log('create', 'categories', $id, null, $data);
                header('Location: ' . URLROOT . '/categories');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function edit() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);
            $data = [
                'id' => trim($_POST['id']),
                'name' => trim($_POST['name']),
                'description' => trim($_POST['description'])
            ];

            $old_data = $this->categoryModel->getCategoryById($data['id']);

            if($this->categoryModel->updateCategory($data)) {
                $this->auditModel->log('update', 'categories', $data['id'], $old_data, $data);
                header('Location: ' . URLROOT . '/categories');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function delete($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $old_data = $this->categoryModel->getCategoryById($id);

            if($this->categoryModel->deleteCategory($id)) {
                $this->auditModel->log('delete', 'categories', $id, $old_data, null);
                header('Location: ' . URLROOT . '/categories');
            } else {
                die('Something went wrong');
            }
        }
    }
}
