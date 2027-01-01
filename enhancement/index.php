<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

require_once 'core/controller.php';
require_once 'core/database.php';
require_once 'core/identifier.php';
require_once 'core/config.php';

if (isset($_GET['url']))
    $url = explode('/', rtrim($_GET['url'], '/'));
else
    $url = array();

// Check authentication
$currentController = strtolower($url[0] ?? '');
$currentMethod = strtolower($url[1] ?? 'index');

$isLoginPage = $currentController === 'authcontroller'
    && in_array($currentMethod, ['index', 'login'], true);

if (!isset($_SESSION['staff_num']) && !$isLoginPage) {
    header("Location: " . BASE_URL . "authcontroller");
    exit;
}

// Role-Based Access Control (RBAC)
if (isset($_SESSION['staff_num'])) {

    $role = $_SESSION['staff_role'] ?? '';

    $permissions = [

        'Admin' => [
            'productcontroller' => [
                'index', 'save', 'edit', 'update', 'delete'
            ],
            'staffcontroller' => [
                'index', 'save', 'edit', 'update', 'delete'
            ],
            'customercontroller' => [
                'index', 'save', 'edit', 'update', 'delete'
            ],
            'ordercontroller' => [
                'index', 'save', 'edit', 'update',
                'delete', 'invoice'
            ],
            'orderdetailcontroller' => [
                'index', 'save', 'edit', 'update', 'delete'
            ],
            'dashboardcontroller' => ['index'],
            'authcontroller' => ['index', 'login', 'logout']
        ],

        'Normal Staff' => [
            'productcontroller' => ['index'],
            'ordercontroller' => [
                'index', 'save', 'edit', 'update',
                'delete', 'invoice'
            ],
            'orderdetailcontroller' => [
                'index', 'save', 'edit', 'update', 'delete'
            ],
            'authcontroller' => ['index', 'login', 'logout']
        ]
    ];

    if (!isset($permissions[$role]) ||
        ($currentController !== '' &&
         !in_array(
             $currentMethod,
             $permissions[$role][$currentController] ?? [],
             true
         ))) {

        http_response_code(403);
        $error = "You do not have permission to access this page or perform this operation.";

        require 'views/accessdenied.php';
        exit;
    }
}

if (!empty($url[0])) {
    $controllerName = $url[0];
    if (isset($url[1])) {
        $method = $url[1];
    } else {
        $method = "index";
    }
    $params = array_slice($url, 2);
    $controllerFile = "controllers/$controllerName.php";

    $isApi = false;
    $suffix = substr($controllerName, -4); // last 4 chars
    if ($suffix === "_api") {
        $isApi = true;
    }
} else {
    require_once 'views/home.php';
    exit;
}

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();

    if ($isApi) {
        $method = 'index';
        if (isset($url[1]) && is_numeric($url[1])) {
            $id = (int)($url[1]);
            $params = [$id];
        }
    }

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