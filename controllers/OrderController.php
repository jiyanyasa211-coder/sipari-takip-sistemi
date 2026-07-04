<?php
// controllers/OrderController.php

class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $courierModel;

    public function __construct() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        $this->orderModel = $this->model('Order');
        $this->customerModel = $this->model('Customer');
        $this->courierModel = $this->model('Courier');
    }

    public function index() {
        $orders = $this->orderModel->getAllOrders();
        $this->view('orders/index', [
            'title' => 'Siparişler',
            'orders' => $orders
        ]);
    }

    public function create() {
        $products = $this->orderModel->getProducts();
        $couriers = $this->courierModel->getActive();
        
        $this->view('orders/create', [
            'title' => 'Yeni Sipariş Oluştur',
            'products' => $products,
            'couriers' => $couriers
        ]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Basit doğrulama (Geliştirilebilir)
            $order_type = $_POST['order_type'];
            $customer_id = !empty($_POST['customer_id']) ? $_POST['customer_id'] : null;
            
            // Eğer paket servis ise müşteri zorunludur
            if ($order_type == 'delivery' && !$customer_id) {
                // Yeni müşteri ekle
                if (!empty($_POST['new_customer_phone'])) {
                    $newCustomer = [
                        'first_name' => $_POST['new_customer_fname'],
                        'last_name' => $_POST['new_customer_lname'],
                        'phone' => $_POST['new_customer_phone'],
                        'address' => $_POST['new_customer_address']
                    ];
                    $customer_id = $this->customerModel->add($newCustomer);
                } else {
                    die("Paket servis için müşteri seçilmeli veya eklenmelidir.");
                }
            }

            // Ürünler
            $items = [];
            $product_ids = $_POST['product_id'];
            $quantities = $_POST['quantity'];
            $unit_prices = $_POST['unit_price'];

            for ($i = 0; $i < count($product_ids); $i++) {
                if (isset($quantities[$i]) && (int)$quantities[$i] > 0) {
                    $items[] = [
                        'product_id' => $product_ids[$i],
                        'quantity' => (int)$quantities[$i],
                        'unit_price' => (float)$unit_prices[$i],
                        'subtotal' => ((int)$quantities[$i]) * ((float)$unit_prices[$i])
                    ];
                }
            }

            if (empty($items)) {
                die("Siparişte en az 1 ürün olmalıdır.");
            }

            $calculatedTotal = round(array_sum(array_column($items, 'subtotal')), 2);
            $paymentStatus = $_POST['payment_status'] ?? 'unpaid';
            $paymentAmount = ($paymentStatus === 'paid') ? $calculatedTotal : 0.00;

            $orderData = [
                'customer_id' => $customer_id,
                'courier_id' => !empty($_POST['courier_id']) ? $_POST['courier_id'] : null,
                'user_id' => $_SESSION['user_id'],
                'order_type' => $order_type,
                'status' => $order_type == 'delivery' ? 'preparing' : 'delivered', // Gel-al ise direkt teslim edildi yapılabilir veya pending
                'total_amount' => $calculatedTotal,
                'note' => $_POST['note'] ?? '',
                'payment_method' => $_POST['payment_method'],
                'payment_status' => $paymentStatus,
                'payment_amount' => $paymentAmount
            ];

            if ($this->orderModel->createOrder($orderData, $items)) {
                redirect('/orders');
            } else {
                die("Sipariş oluşturulurken bir hata oluştu.");
            }
        }
    }

    public function show() {
        if (!isset($_GET['id'])) redirect('/orders');
        
        $order = $this->orderModel->getOrderById($_GET['id']);
        $items = $this->orderModel->getOrderItems($_GET['id']);
        
        if (!$order) {
            die("Sipariş bulunamadı.");
        }

        $this->view('orders/show', [
            'title' => 'Sipariş Detayı',
            'order' => $order,
            'items' => $items
        ]);
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $order_id = $_POST['order_id'];
            $status = $_POST['status'];
            
            $this->orderModel->updateStatus($order_id, $status);
            redirect('/orders/show?id=' . $order_id);
        }
    }

    // AJAX Endpoint
    public function apiUpdateStatus() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $order_id = $_POST['order_id'];
            $status = $_POST['status'];
            
            if ($this->orderModel->updateStatus($order_id, $status)) {
                $this->jsonResponse(['success' => true]);
            } else {
                $this->jsonResponse(['success' => false], 500);
            }
        }
    }
}
