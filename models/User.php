<?php
// models/User.php

class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function login($username, $password) {
        $this->db->query("SELECT * FROM users WHERE username = :username");
        $this->db->bind(':username', $username);
        
        $row = $this->db->single();

        if ($row) {
            $storedPassword = $row['password'];

            if (password_verify($password, $storedPassword)) {
                return $row;
            }

            if ($storedPassword === $password) {
                return $row;
            }
        }
        return false;
    }
    
    public function getById($id) {
        $this->db->query("SELECT * FROM users WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
}
