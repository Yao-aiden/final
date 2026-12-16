<?php
require_once 'config.php';
if (LOCAL_TEST && !in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit;
}
session_name('UIFLOWFINAL');
session_set_cookie_params([
    'path' => rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/',
    'httponly' => true, 'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);
session_start();
header('Cache-Control: no-store, private');

require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';
require_once 'core/access.php';

if (isset($_GET['url']))
    $url = explode('/', rtrim($_GET['url'], '/'));
else
    $url = array();

if (!empty($url[0])) {
    $controllerName = $url[0];
    if (isset($url[1])) {
        $method = $url[1];
    } else {
        $method = "index";
    }  
  $params = array_slice($url, 2);
  $controllerFile = "controllers/$controllerName.php";
}
else {
    require_once 'views/home.php';
    exit;
}

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        echo "Method not found!";
    }
} else {
    http_response_code(404);
    echo "Controller not found!";
}
?>
