<?php
// controllers/CourierController.php

class CourierController extends Controller {
    private $courierModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        $this->courierModel = $this->model('Courier');
    }

    public function index() {
        $couriers = $this->courierModel->getAll();
        $this->view('couriers/index', [
            'title' => 'Kuryeler',
            'couriers' => $couriers
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'full_name' => trim($_POST['full_name']),
                'phone' => trim($_POST['phone']),
                'status' => 'active'
            ];

            if ($this->courierModel->add($data)) {
                redirect('/couriers');
            } else {
                die("Kurye eklenirken hata oluştu.");
            }
        }
    }
}
