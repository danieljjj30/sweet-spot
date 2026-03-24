<?php
require 'config.php'; // Solo conexión, sin auth.php para que sea público
$productos = $pdo->query("SELECT * FROM producto WHERE activo = 1 AND stock > 0")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sweet Spot | Tienda Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card-producto { border-radius: 15px; border: none; transition: 0.3s; }
        .btn-whatsapp { background-color: #25d366; color: white; font-weight: bold; }
        #carrito-flotante { position: fixed; bottom: 20px; right: 20px; z-index: 1000; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-light bg-white shadow-sm mb-4">
    <div class="container text-center">
        <a class="navbar-brand fw-bold" href="#">🍯 SWEET SPOT</a>
    </div>
</nav>

<div class="container">
    <div class="row g-4">
        <?php foreach($productos as $p): ?>
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card h-100 card-producto shadow-sm">
                <img src="img/<?php echo $p['imagen']; ?>" class="card-img-top p-2" style="height:150px; object-fit:contain;">
                <div class="card-body text-center">
                    <h6 class="fw-bold"><?php echo $p['nombre']; ?></h6>
                    <p class="text-success fw-bold mb-2">$<?php echo number_format($p['precio'], 2); ?></p>
                    <button class="btn btn-outline-primary btn-sm w-100" 
                            onclick="agregarAlCarrito('<?php echo $p['nombre']; ?>', <?php echo $p['precio']; ?>)">
                        + Agregar
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div id="carrito-flotante">
    <button class="btn btn-whatsapp btn-lg shadow-lg p-3" onclick="enviarWhatsApp()">
        <i class="bi bi-whatsapp"></i> Pedir por WhatsApp (<span id="cont-carrito">0</span>)
    </button>
</div>

<script>
let carrito = [];

function agregarAlCarrito(nombre, precio) {
    carrito.push({ nombre, precio });
    document.getElementById('cont-carrito').innerText = carrito.length;
    alert(nombre + " agregado al carrito");
}

function enviarWhatsApp() {
    if (carrito.length === 0) {
        alert("El carrito está vacío");
        return;
    }

    let numeroTel = "584121422179"; // PON AQUÍ TU NÚMERO DE WHATSAPP (con código de país)
    let mensaje = "¡Hola Sweet Spot! Quisiera hacer un pedido:\n\n";
    let total = 0;

    carrito.forEach((item, index) => {
        mensaje += `- ${item.nombre}: $${item.precio}\n`;
        total += item.precio;
    });

    mensaje += `\n*Total a pagar: $${total.toFixed(2)}*`;
    
    // Codificar mensaje para URL
    let url = `https://wa.me/${numeroTel}?text=${encodeURIComponent(mensaje)}`;
    window.open(url, '_blank');
}
</script>
</body>
</html>