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

if ($route === '') return;
$parts = explode('/', $route);
$page = $parts[0];
$action = $parts[1] ?? 'index';
$crud = ['index', 'save', 'edit', 'update', 'delete'];
$allowed = [
    'productcontroller' => IS_ADMIN ? array_merge($crud, ['details']) : ['index', 'details'],
    'ordercontroller' => array_merge($crud, ['invoice']),
    'orderdetailcontroller' => $crud
];
if (IS_ADMIN) {
    $allowed['customercontroller'] = $crud;
    $allowed['staffcontroller'] = $crud;
    $allowed['dashboardcontroller'] = ['index'];
}
if (!in_array($action, $allowed[$page] ?? [], true)) {
    http_response_code(403);
    exit('Access denied.');
}
if (in_array($action, ['save', 'update'], true) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('POST required.');
}

// The course controller renders the order stored in the session after each write.
// Bind it to this request, even if another tab has opened a different order.
if ($page === 'orderdetailcontroller' && in_array($action, ['save', 'update', 'delete'], true)) {
    require_once 'models/ordercontext.php';
    $_SESSION['current_order_num'] = OrderContext::resolve($action, $_POST, $parts[2] ?? null);
}
