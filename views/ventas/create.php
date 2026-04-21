<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta</title>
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
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Registrar nueva venta</h4>
                </div>
                <div class="card-body">
                    <?php if(!empty($errores)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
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
                                        <?php echo $p['nombre']; ?> - $<?php echo number_format($p['precio'], 2); ?> (Stock: <?php echo $p['stock']; ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cantidad *</label>
                            <input type="number" name="cantidad" id="cantidad" class="form-control" min="1"
                                   value="<?php echo isset($_POST['cantidad']) ? $_POST['cantidad'] : '1'; ?>">
                        </div>
                        <div class="card bg-light mb-3" id="resumen" style="display:none;">
                            <div class="card-body">
                                <h6 class="card-title">Resumen de la venta</h6>
                                <p class="mb-1">Subtotal: <strong id="subtotal">$0.00</strong></p>
                                <p class="mb-1">IVA (16%): <strong id="iva">$0.00</strong></p>
                                <p class="mb-0">Total: <strong id="total" class="text-success fs-5">$0.00</strong></p>
                            </div>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Registrar venta</button>
                            <a href="index.php?controller=venta&action=index" class="btn btn-secondary">Cancelar</a>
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
            document.getElementById("subtotal").textContent = "$" + subtotal.toFixed(2);
            document.getElementById("iva").textContent = "$" + iva.toFixed(2);
            document.getElementById("total").textContent = "$" + total.toFixed(2);
            document.getElementById("resumen").style.display = "block";
        }
    }
    document.getElementById("productoSelect").addEventListener("change", calcular);
    document.getElementById("cantidad").addEventListener("input", calcular);
</script>
</body>
</html>