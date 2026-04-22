<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta | Sistema de Ventas</title>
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
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-light); }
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
        .form-card {
            background: #fff; border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden;
        }
        .form-header {
            background: var(--primary); color: #fff;
            padding: 1.5rem 2rem; border-bottom: 3px solid var(--accent);
        }
        .form-header h4 { margin: 0; font-weight: 600; }
        .form-header p { margin: 0.3rem 0 0 0; opacity: 0.8; font-size: 0.9rem; }
        .form-body { padding: 2rem; }
        .form-label { font-weight: 500; color: var(--primary); font-size: 0.9rem; }
        .form-control, .form-select {
            border: 1px solid #e0e4e9; padding: 0.6rem 0.9rem;
            border-radius: 8px; transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(201, 169, 97, 0.15);
        }
        .btn-save {
            background: var(--primary); border: none; color: #fff;
            padding: 0.7rem 1.5rem; border-radius: 8px; font-weight: 500;
            transition: all 0.3s;
        }
        .btn-save:hover { background: var(--primary-dark); color: #fff; transform: translateY(-1px); }
        .btn-cancel {
            background: #fff; border: 1px solid #dee2e6; color: #6c757d;
            padding: 0.7rem 1.5rem; border-radius: 8px; font-weight: 500;
            text-decoration: none; transition: all 0.3s;
        }
        .btn-cancel:hover { background: #f8f9fa; color: #495057; }
        .alert-danger-custom {
            background: #ffebee; color: #c62828; border: none;
            border-left: 4px solid #ef5350; border-radius: 8px; padding: 1rem;
        }
        .resumen-card {
            background: linear-gradient(135deg, #f8f9fb 0%, #eef2f7 100%);
            border: 1px solid #e0e4e9; border-radius: 12px;
            padding: 1.5rem; margin-top: 1rem;
        }
        .resumen-card h6 {
            color: var(--primary); font-weight: 600; margin-bottom: 1rem;
            padding-bottom: 0.5rem; border-bottom: 2px solid var(--accent);
        }
        .resumen-row {
            display: flex; justify-content: space-between;
            padding: 0.4rem 0; font-size: 0.95rem;
        }
        .resumen-total {
            border-top: 2px solid #dee2e6; margin-top: 0.5rem;
            padding-top: 0.8rem; font-size: 1.2rem; font-weight: 700;
            color: var(--primary);
        }
        .total-value { color: var(--accent); }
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
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="form-card">
                <div class="form-header">
                    <h4><i class="bi bi-cart-plus"></i> Registrar Nueva Venta</h4>
                    <p>Selecciona el producto y la cantidad para procesar la venta</p>
                </div>
                <div class="form-body">
                    <?php if(!empty($errores)): ?>
                        <div class="alert-danger-custom mb-3">
                            <strong><i class="bi bi-exclamation-triangle-fill"></i> Se encontraron los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach($errores as $error): ?>
                                    <li><?php echo $error; ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <form method="POST" action="index.php?controller=venta&action=create">
                        <div class="mb-3">
                            <label class="form-label">Producto *</label>
                            <select name="producto_id" class="form-select" id="productoSelect">
                                <option value="">-- Selecciona un producto --</option>
                                <?php while($p = $productos->fetch(PDO::FETCH_ASSOC)): ?>
                                    <option value="<?php echo $p['id']; ?>" 
                                            data-precio="<?php echo $p['precio']; ?>"
                                            data-stock="<?php echo $p['stock']; ?>"
                                            <?php echo (isset($_POST['producto_id']) && $_POST['producto_id'] == $p['id']) ? 'selected' : ''; ?>>
                                        <?php echo $p['nombre']; ?> — $<?php echo number_format($p['precio'], 2); ?> (Stock: <?php echo $p['stock']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cantidad *</label>
                            <input type="number" name="cantidad" id="cantidad" class="form-control" min="1"
                                   value="<?php echo isset($_POST['cantidad']) ? $_POST['cantidad'] : '1'; ?>">
                        </div>
                        <div class="resumen-card" id="resumen" style="display:none;">
                            <h6><i class="bi bi-receipt"></i> Resumen de la venta</h6>
                            <div class="resumen-row">
                                <span>Subtotal:</span>
                                <strong id="subtotal">$0.00</strong>
                            </div>
                            <div class="resumen-row">
                                <span>IVA (16%):</span>
                                <strong id="iva">$0.00</strong>
                            </div>
                            <div class="resumen-row resumen-total">
                                <span>Total a pagar:</span>
                                <span class="total-value" id="total">$0.00</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php?controller=venta&action=index" class="btn-cancel">Cancelar</a>
                            <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Registrar Venta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function calcular() {
        const select = document.getElementById("productoSelect");
        const cantidad = parseFloat(document.getElementById("cantidad").value) || 0;
        const option = select.options[select.selectedIndex];
        const precio = parseFloat(option.dataset.precio) || 0;

        if(precio > 0 && cantidad > 0) {
            const subtotal = precio * cantidad;
            const iva = subtotal * 0.16;
            const total = subtotal + iva;
            document.getElementById("subtotal").textContent = "$" + subtotal.toLocaleString('es-MX', {minimumFractionDigits: 2});
            document.getElementById("iva").textContent = "$" + iva.toLocaleString('es-MX', {minimumFractionDigits: 2});
            document.getElementById("total").textContent = "$" + total.toLocaleString('es-MX', {minimumFractionDigits: 2});
            document.getElementById("resumen").style.display = "block";
        } else {
            document.getElementById("resumen").style.display = "none";
        }
    }
    document.getElementById("productoSelect").addEventListener("change", calcular);
    document.getElementById("cantidad").addEventListener("input", calcular);
</script>
</body>
</html>