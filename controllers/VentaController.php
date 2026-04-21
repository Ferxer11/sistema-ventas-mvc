<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Producto.php";
require_once __DIR__ . "/../models/Venta.php";

class VentaController {
    private $db;
    private $venta;
    private $producto;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->venta = new Venta($this->db);
        $this->producto = new Producto($this->db);
    }

    public function index() {
        $stmt = $this->venta->getAll();
        require_once "views/ventas/index.php";
    }

    public function create() {
        $productos = $this->producto->getAll();
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $errores = [];

            if(empty($_POST["producto_id"])) $errores[] = "Debes seleccionar un producto";
            if(empty($_POST["cantidad"]) || !is_numeric($_POST["cantidad"]) || $_POST["cantidad"] <= 0)
                $errores[] = "La cantidad debe ser un número válido mayor a 0";

            if(empty($errores)) {
                $producto = $this->producto->getById($_POST["producto_id"]);

                if(!$producto) {
                    $errores[] = "Producto no encontrado";
                } elseif($producto["stock"] < $_POST["cantidad"]) {
                    $errores[] = "Stock insuficiente. Disponible: " . $producto["stock"];
                } else {
                    $cantidad = $_POST["cantidad"];
                    $precio = $producto["precio"];
                    $subtotal = $precio * $cantidad;
                    $iva = $subtotal * 0.16;
                    $total = $subtotal + $iva;

                    $venta_id = $this->venta->create($subtotal, $iva, $total);
                    $this->venta->addDetalle($venta_id, $producto["id"], $cantidad, $precio);
                    $this->producto->updateStock($producto["id"], $cantidad);

                    header("Location: index.php?controller=venta&action=index&success=1");
                    exit();
                }
            }

            if(!empty($errores)) require_once "views/ventas/create.php";
        } else {
            require_once "views/ventas/create.php";
        }
    }
}
?>