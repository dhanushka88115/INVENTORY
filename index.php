<?php
// Main Bootstrap File
require_once 'config/config.php';

// Autoload Core Libraries
spl_autoload_register(function($className) {
    // Basic PSR-4 like autoloader for app/
    $path = dirname(__FILE__) . '/app/' . str_replace('\\', '/', $className) . '.php';
    if(file_exists($path)) {
        require_once $path;
    }
});

// Start Session
session_start();

// Initialize Router
$router = new Core\Router();
$router->dispatch();
