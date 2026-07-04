<?php
// models/Courier.php

class Courier {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll() {
        $this->db->query("SELECT * FROM couriers ORDER BY id DESC");
        return $this->db->resultSet();
    }
    
    public function getActive() {
        $this->db->query("SELECT * FROM couriers WHERE status = 'active' ORDER BY full_name ASC");
        return $this->db->resultSet();
    }

    public function add($data) {
        $this->db->query("INSERT INTO couriers (full_name, phone, status) VALUES (:full_name, :phone, :status)");
        $this->db->bind(':full_name', $data['full_name']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':status', $data['status']);
        
        return $this->db->execute();
    }
}
