<?php
namespace Controllers;
use Core\Controller;

class Auth extends Controller {
    
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function index() {
        $this->login();
    }

    public function login() {
        // Init data
        $data = [
            'username' => '',
            'password' => '',
            'username_err' => '',
            'password_err' => ''
        ];

        // Check if form submitted
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Process form
            $data['username'] = trim($_POST['username']);
            $data['password'] = trim($_POST['password']);

            // Validate
            if(empty($data['username'])) { 
                $data['username_err'] = 'Please enter username'; 
            }
            if(empty($data['password'])) { 
                $data['password_err'] = 'Please enter password'; 
            }

            if(empty($data['username_err']) && empty($data['password_err'])) {
                $loggedInUser = $this->userModel->login($data['username'], $data['password']);

                if($loggedInUser) {
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['password_err'] = 'Password incorrect or user not found';
                    $this->view('auth/login', $data);
                }
            } else {
                $this->view('auth/login', $data);
            }

        } else {
            $this->view('auth/login', $data);
        }
    }

    public function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['username'] = $user->username;
        $_SESSION['user_role'] = $user->role;
        $_SESSION['api_token'] = $user->api_token;

        $audit = $this->model('Audit');
        $audit->log('login', 'users', $user->id);

        header('Location: ' . URLROOT . '/dashboard');
    }

    public function logout() {
        if(isset($_SESSION['user_id'])) {
            $audit = $this->model('Audit');
            $audit->log('logout', 'users', $_SESSION['user_id']);

            unset($_SESSION['user_id']);
            unset($_SESSION['username']);
            unset($_SESSION['user_role']);
            unset($_SESSION['api_token']);
            session_destroy();
        }
        header('Location: ' . URLROOT . '/auth/login');
    }
}
