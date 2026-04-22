<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Producto | Sistema de Ventas</title>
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
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
        .input-group-text { background: var(--primary); color: #fff; border: none; font-weight: 500; }
    </style>
</head>
<body>
<nav class="navbar navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-shop"></i> Sistema de Ventas</a>
        <div>
            <a href="index.php?controller=producto&action=index" class="nav-btn active"><i class="bi bi-box-seam"></i> Productos</a>
            <a href="index.php?controller=venta&action=index" class="nav-btn"><i class="bi bi-cart3"></i> Ventas</a>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="form-card">
                <div class="form-header">
                    <h4><i class="bi bi-plus-circle"></i> Registrar Nuevo Producto</h4>
                    <p>Completa la información del producto a agregar al catálogo</p>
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
                    <form method="POST" action="index.php?controller=producto&action=create">
                        <div class="mb-3">
                            <label class="form-label">Nombre del producto *</label>
                            <input type="text" name="nombre" class="form-control" placeholder="Ej. Laptop Dell XPS 13"
                                   value="<?php echo isset($_POST['nombre']) ? $_POST['nombre'] : ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" placeholder="Describe las características principales..."><?php echo isset($_POST['descripcion']) ? $_POST['descripcion'] : ''; ?></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Precio *</label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="text" name="precio" class="form-control" placeholder="0.00"
                                           value="<?php echo isset($_POST['precio']) ? $_POST['precio'] : ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock inicial *</label>
                                <input type="number" name="stock" class="form-control" min="0" placeholder="0"
                                       value="<?php echo isset($_POST['stock']) ? $_POST['stock'] : ''; ?>">
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="index.php?controller=producto&action=index" class="btn-cancel">Cancelar</a>
                            <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Guardar Producto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>