<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ventas | Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3a5f;
            --primary-dark: #142847;
            --accent: #c9a961;
            --bg-light: #f8f9fb;
            --text-dark: #2c3e50;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
        }
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-custom .navbar-brand {
            color: #fff;
            font-weight: 600;
            font-size: 1.3rem;
            letter-spacing: 0.5px;
        }
        .navbar-custom .nav-btn {
            color: #fff;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 0.4rem 1rem;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.9rem;
            margin-left: 0.5rem;
            transition: all 0.3s;
        }
        .navbar-custom .nav-btn:hover {
            background: rgba(255,255,255,0.15);
            color: #fff;
        }
        .navbar-custom .nav-btn.active {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--primary-dark);
            font-weight: 500;
        }
        .page-header {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-left: 4px solid var(--accent);
        }
        .page-header h2 {
            color: var(--primary);
            font-weight: 600;
            margin: 0;
        }
        .page-header p {
            color: #6c757d;
            margin: 0.3rem 0 0 0;
            font-size: 0.9rem;
        }
        .btn-primary-custom {
            background: var(--primary);
            border: none;
            color: #fff;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }
        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: #fff;
            transform: translateY(-1px);
        }
        .card-table {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .table {
            margin: 0;
        }
        .table thead {
            background: var(--primary);
        }
        .table thead th {
            color: #fff;
            font-weight: 500;
            padding: 1rem;
            border: none;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #eef1f5;
        }
        .table tbody tr:hover {
            background: #fafbfc;
        }
        .badge-stock {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }
        .badge-stock-ok { background: #e8f5e9; color: #2e7d32; }
        .badge-stock-low { background: #fff3e0; color: #e65100; }
        .badge-stock-out { background: #ffebee; color: #c62828; }
        .alert-success-custom {
            background: #e8f5e9;
            color: #2e7d32;
            border: none;
            border-left: 4px solid #4caf50;
            border-radius: 8px;
        }
        .price-tag {
            color: var(--primary);
            font-weight: 600;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-shop"></i> Sistema de Ventas
        </a>
        <div>
            <a href="index.php?controller=producto&action=index" class="nav-btn active">
                <i class="bi bi-box-seam"></i> Productos
            </a>
            <a href="index.php?controller=venta&action=index" class="nav-btn">
                <i class="bi bi-cart3"></i> Ventas
            </a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if(isset($_GET["success"])): ?>
        <div class="alert alert-success-custom">
            <i class="bi bi-check-circle-fill"></i> Producto registrado exitosamente
        </div>
    <?php endif; ?>

    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2>Catálogo de Productos</h2>
            <p>Administra el inventario disponible</p>
        </div>
        <a href="index.php?controller=producto&action=create" class="btn-primary-custom text-decoration-none">
            <i class="bi bi-plus-lg"></i> Nuevo Producto
        </a>
    </div>

    <div class="card-table">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                    <th>Inventario</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                    $stockClass = $row['stock'] == 0 ? 'badge-stock-out' : ($row['stock'] < 5 ? 'badge-stock-low' : 'badge-stock-ok');
                ?>
                <tr>
                    <td><strong>#<?php echo str_pad($row["id"], 3, "0", STR_PAD_LEFT); ?></strong></td>
                    <td><strong><?php echo $row["nombre"]; ?></strong></td>
                    <td class="text-muted"><?php echo $row["descripcion"]; ?></td>
                    <td class="price-tag">$<?php echo number_format($row["precio"], 2); ?></td>
                    <td>
                        <span class="badge-stock <?php echo $stockClass; ?>">
                            <?php echo $row["stock"]; ?> unidades
                        </span>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>