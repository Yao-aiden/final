<?php

class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $staffModel;

    public function __construct() {
        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Set a one-shot flash message for the next page load
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    public function index() {

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll(),
            "flash" => $flash
        ]);
    }

    public function save() {
        $data = $_POST;
        $orderNum = $this->orderModel->create($data);

        $this->flash('Order created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    public function update() {
        $data = $_POST;
        $this->orderModel->update($data);

        $this->flash('Order updated successfully.', 'success');
        $this->index();
    }

    public function delete($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->orderModel->delete($id);
        $this->flash('Order deleted successfully.', 'danger');
        $this->index();
    }

    public function invoice($id) {
        $order = $this->orderModel->readById($id);
        if (!$order) { http_response_code(404); exit('Order not found'); }
        $detailModel = $this->model('orderdetailmodel');
        $this->view('invoice', [
            'order' => $order,
            'details' => $detailModel->readByOrder($id)
        ]);
    }
}

?>
