<?php

class CustomerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("customermodel");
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
        $records = $this->model->readAll();

        // Pull and clear the flash message, if any
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("customers", [
            "customers" => $records,
            "flash" => $flash
        ]);
    }

    public function save() {
        $data = $_POST;
        $this->model->create($data);

        $this->flash('Customer created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            exit;
        }

        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    public function update() {
      $data = $_POST;
      $this->model->update($data);

      $this->flash('Customer updated successfully.', 'success');
      $this->index();
    }

    public function delete($id) {
      $acustomer = $this->model->readById($id);
      if (!$acustomer) {
          exit;
      }

      $this->model->delete($id);
      $this->flash('Customer deleted successfully.', 'danger');
      $this->index();
    }
}

?>
