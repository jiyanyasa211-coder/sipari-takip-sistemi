<?php
// models/Order.php

class Order {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllOrders($limit = 50) {
        $this->db->query("
            SELECT o.*, 
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name,
                   cr.full_name as courier_name,
                   u.full_name as cashier_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN couriers cr ON o.courier_id = cr.id
            LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.id DESC LIMIT :limit
        ");
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }

    public function getActiveOrders() {
        $this->db->query("
            SELECT o.*, 
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name,
                   cr.full_name as courier_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN couriers cr ON o.courier_id = cr.id
            WHERE o.status IN ('pending', 'preparing', 'on_way')
            ORDER BY o.id DESC
        ");
        return $this->db->resultSet();
    }

    public function getOrderById($id) {
        $this->db->query("
            SELECT o.*, 
                   CONCAT(c.first_name, ' ', c.last_name) as customer_name, c.address, c.phone as customer_phone,
                   cr.full_name as courier_name, cr.phone as courier_phone,
                   u.full_name as cashier_name
            FROM orders o
            LEFT JOIN customers c ON o.customer_id = c.id
            LEFT JOIN couriers cr ON o.courier_id = cr.id
            LEFT JOIN users u ON o.user_id = u.id
            WHERE o.id = :id
        ");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
    
    public function getOrderItems($order_id) {
        $this->db->query("
            SELECT oi.*, p.name as product_name 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = :order_id
        ");
        $this->db->bind(':order_id', $order_id);
        return $this->db->resultSet();
    }

    public function getProducts() {
        $this->db->query("SELECT * FROM products WHERE status = 'active' ORDER BY name ASC");
        return $this->db->resultSet();
    }

    public function createOrder($data, $items) {
        // Ürünlerden hesaplanan toplam
        $calculatedTotal = round(array_sum(array_column($items, 'subtotal')), 2);
        $data['total_amount'] = $calculatedTotal;

        // Siparişi ekle
        $this->db->query("INSERT INTO orders (customer_id, courier_id, user_id, order_type, status, total_amount, note) 
                          VALUES (:customer_id, :courier_id, :user_id, :order_type, :status, :total_amount, :note)");
        
        $this->db->bind(':customer_id', $data['customer_id'] ?: null);
        $this->db->bind(':courier_id', $data['courier_id'] ?: null);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':order_type', $data['order_type']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':total_amount', $data['total_amount']);
        $this->db->bind(':note', $data['note']);
        
        if ($this->db->execute()) {
            $order_id = $this->db->lastInsertId();
            
            // Sipariş kalemlerini ekle
            foreach ($items as $item) {
                $this->db->query("INSERT INTO order_items (order_id, product_id, quantity, unit_price, subtotal) 
                                  VALUES (:order_id, :product_id, :quantity, :unit_price, :subtotal)");
                $this->db->bind(':order_id', $order_id);
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':quantity', $item['quantity']);
                $this->db->bind(':unit_price', $item['unit_price']);
                $this->db->bind(':subtotal', $item['subtotal']);
                $this->db->execute();
            }
            
            // Ödeme kaydını ekle
            $paymentAmount = ($data['payment_status'] === 'paid') ? $data['total_amount'] : 0.00;
            $this->db->query("INSERT INTO payments (order_id, payment_method, amount, status) 
                              VALUES (:order_id, :payment_method, :amount, :status)");
            $this->db->bind(':order_id', $order_id);
            $this->db->bind(':payment_method', $data['payment_method']);
            $this->db->bind(':amount', $paymentAmount);
            $this->db->bind(':status', $data['payment_status']);
            $this->db->execute();

            // Adisyon kaydı (Basitçe random numara)
            $receipt_number = 'AD' . date('Ymd') . $order_id;
            $this->db->query("INSERT INTO receipts (order_id, receipt_number) VALUES (:order_id, :receipt_number)");
            $this->db->bind(':order_id', $order_id);
            $this->db->bind(':receipt_number', $receipt_number);
            $this->db->execute();
            
            return $order_id;
        }
        return false;
    }

    public function updateStatus($order_id, $status) {
        $sql = "UPDATE orders SET status = :status";
        if ($status == 'delivered') {
            $sql .= ", delivered_at = CURRENT_TIMESTAMP";
        }
        $sql .= " WHERE id = :id";
        
        $this->db->query($sql);
        $this->db->bind(':status', $status);
        $this->db->bind(':id', $order_id);
        
        return $this->db->execute();
    }
}
