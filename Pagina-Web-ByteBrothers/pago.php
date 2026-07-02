<?php
session_start();
if (!isset($_SESSION['usuario'])) { 
    header("Location: login.php"); 
    exit(); 
}

// Array oficial de productos para validar y calcular precios
$productos = [
    0 => ["nombre" => "Intel Core i9-14900K", "desc" => "24 núcleos, hasta 6.0 GHz", "precio" => 589.99, "img" => "producto1.jpg"],
    1 => ["nombre" => "NVIDIA RTX 4090", "desc" => "24GB GDDR6X, DLSS 3", "precio" => 1799.00, "img" => "producto2.jpg"],
    2 => ["nombre" => "Corsair Vengeance 32GB", "desc" => "DDR5 6000MHz CL30", "precio" => 115.50, "img" => "producto3.jpg"],
    3 => ["nombre" => "Samsung 990 Pro 2TB", "desc" => "NVMe M.2 SSD PCIe 4.0", "precio" => 174.99, "img" => "producto4.jpg"],
    4 => ["nombre" => "LG UltraGear 27\"", "desc" => "4K, 144Hz, 1ms IPS", "precio" => 649.00, "img" => "producto5.jpg"],
    5 => ["nombre" => "Logitech G Pro X", "desc" => "Teclado Mecánico TKL", "precio" => 129.99, "img" => "producto6.jpg"],
    6 => ["nombre" => "Logitech G Pro X Superlight", "desc" => "Mouse Inalámbrico Pro", "precio" => 149.99, "img" => "producto7.jpg"],
    7 => ["nombre" => "HyperX Cloud III", "desc" => "Auriculares Gaming 7.1", "precio" => 99.99, "img" => "producto8.jpg"],
    
    // NUEVOS 8 PRODUCTOS QUE LE FALTABAN A TU CARRITO Y PAGO
    8 => ["nombre" => "AMD Ryzen 7 7800X3D", "desc" => "8 núcleos, 16 hilos, la bestia del gaming", "precio" => 449.00, "img" => "producto9.jpg"],
    9 => ["nombre" => "ASUS ROG Ryujin III 360", "desc" => "Refrigeración líquida con pantalla LCD premium", "precio" => 329.50, "img" => "producto10.jpg"],
    10 => ["nombre" => "MSI MPG Z790 Carbon WiFi", "desc" => "Placa base de gama alta con soporte DDR5", "precio" => 379.99, "img" => "producto11.jpg"],
    11 => ["nombre" => "Lian Li O11 Dynamic EVO", "desc" => "Gabinete modular con diseño de cristal templado", "precio" => 169.99, "img" => "producto12.jpg"],
    12 => ["nombre" => "Seasonic Vertex GX-1000", "desc" => "Fuente de 1000W 80+ Gold con estándar ATX 3.0", "precio" => 219.00, "img" => "producto13.jpg"],
    13 => ["nombre" => "ASUS ROG Swift OLED 27\"", "desc" => "Monitor gaming OLED, 240Hz, respuesta de 0.03ms", "precio" => 899.99, "img" => "producto14.jpg"],
    14 => ["nombre" => "Wooting 60HE", "desc" => "Teclado mecánico analógico ultra rápido", "precio" => 199.50, "img" => "producto15.jpg"],
    15 => ["nombre" => "Secretlab Titan EVO", "desc" => "Silla ergonómica premium ajustable para largas sesiones", "precio" => 549.00, "img" => "producto16.jpg"]
];

function obtenerPrecioNumerico($precioStr) {
    return floatval(str_replace(['$', ','], '', $precioStr));
}

$compraExitosa = false;
$totalFinal = 0;

// Calcular el total actual si hay productos en el carrito
if (!empty($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $id => $cantidad) {
        if (isset($productos[$id])) {
            $totalFinal += obtenerPrecioNumerico($productos[$id]['precio']) * $cantidad;
        }
    }
}

// Procesar el formulario cuando le dan a "Finalizar Compra"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['finalizar_compra'])) {
    $nombreCliente = htmlspecialchars($_POST['nombre']);
    unset($_SESSION['carrito']); // ¡Vaciamos el carrito de verdad en la sesión!
    $compraExitosa = true;
}

