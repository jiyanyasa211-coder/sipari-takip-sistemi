<?php
// controllers/CustomerController.php

class CustomerController extends Controller {
    private $customerModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        $this->customerModel = $this->model('Customer');
    }

    public function index() {
        $customers = $this->customerModel->getAll();
        $this->view('customers/index', [
            'title' => 'Müşteriler',
            'customers' => $customers
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'first_name' => trim($_POST['first_name']),
                'last_name' => trim($_POST['last_name']),
                'phone' => trim($_POST['phone']),
                'address' => trim($_POST['address'])
            ];

            if ($this->customerModel->add($data)) {
                redirect('/customers');
            } else {
                die("Müşteri eklenirken hata oluştu.");
            }
        }
    }

    // AJAX Endpoint
    public function apiSearch() {
        $term = isset($_GET['term']) ? $_GET['term'] : '';
        if (strlen($term) > 2) {
            $results = $this->customerModel->search($term);
            $this->jsonResponse($results);
        }
        $this->jsonResponse([]);
    }
}
