<?php
$controller = isset($_GET["controller"]) ? $_GET["controller"] : "producto";
$action = isset($_GET["action"]) ? $_GET["action"] : "index";

switch($controller) {
    case "producto":
        require_once __DIR__ . "/controllers/ProductoController.php";
        $ctrl = new ProductoController();
        break;
    case "venta":
        require_once __DIR__ . "/controllers/VentaController.php";
        $ctrl = new VentaController();
        break;
    default:
        require_once __DIR__ . "/controllers/ProductoController.php";
        $ctrl = new ProductoController();
}

$ctrl->$action();
?>