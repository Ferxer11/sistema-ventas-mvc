<?php
class Venta {
    private $conn;
    private $table_ventas = "ventas";
    private $table_detalle = "detalle_ventas";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($subtotal, $iva, $total) {
        $query = "INSERT INTO " . $this->table_ventas . " 
                  (subtotal, iva, total) VALUES (:subtotal, :iva, :total)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":subtotal", $subtotal);
        $stmt->bindParam(":iva", $iva);
        $stmt->bindParam(":total", $total);
        $stmt->execute();
        return $this->conn->lastInsertId();
    }

    public function addDetalle($venta_id, $producto_id, $cantidad, $precio) {
        $query = "INSERT INTO " . $this->table_detalle . " 
                  (venta_id, producto_id, cantidad, precio_unitario) 
                  VALUES (:venta_id, :producto_id, :cantidad, :precio)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":venta_id", $venta_id);
        $stmt->bindParam(":producto_id", $producto_id);
        $stmt->bindParam(":cantidad", $cantidad);
        $stmt->bindParam(":precio", $precio);
        return $stmt->execute();
    }

    public function getAll() {
        $query = "SELECT v.*, COUNT(dv.id) as num_productos 
                  FROM " . $this->table_ventas . " v
                  LEFT JOIN " . $this->table_detalle . " dv ON v.id = dv.venta_id
                  GROUP BY v.id ORDER BY v.fecha DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>