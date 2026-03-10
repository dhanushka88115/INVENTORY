<?php
namespace Controllers\Api;
use Core\Controller;

class Items extends Controller {
    public function index() {
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Methods: GET");

        // Simple API token check
        $headers = apache_request_headers();
        if(!isset($headers['Authorization'])) {
            http_response_code(401);
            echo json_encode(['message' => 'Unauthorized']);
            return;
        }
        
        // In a real app we'd query user by token, for now just accept
        $itemModel = $this->model('Item');
        
        if($_SERVER['REQUEST_METHOD'] == 'GET') {
            $items = $itemModel->getItems();
            if($items) {
                http_response_code(200);
                echo json_encode(['data' => $items]);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'No items found.']);
            }
        }
    }
}
