<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas | Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary: #1e3a5f;
            --primary-dark: #142847;
            --accent: #c9a961;
            --bg-light: #f8f9fb;
        }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); color: #2c3e50; }
        .navbar-custom {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 1rem 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar-custom .navbar-brand { color: #fff; font-weight: 600; font-size: 1.3rem; }
        .navbar-custom .nav-btn {
            color: #fff; border: 1px solid rgba(255,255,255,0.3);
            padding: 0.4rem 1rem; border-radius: 6px; text-decoration: none;
            font-size: 0.9rem; margin-left: 0.5rem; transition: all 0.3s;
        }
        .navbar-custom .nav-btn:hover { background: rgba(255,255,255,0.15); color: #fff; }
        .navbar-custom .nav-btn.active {
            background: var(--accent); border-color: var(--accent);
            color: var(--primary-dark); font-weight: 500;
        }
        .page-header {
            background: #fff; padding: 2rem; border-radius: 12px;
            margin-bottom: 1.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            border-left: 4px solid var(--accent);
        }
        .page-header h2 { color: var(--primary); font-weight: 600; margin: 0; }
        .page-header p { color: #6c757d; margin: 0.3rem 0 0 0; font-size: 0.9rem; }
        .btn-success-custom {
            background: var(--primary); border: none; color: #fff;
            padding: 0.6rem 1.5rem; border-radius: 8px; font-weight: 500;
            text-decoration: none; transition: all 0.3s;
        }
        .btn-success-custom:hover { background: var(--primary-dark); color: #fff; transform: translateY(-1px); }
        .card-table {
            background: #fff; border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;
        }
        .table { margin: 0; }
        .table thead { background: var(--primary); }
        .table thead th {
            color: #fff; font-weight: 500; padding: 1rem; border: none;
            font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px;
        }
        .table tbody td { padding: 1rem; vertical-align: middle; border-color: #eef1f5; }
        .table tbody tr:hover { background: #fafbfc; }
        .alert-success-custom {
            background: #e8f5e9; color: #2e7d32; border: none;
            border-left: 4px solid #4caf50; border-radius: 8px;
        }
        .total-amount { color: var(--accent); font-weight: 700; font-size: 1.05rem; }
        .venta-id {
            background: var(--bg-light); padding: 0.3rem 0.7rem;
            border-radius: 6px; font-family: monospace; font-weight: 600;
            color: var(--primary);
        }
        .badge-items {
            background: var(--primary); color: #fff;
            padding: 0.3rem 0.7rem; border-radius: 20px; font-size: 0.8rem;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-shop"></i> Sistema de Ventas</a>
        <div>
            <a href="index.php?controller=producto&action=index" class="nav-btn"><i class="bi bi-box-seam"></i> Productos</a>
            <a href="index.php?controller=venta&action=index" class="nav-btn active"><i class="bi bi-cart3"></i> Ventas</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <?php if(isset($_GET["success"])): ?>
        <div class="alert alert-success-custom">
            <i class="bi bi-check-circle-fill"></i> Venta registrada exitosamente
        </div>
    <?php endif; ?>

    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2>Historial de Ventas</h2>
            <p>Registro completo de transacciones realizadas</p>
        </div>
        <a href="index.php?controller=venta&action=create" class="btn-success-custom">
            <i class="bi bi-plus-lg"></i> Nueva Venta
        </a>
    </div>

    <div class="card-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Folio</th>
                    <th>Fecha y hora</th>
                    <th>Productos</th>
                    <th>Subtotal</th>
                    <th>IVA (16%)</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><span class="venta-id">V-<?php echo str_pad($row["id"], 4, "0", STR_PAD_LEFT); ?></span></td>
                    <td><?php echo date("d/m/Y • H:i", strtotime($row["fecha"])); ?></td>
                    <td><span class="badge-items"><?php echo $row["num_productos"]; ?> items</span></td>
                    <td>$<?php echo number_format($row["subtotal"], 2); ?></td>
                    <td class="text-muted">$<?php echo number_format($row["iva"], 2); ?></td>
                    <td class="total-amount">$<?php echo number_format($row["total"], 2); ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>