<?php
// models/Customer.php

class Customer {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $this->db->query("SELECT * FROM customers ORDER BY id DESC");
        return $this->db->resultSet();
    }

    public function search($term) {
        $this->db->query("SELECT * FROM customers WHERE first_name LIKE :term OR last_name LIKE :term OR phone LIKE :term ORDER BY id DESC LIMIT 10");
        $this->db->bind(':term', '%' . $term . '%');
        return $this->db->resultSet();
    }

    public function add($data) {
        $this->db->query("INSERT INTO customers (first_name, last_name, phone, address) VALUES (:first_name, :last_name, :phone, :address)");
        $this->db->bind(':first_name', $data['first_name']);
        $this->db->bind(':last_name', $data['last_name']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        
        if($this->db->execute()){
            return $this->db->lastInsertId();
        }
        return false;
    }
    
    public function getById($id) {
        $this->db->query("SELECT * FROM customers WHERE id = :id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
}
