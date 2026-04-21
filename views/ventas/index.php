<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">🛒 Sistema de Ventas</a>
        <div>
            <a href="index.php?controller=producto&action=index" class="btn btn-outline-light btn-sm me-2">Productos</a>
            <a href="index.php?controller=venta&action=index" class="btn btn-outline-light btn-sm">Ventas</a>
        </div>
    </div>
</nav>
<div class="container mt-4">
    <?php if(isset($_GET["success"])): ?>
        <div class="alert alert-success">✅ Venta registrada exitosamente</div>
    <?php endif; ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Historial de ventas</h2>
        <a href="index.php?controller=venta&action=create" class="btn btn-success">+ Nueva Venta</a>
    </div>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Productos</th>
                <th>Subtotal</th>
                <th>IVA (16%)</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo date("d/m/Y H:i", strtotime($row["fecha"])); ?></td>
                <td><span class="badge bg-info"><?php echo $row["num_productos"]; ?></span></td>
                <td>$<?php echo number_format($row["subtotal"], 2); ?></td>
                <td>$<?php echo number_format($row["iva"], 2); ?></td>
                <td><strong>$<?php echo number_format($row["total"], 2); ?></strong></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>