<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Producto.php";

class ProductoController {
    private $db;
    private $producto;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->producto = new Producto($this->db);
    }

    public function index() {
        $stmt = $this->producto->getAll();
        require_once "views/productos/index.php";
    }

    public function create() {
        if($_SERVER["REQUEST_METHOD"] == "POST") {
            // Validaciones
            $errores = [];

            if(empty($_POST["nombre"])) $errores[] = "El nombre es obligatorio";
            if(empty($_POST["precio"])) $errores[] = "El precio es obligatorio";
            if(!is_numeric($_POST["precio"])) $errores[] = "El precio debe ser numérico";
            if(empty($_POST["stock"])) $errores[] = "El stock es obligatorio";
            if(!is_numeric($_POST["stock"]) || $_POST["stock"] < 0) $errores[] = "El stock debe ser un número válido";

            if(empty($errores)) {
                $this->producto->nombre = $_POST["nombre"];
                $this->producto->descripcion = $_POST["descripcion"];
                $this->producto->precio = $_POST["precio"];
                $this->producto->stock = $_POST["stock"];

                if($this->producto->create()) {
                    header("Location: index.php?controller=producto&action=index&success=1");
                    exit();
                }
            } else {
                require_once "views/productos/create.php";
            }
        } else {
            require_once "views/productos/create.php";
        }
    }
}
?>