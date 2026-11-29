<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Mi Perfil - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-4">
            <h3><i class="bi bi-person-gear"></i> Mi Perfil</h3>
            <a href="index.php?route=dashboard" class="btn btn-secondary">Volver al Inicio</a>
        </div>
        <div class="card shadow-sm border-0 col-md-6 mx-auto">
            <div class="card-header bg-warning text-dark"><i class="bi bi-shield-lock"></i> Cambiar mi Contraseña</div>
            <div class="card-body p-4">
                <div class="mb-3">
                    <label>Nueva Contraseña</label>
                    <input type="password" id="new_password" class="form-control" placeholder="Escribe tu nueva contraseña">
                </div>
                <button class="btn btn-warning w-100 text-dark fw-bold" onclick="cambiarPass()"><i class="bi bi-key"></i> Actualizar Contraseña</button>
            </div>
        </div>
    </div>
    <script>
        function cambiarPass() {
            const data = { password: document.getElementById('new_password').value, email: '<?= $_SESSION['user_email'] ?? '' ?>' };
            if(data.password.length < 6) return alert('La contraseña debe tener al menos 6 caracteres');
            fetch('index.php?route=configuracion/password', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            }).then(r => r.json()).then(res => { if(res.status === 'success') { alert('Contraseña actualizada correctamente'); document.getElementById('new_password').value = ''; } });
        }
    </script>
</body>
</html>