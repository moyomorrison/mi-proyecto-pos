<!-- app/views/auth/login.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Punto de Venta</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }
        .login-card {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <i class="bi bi-shop text-primary" style="font-size: 3rem;"></i>
            <h4 class="mt-2 fw-bold">Punto de Venta</h4>
            <p class="text-muted">Ingresa tus credenciales</p>
        </div>

        <!-- Mostrar errores si los hay -->
        <?php if(isset($error)): ?>
            <div class="alert alert-danger p-2 text-center" style="font-size: 0.9rem;">
                <i class="bi bi-exclamation-triangle"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?route=login">
            <div class="mb-3">
                <label class="form-label fw-bold">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="email" class="form-control" name="email" required placeholder="admin@minegocio.com" value="<?= $_COOKIE['user_email'] ?? '' ?>">
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-bold">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="password" required placeholder="••••••">
                </div>
            </div>
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <div class="form-check">
                    <!-- AQUÍ ESTÁ LA CASILLA -->
                    <input class="form-check-input" type="checkbox" id="recordarme" name="recordarme" <?= isset($_COOKIE['user_email']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="recordarme">
                        Recordar mi correo
                    </label>
                </div>
                <a href="index.php?route=recuperar" class="text-decoration-none text-muted small">¿Olvidaste tu contraseña?</a>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-bold py-2">
                Iniciar Sesión
            </button>
        </form>
        
        <div class="text-center mt-3">
            <a href="#" class="text-muted text-decoration-none small"><i class="bi bi-gear"></i> Configuración</a>
        </div>
    </div>

</body>
</html>