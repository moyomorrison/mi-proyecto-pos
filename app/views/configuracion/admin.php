<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><title>Configuración - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between mb-4">
            <h3><i class="bi bi-gear"></i> Configuración del Sistema</h3>
            <a href="index.php?route=dashboard" class="btn btn-secondary">Volver al Inicio</a>
        </div>

        <div class="row">
            <!-- Datos de la Empresa -->
            <div class="col-md-7">
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white"><i class="bi bi-building"></i> Información de la Empresa</div>
                    <div class="card-body p-4">
                        <div class="row mb-3">
                            <div class="col-md-6"><label>Nombre de la Empresa</label><input type="text" id="nombre" class="form-control" value="<?= htmlspecialchars($empresa['nombre']) ?>"></div>
                            <div class="col-md-6"><label>Eslogan</label><input type="text" id="eslogan" class="form-control" value="<?= htmlspecialchars($empresa['eslogan']) ?>"></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-4"><label>RFC</label><input type="text" id="rfc" class="form-control" value="<?= htmlspecialchars($empresa['rfc']) ?>"></div>
                            <div class="col-md-4"><label>Teléfono</label><input type="text" id="telefono" class="form-control" value="<?= htmlspecialchars($empresa['telefono']) ?>"></div>
                            <div class="col-md-4"><label>Correo</label><input type="email" id="correo" class="form-control" value="<?= htmlspecialchars($empresa['correo']) ?>"></div>
                        </div>
                        <div class="mb-4"><label>Dirección</label><input type="text" id="direccion" class="form-control" value="<?= htmlspecialchars($empresa['direccion']) ?>"></div>
                        <button class="btn btn-primary w-100" onclick="guardarConfig()"><i class="bi bi-save"></i> Guardar Información</button>
                    </div>
                </div>
            </div>

            <!-- Cambiar Contraseña -->
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-warning text-dark"><i class="bi bi-shield-lock"></i> Mi Contraseña</div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label>Nueva Contraseña</label>
                            <input type="password" id="new_password" class="form-control" placeholder="Escribe tu nueva contraseña">
                            <input type="hidden" id="email_user" value="<?= $_SESSION['user_email'] ?? 'admin@minegocio.com' ?>"> <!-- Ajusta según tu sesión -->
                        </div>
                        <button class="btn btn-warning w-100 text-dark fw-bold" onclick="cambiarPass()"><i class="bi bi-key"></i> Actualizar Contraseña</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function guardarConfig() {
            const data = {
                nombre: document.getElementById('nombre').value, eslogan: document.getElementById('eslogan').value,
                rfc: document.getElementById('rfc').value, telefono: document.getElementById('telefono').value,
                correo: document.getElementById('correo').value, direccion: document.getElementById('direccion').value
            };
            fetch('index.php?route=configuracion/guardar', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            }).then(r => r.json()).then(res => { if(res.status === 'success') { alert('Información guardada'); window.location.reload(); } });
        }

        function cambiarPass() {
            const data = { password: document.getElementById('new_password').value, email: document.getElementById('email_user').value };
            if(data.password.length < 6) return alert('La contraseña debe tener al menos 6 caracteres');
            fetch('index.php?route=configuracion/password', {
                method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)
            }).then(r => r.json()).then(res => { if(res.status === 'success') { alert('Contraseña actualizada'); window.location.reload(); } });
        }
    </script>
</body>
</html>