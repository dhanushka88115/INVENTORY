<?php
namespace Core;

class Controller {
    // Load model
    public function model($model) {
        // Require model file
        require_once dirname(dirname(__FILE__)) . '/Models/' . $model . '.php';
        $modelClass = '\Models\\' . $model;
        // Instantiate model
        return new $modelClass();
    }

    // Load view
    public function view($view, $data = []) {
        // Require view file based on simple name or slash path
        if(file_exists(dirname(dirname(__FILE__)) . '/Views/' . $view . '.php')) {
            // View should have access to $data array
            require_once dirname(dirname(__FILE__)) . '/Views/' . $view . '.php';
        } else {
            die('View does not exist');
        }
    }
}
