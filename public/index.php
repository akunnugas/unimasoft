<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (!session_id()) session_start();

// if (isset($_GET['action'])) {
//     $action = $_GET['action'];
// } else {
//     $action = 'login'; 
// }

// switch ($action) {
//     case 'login':
//         require_once 'app/controllers/AuthController.php';
//         $controller = new AuthController();
//         $controller->login();
//         break;
//     case 'logout':
//         require_once 'app/controllers/AuthController.php';
//         $controller = new AuthController();
//         $controller->logout();
//         break;
//     // Add more cases for other actions as needed
// }

require_once $_SERVER['DOCUMENT_ROOT'] . '/app/init.php';

$app = new App;
