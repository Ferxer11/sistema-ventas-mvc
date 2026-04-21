<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ventas</title>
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
        <div class="alert alert-success">✅ Producto registrado exitosamente</div>
    <?php endif; ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Productos disponibles</h2>
        <a href="index.php?controller=producto&action=create" class="btn btn-primary">+ Nuevo Producto</a>
    </div>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
                <th>Stock</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo $row["id"]; ?></td>
                <td><?php echo $row["nombre"]; ?></td>
                <td><?php echo $row["descripcion"]; ?></td>
                <td>$<?php echo number_format($row["precio"], 2); ?></td>
                <td>
                    <span class="badge <?php echo $row['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                        <?php echo $row["stock"]; ?>
                    </span>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>