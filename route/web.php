// routes/web.php
<?php
require_once '../app/controllers/AuthController.php';

$action = $_GET['action'];
$controller = new authController();

if($action == 'register') {
    $controller->register();
}

if($action == 'login') {
    $controller->login();
}
?>