<?php
namespace Core;

class Router {
    protected $controller = 'Controllers\Dashboard';
    protected $method = 'index';
    protected $params = [];

    public function dispatch() {
        $url = $this->getUrl();

        // Check if api request
        if(isset($url[0]) && $url[0] === 'api') {
            $apiController = isset($url[1]) ? ucwords($url[1]) : 'Home';
            $this->controller = 'Controllers\Api\\' . $apiController;
            unset($url[0], $url[1]);
            $this->method = $_SERVER['REQUEST_METHOD'] === 'GET' ? 'index' : strtolower($_SERVER['REQUEST_METHOD']);
        } else {
            // Check for controller
            if(isset($url[0])) {
                $controllerClass = 'Controllers\\' . ucwords($url[0]);
                $controllerPath = dirname(dirname(__FILE__)) . '/Controllers/' . ucwords($url[0]) . '.php';
                if(file_exists($controllerPath)) {
                    $this->controller = $controllerClass;
                    unset($url[0]);
                }
            }
        }

        // Instantiate controller class
        $class = "\\" . $this->controller;
        if(!class_exists($class)) {
            // Default 404 or something, let's just go to dashboard if missing
            $this->controller = 'Controllers\Dashboard';
            $class = "\\" . $this->controller;
        }

        $controllerObject = new $class();

        // Check for method
        if(isset($url[1])) {
            if(method_exists($controllerObject, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }
        
        // Ensure user is logged in if not auth controller
        if ($this->controller !== 'Controllers\Auth' && stripos($this->controller, 'Api\\') === false) {
            if(!isset($_SESSION['user_id'])) {
                header('Location: ' . rtrim((string)URLROOT, '/') . '/auth/login');
                exit;
            }
        }

        // Get params
        $this->params = $url ? array_values($url) : [];

        // Call callback
        call_user_func_array([$controllerObject, $this->method], $this->params);
    }

    public function getUrl() {
        if(isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            $url = explode('/', $url);
            return $url;
        }
        return [];
    }
}
