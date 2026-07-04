<?php
// controllers/DashboardController.php

class DashboardController extends Controller {
    private $reportModel;
    private $orderModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        $this->reportModel = $this->model('Report');
        $this->orderModel = $this->model('Order');
    }

    public function index() {
        $stats = $this->reportModel->getDailyStats();
        $activeOrders = $this->orderModel->getActiveOrders();

        $data = [
            'title' => 'Dashboard',
            'stats' => $stats,
            'activeOrders' => $activeOrders
        ];

        $this->view('dashboard/index', $data);
    }
}
