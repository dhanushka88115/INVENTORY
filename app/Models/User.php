<?php
namespace Models;
use Core\Model;

class User extends Model {
    
    // Find user by username
    public function findUserByUsername($username) {
        $this->db->query('SELECT * FROM users WHERE username = :username');
        $this->db->bind(':username', $username);
        $row = $this->db->single();

        return ($this->db->rowCount() > 0) ? $row : false;
    }

    // Login user
    public function login($username, $password) {
        $row = $this->findUserByUsername($username);

        if($row == false) return false;

        $hashed_password = $row->password;
        if(password_verify($password, $hashed_password)) {
            return $row;
        } else {
            return false;
        }
    }

    // Register user
    public function register($data) {
        $this->db->query('INSERT INTO users (username, password, role) VALUES(:username, :password, :role)');
        // Bind values
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':role', $data['role']);

        if($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
    
    // Find user by ID
    public function getUserById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
}
