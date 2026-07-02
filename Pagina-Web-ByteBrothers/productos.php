<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

// --- SOLUCIÓN PARA EL ERROR DE "ARRAY OFFSET" ---
// En lugar de iterar, usamos array_sum para contar el total de artículos
$total_articulos_carrito = 0;
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    $total_articulos_carrito = array_sum($_SESSION['carrito']);
}

$productos = [
    ["nombre" => "Intel Core i9-14900K", "desc" => "24 núcleos, hasta 6.0 GHz", "precio" => 589.99, "img" => "producto1.jpg"],
    ["nombre" => "NVIDIA RTX 4090", "desc" => "24GB GDDR6X, DLSS 3", "precio" => 1799.00, "img" => "producto2.jpg"],
    ["nombre" => "Corsair Vengeance 32GB", "desc" => "DDR5 6000MHz CL30", "precio" => 115.50, "img" => "producto3.jpg"],
    ["nombre" => "Samsung 990 Pro 2TB", "desc" => "NVMe M.2 SSD PCIe 4.0", "precio" => 174.99, "img" => "producto4.jpg"],
    ["nombre" => "LG UltraGear 27\"", "desc" => "4K, 144Hz, 1ms IPS", "precio" => 649.00, "img" => "producto5.jpg"],
    ["nombre" => "Logitech G Pro X", "desc" => "Teclado Mecánico TKL", "precio" => 129.99, "img" => "producto6.jpg"],
    ["nombre" => "Logitech G Pro X Superlight", "desc" => "Mouse Inalámbrico Pro", "precio" => 149.99, "img" => "producto7.jpg"],
    ["nombre" => "HyperX Cloud III", "desc" => "Auriculares Gaming 7.1", "precio" => 99.99, "img" => "producto8.jpg"],
    
    // NUEVOS 8 PRODUCTOS AGREGADOS
    ["nombre" => "AMD Ryzen 7 7800X3D", "desc" => "8 núcleos, 16 hilos, la bestia del gaming", "precio" => 449.00, "img" => "producto9.jpg"],
    ["nombre" => "ASUS ROG Ryujin III 360", "desc" => "Refrigeración líquida con pantalla LCD premium", "precio" => 329.50, "img" => "producto10.jpg"],
    ["nombre" => "MSI MPG Z790 Carbon WiFi", "desc" => "Placa base de gama alta con soporte DDR5", "precio" => 379.99, "img" => "producto11.jpg"],
    ["nombre" => "Lian Li O11 Dynamic EVO", "desc" => "Gabinete modular con diseño de cristal templado", "precio" => 169.99, "img" => "producto12.jpg"],
    ["nombre" => "Seasonic Vertex GX-1000", "desc" => "Fuente de 1000W 80+ Gold con estándar ATX 3.0", "precio" => 219.00, "img" => "producto13.jpg"],
    ["nombre" => "ASUS ROG Swift OLED 27\"", "desc" => "Monitor gaming OLED, 240Hz, respuesta de 0.03ms", "precio" => 899.99, "img" => "producto14.jpg"],
    ["nombre" => "Wooting 60HE", "desc" => "Teclado mecánico analógico ultra rápido", "precio" => 199.50, "img" => "producto15.jpg"],
    ["nombre" => "Secretlab Titan EVO", "desc" => "Silla ergonómica premium ajustable para largas sesiones", "precio" => 549.00, "img" => "producto16.jpg"]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - ByteBrothers</title>
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Estilos internos para el botón flotante, efectos y el índice del carrito -->
    <style>
        /* Contenedor relativo para poder posicionar el índice sobre el ícono */
        .carrito-link-container {
            position: relative;
            display: inline-block;
        }

        /* El círculo indicador (Badge) */
        .carrito-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background-color: #ef4444; /* Rojo vibrante */
            color: white;
            font-size: 0.75rem;
            font-weight: bold;
            border-radius: 50%;
            padding: 2px 6px;
            min-width: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
            pointer-events: none; /* Evita interferencias con el click */
        }

        .boton-flotante-carrito {
            position: fixed !important;
            bottom: 30px !important;
            right: 30px !important;
            left: auto !important;
            background-color: #22c55e !important;
            color: white !important;
            padding: 15px 25px !important;
            border-radius: 50px !important;
            text-decoration: none !important;
            font-weight: bold !important;
            font-size: 1.1rem !important;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5) !important;
            z-index: 9999 !important;
            border: none !important;
            cursor: pointer !important;
            transition: all 0.3s ease !important;
            animation: latidoBoton 2s infinite !important;
        }
        
        .boton-flotante-carrito:hover {
            background-color: #16a34a !important;
            transform: scale(1.1) !important;
            animation: none !important;
        }

        @keyframes latidoBoton {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .producto-card {
            transition: border-color 0.3s ease, box-shadow 0.3s ease, background 0.3s ease !important;
        }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="logo"><a href="index.php" style="font-size: 1.5rem; color: #00d4ff; font-weight: bold; text-decoration: none;">BYTEBROTHERS</a></div>
    <div class="menu">
        <a href="index.php">Inicio</a>
        <a href="productos.php">Productos</a>
        
        <!-- Carrito con el indicador dinámico -->
        <div class="carrito-link-container">
            <a href="carrito.php">🛒</a>
            <?php if ($total_articulos_carrito > 0): ?>
                <span class="carrito-badge" id="badge-nav"><?php echo $total_articulos_carrito; ?></span>
            <?php endif; ?>
        </div>
    </div>
    <div class="user-info">
        <span><?php echo $_SESSION['usuario']; ?></span> 
        <a href="logout.php" class="logout-btn">Salir</a>
    </div>
</nav>

<div class="productos-container">
    <div class="contenedor-titulo-brillante">
        <h1>Catálogo</h1>
    </div>
    
    <div class="grid-productos">
        <?php foreach ($productos as $id => $p): ?>
            <div class="producto-card" id="card-<?php echo $id; ?>">
                <div style="background:white; border-radius:10px; padding:10px; margin-bottom:10px;">
                    <img src="img/<?php echo $p['img']; ?>" style="width:100%; height:150px; object-fit:contain;">
                </div>
                <h3><?php echo $p['nombre']; ?></h3>
                <p style="font-size: 0.8rem; color: #aaa;"><?php echo $p['desc']; ?></p>
                
                <p>Precio: $<span class="precio-unitario"><?php echo $p['precio']; ?></span></p>
                
                <a href="detalle.php?id=<?php echo $id; ?>" style="display:block; margin: 10px 0; color:#00d4ff; text-decoration:none;">Ver más detalles</a>

                <!-- Selectores de cantidad (Límite 12) -->
                <div style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-bottom: 12px;">
                    <button type="button" onclick="cambiarCantidad(this, -1)" style="padding: 5px 12px; cursor:pointer;">-</button>
                    <input type="text" name="cantidad" value="1" readonly style="width:30px; text-align:center; background:none; color:white; border:none; font-weight:bold;">
                    <button type="button" onclick="cambiarCantidad(this, 1)" style="padding: 5px 12px; cursor:pointer;">+</button>
                </div>
                
                <p style="font-weight:bold; color:#00d4ff; margin-bottom:15px;">Total: $<span class="total-mostrar"><?php echo number_format($p['precio'], 2); ?></span></p>
                
                <!-- Checkbox manual -->
                <label style="display: flex; justify-content: center; align-items: center; gap: 8px; cursor: pointer; color: #00d4ff; font-size: 0.9rem;">
                    <input type="checkbox" class="chk-producto" data-id="<?php echo $id; ?>" onchange="toggleSeleccionManual(this)" style="transform: scale(1.2); cursor: pointer;">
                    <span>Llevar producto</span>
                </label>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- BOTÓN FLOTANTE -->
<button type="button" onclick="enviarProductosSeleccionados()" class="boton-flotante-carrito">
    🛒 Ver Carrito
</button>

<script>
function cambiarCantidad(btn, cambio) {
    let card = btn.closest('.producto-card');
    let input = card.querySelector('input[name="cantidad"]');
    let checkbox = card.querySelector('.chk-producto');
    let precioUnitario = parseFloat(card.querySelector('.precio-unitario').innerText);
    
    let nuevaCantidad = parseInt(input.value) + cambio;
    if (nuevaCantidad < 1) nuevaCantidad = 1;
    if (nuevaCantidad > 12) nuevaCantidad = 12;
    
    input.value = nuevaCantidad;
    let nuevoTotal = (precioUnitario * nuevaCantidad).toFixed(2);
    card.querySelector('.total-mostrar').innerText = nuevoTotal;
    
    checkbox.checked = true;
    actualizarEstiloCard(card, true);
}

function toggleSeleccionManual(chk) {
    let card = chk.closest('.producto-card');
    actualizarEstiloCard(card, chk.checked);
}

function actualizarEstiloCard(card, seleccionado) {
    if (seleccionado) {
        card.style.borderColor = '#00d4ff';
        card.style.boxShadow = '0 0 15px rgba(0, 212, 255, 0.3)';
        card.style.background = 'rgba(0, 212, 255, 0.04)';
    } else {
        card.style.borderColor = '#333';
        card.style.boxShadow = 'none';
        card.style.background = 'rgba(255, 255, 255, 0.03)';
    }
}

// ... (dentro de tu script en productos.php)
function enviarProductosSeleccionados() {
    let checkboxes = document.querySelectorAll('.chk-producto:checked');
    
    if (checkboxes.length === 0) {
        alert('¡Bro, selecciona al menos un producto!');
        return;
    }
    
    let form = document.createElement('form');
    form.method = 'POST';
    form.action = 'carrito.php';
    
    // Campo oculto para identificar la acción
    let inputAccion = document.createElement('input');
    inputAccion.type = 'hidden';
    inputAccion.name = 'accion';
    inputAccion.value = 'agregar_multiples';
    form.appendChild(inputAccion);
    
    checkboxes.forEach((chk, index) => {
        let id = chk.getAttribute('data-id');
        let card = chk.closest('.producto-card');
        let cantidad = card.querySelector('input[name="cantidad"]').value;
        
        // Creamos los inputs dinámicos
        let inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = `productos[${index}][id]`;
        inputId.value = id;
        form.appendChild(inputId);
        
        let inputCant = document.createElement('input');
        inputCant.type = 'hidden';
        inputCant.name = `productos[${index}][cantidad]`;
        inputCant.value = cantidad;
        form.appendChild(inputCant);
    });
    
    document.body.appendChild(form);
    form.submit();
}
</script>
</body>
</html>