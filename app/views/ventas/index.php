<!-- app/views/ventas/index.php -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta - Punto de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .topbar { background: #e9ecef; border-bottom: 2px solid #dee2e6; padding: 5px 15px; }
        .menu-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; color: #495057; text-decoration: none; font-size: 0.8rem; padding: 8px 15px; border-right: 1px solid #ced4da; transition: background 0.2s; }
        .menu-btn:hover { background-color: #dee2e6; color: #000; }
        .menu-btn i { font-size: 1.8rem; margin-bottom: 5px; }
        
        .producto-card { cursor: pointer; transition: transform 0.1s; }
        .producto-card:hover { transform: scale(1.02); border-color: #0d6efd; }
        .cart-container { height: calc(100vh - 180px); display: flex; flex-direction: column; }
        .cart-items { flex-grow: 1; overflow-y: auto; }
    </style>
</head>
<body>

    <div class="d-flex justify-content-between align-items-center topbar">
        <div class="d-flex align-items-center">
            <i class="bi bi-shop fs-4 me-2 text-primary"></i><strong>MI NEGOCIO POS</strong>
        </div>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-bold"><i class="bi bi-person-circle"></i> <?= $_SESSION['user_name'] ?></span>
            <a href="index.php?route=logout" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Salir</a>
        </div>
    </div>

    <div class="d-flex flex-wrap bg-light border-bottom shadow-sm">
        <a href="index.php?route=dashboard" class="menu-btn"><i class="bi bi-house text-secondary"></i> Inicio</a>
        <a href="index.php?route=ventas" class="menu-btn bg-white border-bottom border-success border-3 text-success">
            <i class="bi bi-cart-plus text-success"></i> Nueva Venta
        </a>
        <a href="index.php?route=productos" class="menu-btn"><i class="bi bi-box-seam text-secondary"></i> Productos</a>
        <a href="index.php?route=categorias" class="menu-btn"><i class="bi bi-tags text-secondary"></i> Categorías</a>
    </div>

    <div class="container-fluid mt-3">
        <div class="row">
            <div class="col-md-7">
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <h5 class="mb-3"><i class="bi bi-search"></i> Buscar Producto</h5>
                        <input type="text" id="buscador" class="form-control form-control-lg mb-3" placeholder="Escribe el nombre o código de barras..." onkeyup="filtrarProductos()">
                        
                        <div class="row g-2" id="lista-productos" style="max-height: 60vh; overflow-y: auto;">
                            <?php foreach($productos as $prod): ?>
                                <div class="col-md-4 producto-item" data-nombre="<?= strtolower($prod->getNombre()) ?>" data-codigo="<?= $prod->getCodigoBarras() ?>">
                                    <div class="card producto-card h-100 shadow-sm" onclick="agregarAlCarrito(<?= $prod->getId() ?>, '<?= addslashes($prod->getNombre()) ?>', <?= $prod->getPrecioVenta() ?>, <?= $prod->getExistencia() ?>)">
                                        <div class="card-body text-center p-2">
                                            <h6 class="card-title text-truncate" title="<?= $prod->getNombre() ?>"><?= $prod->getNombre() ?></h6>
                                            <p class="text-muted small mb-1"><?= $prod->getCodigoBarras() ?></p>
                                            <h5 class="text-success mb-0">$<?= number_format($prod->getPrecioVenta(), 2) ?></h5>
                                            <small class="text-muted">Stock: <?= $prod->getExistencia() ?></small>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm border-0 cart-container">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="bi bi-cart"></i> Carrito de Venta</h5>
                    </div>
                    <div class="card-body cart-items p-3">
                        <!-- SELECTOR DE CLIENTE -->
                        <div class="mb-3 p-2 bg-light border rounded shadow-sm">
                            <label class="fw-bold mb-1"><i class="bi bi-person-lines-fill"></i> Cliente:</label>
                            <select id="cliente_id" class="form-select">
                                <option value="">Consumidor Final (Mostrador)</option>
                                <?php foreach($clientes as $cli): ?>
                                    <option value="<?= $cli->getId() ?>"><?= htmlspecialchars($cli->getNombre()) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- SELECTOR DE TIPO DE PAGO -->
                        <div class="mb-3 p-2 bg-light border rounded shadow-sm">
                            <label class="fw-bold mb-1"><i class="bi bi-cash-coin"></i> Tipo de Pago:</label>
                            <select id="tipo_pago" class="form-select">
                                <option value="Contado">Contado (Efectivo)</option>
                                <option value="Crédito">Crédito (Fiado)</option>
                            </select>
                            <small id="msg_credito" class="text-danger d-none">Debes seleccionar un cliente para fiar.</small>
                        </div>

                        <table class="table table-sm table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Producto</th>
                                    <th>Cant.</th>
                                    <th>Precio</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="tabla-carrito">
                                <tr id="carrito-vacio">
                                    <td colspan="5" class="text-center py-5 text-muted">No hay productos en el carrito</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="mb-0">Total:</h4>
                            <h2 class="mb-0 text-success" id="total-venta">$0.00</h2>
                        </div>
                        <button class="btn btn-success btn-lg w-100" onclick="procesarVenta()">
                            <i class="bi bi-cash-coin"></i> Cobrar y Finalizar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let carrito = [];

        function filtrarProductos() {
            let input = document.getElementById('buscador').value.toLowerCase();
            let items = document.getElementsByClassName('producto-item');
            for (let i = 0; i < items.length; i++) {
                let nombre = items[i].getAttribute('data-nombre');
                let codigo = items[i].getAttribute('data-codigo');
                if (nombre.includes(input) || codigo.includes(input)) {
                    items[i].style.display = "";
                } else {
                    items[i].style.display = "none";
                }
            }
        }

        function agregarAlCarrito(id, nombre, precio, stock) {
            if (stock <= 0) return alert("¡No hay stock de este producto!");
            let index = carrito.findIndex(item => item.id === id);
            if (index !== -1) {
                if (carrito[index].cantidad < stock) carrito[index].cantidad++;
                else alert("No puedes vender más de lo que hay en stock.");
            } else {
                carrito.push({ id: id, nombre: nombre, precio: precio, cantidad: 1, stock: stock });
            }
            renderizarCarrito();
        }

        function renderizarCarrito() {
            let tbody = document.getElementById('tabla-carrito');
            let total = 0;

            if (carrito.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center py-5 text-muted">No hay productos en el carrito</td></tr>';
                document.getElementById('total-venta').innerText = '$0.00';
                return;
            }

            let html = '';
            carrito.forEach((item, index) => {
                let subtotal = item.precio * item.cantidad;
                total += subtotal;
                html += `
                    <tr>
                        <td>${item.nombre}</td>
                        <td><input type="number" class="form-control form-control-sm text-center" style="width: 60px;" value="${item.cantidad}" min="1" max="${item.stock}" onchange="cambiarCantidad(${index}, this.value)"></td>
                        <td>$${item.precio.toFixed(2)}</td>
                        <td>$${subtotal.toFixed(2)}</td>
                        <td><button class="btn btn-sm btn-outline-danger" onclick="quitarDelCarrito(${index})"><i class="bi bi-x-circle"></i></button></td>
                    </tr>
                `;
            });

            tbody.innerHTML = html;
            document.getElementById('total-venta').innerText = '$' + total.toFixed(2);
        }

        function cambiarCantidad(index, nuevaCantidad) {
            nuevaCantidad = parseFloat(nuevaCantidad);
            let item = carrito[index];
            if (nuevaCantidad <= 0) {
                quitarDelCarrito(index);
            } else if (nuevaCantidad > item.stock) {
                alert("Supera el stock disponible");
                carrito[index].cantidad = item.stock;
                renderizarCarrito();
            } else {
                carrito[index].cantidad = nuevaCantidad;
                renderizarCarrito();
            }
        }

        function quitarDelCarrito(index) {
            carrito.splice(index, 1);
            renderizarCarrito();
        }

        // 6. Procesar Venta (Enviar a la Base de Datos)
        function procesarVenta() {
            if (carrito.length === 0) return alert("El carrito está vacío");
            
            const clienteId = document.getElementById('cliente_id').value;
            const tipoPago = document.getElementById('tipo_pago').value;

            if (tipoPago === 'Crédito' && clienteId === '') {
                return alert('Para ventas a crédito debes seleccionar un cliente.');
            }

            // Calcular el total exacto
            let total = 0;
            carrito.forEach(item => { total += (item.precio * item.cantidad); });

            // Preguntar por confirmación
            if (!confirm("¿Confirmar cobro por un total de $" + total.toFixed(2) + "?")) return;

            // Enviar los datos al servidor
            fetch('index.php?route=ventas/procesar', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ 
                    carrito: carrito,
                    total: total,
                    cliente_id: clienteId,
                    tipo_pago: tipoPago // <-- NUEVO
                })
            })
            .then(response => response.json())
            .then(result => {
                if (result.status === 'success') {
                    alert('¡Venta realizada y stock actualizado!');
                    window.location.reload(); // Recargamos para vaciar el carrito y ver el nuevo stock
                } else {
                    alert('Error: ' + result.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Hubo un error de conexión al procesar la venta.');
            });
        }
    </script>
</body>
</html>