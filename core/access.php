<?php
require_once 'models/staffmodel.php';

$route = rtrim($_GET['url'] ?? '', '/');
if ($route === 'authcontroller/login' || $route === 'authcontroller/logout') {
    require_once 'controllers/authcontroller.php';
    $auth = new AuthController();
    if ($route === 'authcontroller/logout') $auth->logout();
    $auth->login();
    exit;
}

$staff = isset($_SESSION['staff_id']) ? (new StaffModel())->readById($_SESSION['staff_id']) : null;
if (!$staff) {
    $_SESSION = [];
    header('Location: ' . BASE_URL . 'authcontroller/login', true, 303);
    exit;
}
define('CURRENT_STAFF', $staff);
define('IS_ADMIN', $staff['fld_staff_role'] === 'Admin');
