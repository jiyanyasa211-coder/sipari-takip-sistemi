<?php
// models/Report.php

class Report {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getDailyStats() {
        // Bugünün sipariş sayısı ve kazancı
        $this->db->query("
            SELECT COUNT(DISTINCT o.id) as total_orders,
                   COALESCE(SUM(oi.subtotal), 0) as total_earnings
            FROM orders o
            JOIN order_items oi ON o.id = oi.order_id
            WHERE DATE(o.created_at) = CURDATE() AND o.status != 'cancelled'
        ");
        $today = $this->db->single();

        // Aktif siparişler
        $this->db->query("
            SELECT COUNT(*) as active_orders
            FROM orders 
            WHERE status IN ('pending', 'preparing', 'on_way')
        ");
        $active = $this->db->single();

        // Tüm zamanlara ait sipariş sayısı
        $this->db->query("
            SELECT COUNT(*) as total_orders_all_time
            FROM orders 
            WHERE status != 'cancelled'
        ");
        $totalOrders = $this->db->single();

        // Durum bazlı sipariş sayıları
        $this->db->query("
            SELECT COUNT(*) as preparing_orders
            FROM orders 
            WHERE status = 'preparing'
        ");
        $preparing = $this->db->single();

        $this->db->query("
            SELECT COUNT(*) as onway_orders
            FROM orders 
            WHERE status = 'on_way'
        ");
        $onway = $this->db->single();

        $this->db->query("
            SELECT COUNT(*) as delivered_orders
            FROM orders 
            WHERE status = 'delivered'
        ");
        $delivered = $this->db->single();

        return [
            'today_orders' => $today['total_orders'],
            'today_earnings' => $today['total_earnings'],
            'active_orders' => $active['active_orders'],
            'total_orders_all_time' => $totalOrders['total_orders_all_time'],
            'preparing_orders' => $preparing['preparing_orders'],
            'onway_orders' => $onway['onway_orders'],
            'delivered_orders' => $delivered['delivered_orders']
        ];
    }
    
    public function getTopCustomers($limit = 5) {
        $this->db->query("
            SELECT c.first_name, c.last_name, c.phone, COUNT(o.id) as order_count, SUM(o.total_amount) as total_spent
            FROM customers c
            JOIN orders o ON c.id = o.customer_id
            WHERE o.status != 'cancelled'
            GROUP BY c.id
            ORDER BY order_count DESC
            LIMIT :limit
        ");
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }

    public function getCourierPerformance() {
        $this->db->query("
            SELECT c.full_name, COUNT(o.id) as delivery_count
            FROM couriers c
            LEFT JOIN orders o ON c.id = o.courier_id AND o.status = 'delivered' AND DATE(o.created_at) = CURDATE()
            GROUP BY c.id
            ORDER BY delivery_count DESC
        ");
        return $this->db->resultSet();
    }
}