// Si no ha comprado y el carrito está vacío, lo regresamos a los productos
if (!$compraExitosa && empty($_SESSION['carrito'])) {
    header("Location: productos.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra - ByteBrothers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .checkout-container { background-color: #0a141e; border: 1px solid #00d4ff; border-radius: 10px; padding: 30px; }
        .form-control, .form-select { background-color: #111a24 !important; border: 1px solid #333 !important; color: white !important; }
        .form-control:focus, .form-select:focus { border-color: #00d4ff !important; box-shadow: 0 0 10px rgba(0, 212, 255, 0.2) !important; }
        .summary-box { background-color: rgba(255, 255, 255, 0.02); border-radius: 8px; padding: 20px; border-left: 4px solid #00d4ff; }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo"><a href="index.php" style="font-size: 1.5rem; color: #00d4ff; font-weight: bold; text-decoration: none;">BYTEBROTHERS</a></div>
        <div class="menu">
            <a href="index.php">Inicio</a>
            <a href="productos.php">Productos</a>
            <a href="carrito.php">🛒</a>
        </div>
        <div class="user-info">
            <span><?php echo $_SESSION['usuario'] ?? 'Usuario'; ?></span> 
            <a href="logout.php" class="logout-btn">Salir</a>
        </div>
    </nav>

    <div class="container mt-5" style="padding-top: 80px; max-width: 1000px;">
        
        <?php if ($compraExitosa): ?>
            <!-- PANTALLA DE ÉXITO -->
            <div class="text-center checkout-container my-5">
                <h1 style="color: #22c55e; font-size: 3.5rem; margin-bottom: 20px;">✓ ¡Pedido Confirmado!</h1>
                <p class="fs-4 text-white">Gracias por tu compra, <span style="color: #00d4ff; font-weight: bold;"><?php echo $nombreCliente; ?></span>.</p>
                <p class="text-muted">Tu orden <span class="text-info">#BB-<?php echo rand(10000, 99999); ?></span> está siendo procesada de manera ficticia.</p>
                <div class="my-4 p-3 style" style="background: rgba(34, 197, 94, 0.1); border-radius: 8px; display: inline-block;">
                    <span class="text-white fs-5">Monto total pagado simulado: </span>
                    <strong style="color: #22c55e; font-size: 1.4rem;">$<?php echo number_format($_POST['total_pagar_hidden'], 2); ?></strong>
                </div>
                <div class="mt-4">
                    <a href="productos.php" class="btn btn-outline-info btn-lg">Volver a la tienda</a>
                </div>
            </div>

        <?php else: ?>
            <!-- FORMULARIO DE CHECKOUT Y RESUMEN -->
            <h2 style="color: #00d4ff; margin-bottom: 30px; text-align: center;">Pasarela de Pago Ficticia</h2>
            
            <div class="row g-4">
                <!-- Columna Izquierda: Formulario -->
                <div class="col-md-6">
                    <div class="checkout-container">
                        <h4 class="text-white mb-4">Datos de Facturación</h4>
                        <form method="POST" action="pago.php">
                            <!-- Pasamos el total oculto para recuperarlo en la pantalla de éxito -->
                            <input type="hidden" name="total_pagar_hidden" value="<?php echo $totalFinal; ?>">
                            
                            <div class="mb-3">
                                <label class="text-muted form-label">Nombre Completo</label>
                                <input type="text" name="nombre" class="form-control" placeholder="Ej. Juan Pérez" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="text-muted form-label">Dirección de Envío</label>
                                <input type="text" name="direccion" class="form-control" placeholder="Calle, Avenida, Ciudad" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="text-muted form-label">Método de Pago Simulado</label>
                                <select class="form-select" name="metodo_pago">
                                    <option value="tarjeta">💳 Tarjeta de Crédito / Débito</option>
                                    <option value="paypal">🅿 PayPal</option>
                                    <option value="crypto">⚡ Bitcoin / Crypto</option>
                                </select>
                            </div>
                            
                            <button type="submit" name="finalizar_compra" class="btn btn-success btn-lg w-100 fw-bold" style="box-shadow: 0 4px 15px rgba(42, 167, 69, 0.4);">
                                Finalizar Compra ($<?php echo number_format($totalFinal, 2); ?>)
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Columna Derecha: Resumen de Compra -->
                <div class="col-md-6">
                    <div class="checkout-container h-100">
                        <h4 class="text-white mb-4">Resumen del Pedido</h4>
                        <div class="summary-box">
                            <ul class="list-unstyled mb-0">
                                <?php 
                                foreach ($_SESSION['carrito'] as $id => $cantidad): 
                                    if (isset($productos[$id])):
                                        $p = $productos[$id];
                                        $subtotalItem = obtenerPrecioNumerico($p['precio']) * $cantidad;
                                ?>
                                    <li class="d-flex justify-content-between align-items-center mb-3 text-white">
                                        <div>
                                            <span class="fw-bold text-info"><?php echo $cantidad; ?>x</span> 
                                            <?php echo $p['nombre']; ?>
                                        </div>
                                        <span class="text-muted">$<?php echo number_format($subtotalItem, 2); ?></span>
                                    </li>
                                <?php 
                                    endif;
                                endforeach; 
                                ?>
                                <hr style="border-color: #333;">
                                <li class="d-flex justify-content-between align-items-center text-white fs-5 pt-2">
                                    <strong>Total a Pagar:</strong>
                                    <strong style="color: #22c55e;">$<?php echo number_format($totalFinal, 2); ?></strong>
                                </li>
                            </ul>
                        </div>
                        <p class="text-muted small mt-4 text-center">
                            🔒 Entorno seguro simulado. Ningún cargo real será efectuado a tus cuentas.
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>