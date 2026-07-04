<?php
// controllers/ReportController.php

class ReportController extends Controller {
    private $reportModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        // Sadece adminler raporları görebilir
        if (!isAdmin()) {
            die("Bu sayfayı görüntüleme yetkiniz yok.");
        }
        
        $this->reportModel = $this->model('Report');
    }

    public function index() {
        $stats = $this->reportModel->getDailyStats();
        $topCustomers = $this->reportModel->getTopCustomers();
        $courierPerformance = $this->reportModel->getCourierPerformance();

        $this->view('reports/index', [
            'title' => 'Raporlar',
            'stats' => $stats,
            'topCustomers' => $topCustomers,
            'courierPerformance' => $courierPerformance
        ]);
    }
}
