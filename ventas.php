<?php
require 'auth.php';
soloStaff();
require 'config.php';

// Obtener productos activos y con stock
$productos = $pdo->query("SELECT * FROM producto WHERE activo = 1 AND stock > 0 ORDER BY nombre ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Caja Registradora | Sweet Spot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #dee2e6; overflow: hidden; height: 100vh; }
        .product-grid { height: calc(100vh - 80px); overflow-y: auto; padding: 20px; }
        .ticket-area { height: 100vh; background: white; border-left: 2px solid #ccc; padding: 20px; display: flex; flex-direction: column; }
        .btn-product { 
            border: none; border-radius: 15px; background: white; 
            transition: 0.2s; height: 160px; display: flex; flex-direction: column;
            align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .btn-product:hover { transform: scale(1.05); box-shadow: 0 8px 15px rgba(0,0,0,0.2); }
        .btn-product img { width: 80px; height: 80px; object-fit: cover; border-radius: 10px; margin-bottom: 10px; }
        .ticket-items { flex-grow: 1; overflow-y: auto; }
        .total-section { border-top: 3px dashed #eee; padding-top: 15px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8 px-0">
            <nav class="navbar navbar-dark bg-dark px-4 shadow">
                <span class="navbar-brand fw-bold text-warning">🍯 SWEET SPOT POS</span>
                <div class="d-flex">
                    <a href="index.php" class="btn btn-outline-light btn-sm me-2">Panel</a>
                    <a href="inventario.php" class="btn btn-outline-info btn-sm">Inventario</a>
                </div>
            </nav>

            <div class="product-grid">
                <div class="row g-3">
                    <?php foreach($productos as $p): ?>
                    <div class="col-6 col-sm-4 col-lg-3">
                        <button class="btn btn-product w-100" 
                                onclick="addToCart(<?php echo $p['producto_id']; ?>, '<?php echo addslashes($p['nombre']); ?>', <?php echo $p['precio']; ?>)">
                            <img src="img/<?php echo $p['imagen']; ?>" onerror="this.src='img/default.png'">
                            <span class="fw-bold small text-dark"><?php echo $p['nombre']; ?></span>
                            <span class="badge bg-primary mt-1">$<?php echo number_format($p['precio'], 2); ?></span>
                        </button>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="col-md-4 ticket-area">
            <h4 class="fw-bold mb-4"><i class="bi bi-receipt"></i> Detalle de Venta</h4>
            
            <div class="ticket-items" id="ticket-items">
                <p class="text-center text-muted mt-5">No hay productos seleccionados</p>
            </div>

            <div class="total-section">
                <div class="d-flex justify-content-between mb-2">
                    <span class="h5">Total a Pagar:</span>
                    <span class="h5 fw-bold text-success" id="total-val">$0.00</span>
                </div>

                <form action="procesar_venta.php" method="POST">
                    <input type="hidden" name="items_json" id="items_json">
                    <input type="hidden" name="total_venta" id="total_venta" value="0">
                    
                    <div class="row g-2">
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-danger w-100 py-3" onclick="clearCart()">
                                <i class="bi bi-trash"></i> Vaciar
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="submit" class="btn btn-success w-100 py-3 fw-bold shadow-sm">
                                PAGAR <i class="bi bi-arrow-right-circle"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let cart = [];

    /**
     * Agrega productos al carrito usando 'producto_id'
     * para mantener compatibilidad con el procedimiento de MySQL
     */
    function addToCart(id, nombre, precio) {
        // Buscamos si ya existe el producto en el carrito por su ID real
        let item = cart.find(i => i.producto_id === id);
        
        if(item) {
            item.cantidad++;
        } else {
            // Estructura idéntica a la que espera sp_realizar_pedido
            cart.push({
                producto_id: id, 
                nombre: nombre, 
                precio: precio, 
                cantidad: 1
            });
        }
        renderTicket();
    }

    /**
     * Limpia el carrito
     */
    function clearCart() {
        if(confirm('¿Vaciar el pedido actual?')) {
            cart = [];
            renderTicket();
        }
    }

    /**
     * Dibuja los elementos en pantalla y actualiza los inputs ocultos
     */
    function renderTicket() {
        const container = document.getElementById('ticket-items');
        const inputJson = document.getElementById('items_json');
        const inputTotal = document.getElementById('total_venta');
        
        let html = "";
        let total = 0;

        if(cart.length === 0) {
            container.innerHTML = '<div class="text-center text-muted mt-5"><i class="bi bi-cart-x display-4"></i><p>Carrito vacío</p></div>';
            document.getElementById('total-val').innerText = "$0.00";
            inputJson.value = "";
            inputTotal.value = "0";
            return;
        }

        cart.forEach((item, index) => {
            let subtotal = item.precio * item.cantidad;
            total += subtotal;
            html += `
                <div class="d-flex justify-content-between align-items-center mb-3 p-2 border-bottom shadow-sm rounded bg-light">
                    <div>
                        <span class="fw-bold">${item.nombre}</span> <br>
                        <small class="text-muted">${item.cantidad} x $${item.precio.toFixed(2)}</small>
                    </div>
                    <div class="text-end">
                        <span class="fw-bold text-primary">$${subtotal.toFixed(2)}</span>
                    </div>
                </div>
            `;
        });

        container.innerHTML = html;
        document.getElementById('total-val').innerText = "$" + total.toFixed(2);
        
        // Actualizar datos para el POST (IMPORTANTE)
        inputJson.value = JSON.stringify(cart);
        inputTotal.value = total.toFixed(2);
    }
</script>

</body>
</html>