<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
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

        $this->view("staffs", [
            "staffs" => $records,
            "flash" => $flash
        ]);
    }

    private function staffData($editing) {
        $data = $_POST;
        $data['staff_num'] = trim($data['staff_num'] ?? '');
        $data['staff_password'] = $data['staff_password'] ?? '';
        if (!preg_match('/^[A-Za-z0-9_-]+$/', $data['staff_num']) ||
            !in_array($data['staff_role'] ?? '', ['Admin', 'Normal Staff'], true) ||
            (!$editing && $data['staff_password'] === '') ||
            !filter_var($data['staff_email'] ?? '', FILTER_VALIDATE_EMAIL) ||
            trim($data['staff_name'] ?? '') === '' || trim($data['staff_phone'] ?? '') === '') {
            http_response_code(422);
            exit('Please check the staff details.');
        }
        $old = $editing ? $data['original_staff_num'] : null;
        if ($old === $_SESSION['staff_id'] && ($data['staff_role'] !== 'Admin' || $old !== $data['staff_num'])) {
            http_response_code(403);
            exit('You cannot change your own staff ID or role.');
        }
        if ($old !== $data['staff_num'] && $this->model->readById($data['staff_num'])) {
            $this->flash('Staff ID already exists.', 'danger');
            return null;
        }
        return $data;
    }

    public function save() {
        $data = $this->staffData(false);
        if (!$data) return $this->index();
        $this->model->create($data);

        $this->flash('Staff created successfully.', 'success');
        $this->index();
    }

    public function edit($id) {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    public function update() {
      $data = $this->staffData(true);
      if (!$data) return $this->index();
      $this->model->update($data);

      $this->flash('Staff updated successfully.', 'success');
      $this->index();
    }

    public function delete($id) {
      $astaff = $this->model->readById($id);
      if (!$astaff) {
          exit;
      }

      if ($astaff['fld_staff_num'] === $_SESSION['staff_id']) {
          http_response_code(403);
          exit('You cannot delete your own account.');
      }
      $this->model->delete($id);
      $this->flash('Staff deleted successfully.', 'danger');
      $this->index();
    }
}

?>
