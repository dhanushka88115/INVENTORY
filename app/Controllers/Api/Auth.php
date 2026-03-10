<?php
namespace Controllers\Api;
use Core\Controller;

class Auth extends Controller {
    public function index() {
        header("Access-Control-Allow-Origin: *");
        header("Content-Type: application/json; charset=UTF-8");
        header("Access-Control-Allow-Methods: POST");
        header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = json_decode(file_get_contents("php://input"));
            if(isset($data->username) && isset($data->password)) {
                $userModel = $this->model('User');
                $user = $userModel->login($data->username, $data->password);
                
                if($user) {
                    echo json_encode([
                        'message' => 'Login Successful',
                        'token' => $user->api_token, // Ideally a JWT, but using simple token for now
                        'user_id' => $user->id
                    ]);
                } else {
                    http_response_code(401);
                    echo json_encode(['message' => 'Invalid credentials']);
                }
            } else {
                http_response_code(400);
                echo json_encode(['message' => 'Missing username or password']);
            }
        }
    }
}
