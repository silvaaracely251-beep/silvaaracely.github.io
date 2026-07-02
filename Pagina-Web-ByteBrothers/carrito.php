<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Si no existe el carrito, lo inicializamos
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

// 1. EL ARRAY COMPLETO DE 16 PRODUCTOS (Actualizado)
$productos = [
    0 => [
        "nombre" => "Intel Core i9-14900K", 
        "desc" => "Poder absoluto de procesamiento.", 
        "precio" => "$589.99", "img" => "producto1.jpg"
    ],
    1 => [
        "nombre" => "NVIDIA RTX 4090", 
        "desc" => "La joya de la corona gráfica.", 
        "precio" => "$1,799.00", "img" => "producto2.jpg"
    ],
    2 => [
        "nombre" => "Corsair Vengeance 32GB", 
        "desc" => "Velocidad DDR5 de élite.", 
        "precio" => "$115.50", "img" => "producto3.jpg"
    ],
    3 => [
        "nombre" => "Samsung 990 Pro 2TB", 
        "desc" => "Carga todo en un instante.", 
        "precio" => "$174.99", "img" => "producto4.jpg"
    ],
    4 => [
        "nombre" => "LG UltraGear 27\"", 
        "desc" => "Claridad 4K sin límites.", 
        "precio" => "$649.00", "img" => "producto5.jpg"
    ],
    5 => [
        "nombre" => "Logitech G Pro X", 
        "desc" => "Precisión profesional TKL.", 
        "precio" => "$129.99", "img" => "producto6.jpg"
    ],
    6 => [
        "nombre" => "Logitech G Pro X Superlight", 
        "desc" => "Agilidad pura, sin cables.", 
        "precio" => "$149.99", "img" => "producto7.jpg"
    ],
    7 => [
        "nombre" => "HyperX Cloud III", 
        "desc" => "Inmersión total, sonido 7.1.", 
        "precio" => "$99.99", "img" => "producto8.jpg"
    ],
    
    // NUEVOS 8 PRODUCTOS QUE LE FALTABAN A ESTE ARCHIVO
    8 => [
        "nombre" => "AMD Ryzen 7 7800X3D", 
        "desc" => "8 núcleos, 16 hilos, la bestia del gaming.", 
        "precio" => "$449.00", "img" => "producto9.jpg"
    ],
    9 => [
        "nombre" => "ASUS ROG Ryujin III 360", 
        "desc" => "Refrigeración líquida con pantalla LCD premium.", 
        "precio" => "$329.50", "img" => "producto10.jpg"
    ],
    10 => [
        "nombre" => "MSI MPG Z790 Carbon WiFi", 
        "desc" => "Placa base de gama alta con soporte DDR5.", 
        "precio" => "$379.99", "img" => "producto11.jpg"
    ],
    11 => [
        "nombre" => "Lian Li O11 Dynamic EVO", 
        "desc" => "Gabinete modular con diseño de cristal templado.", 
        "precio" => "$169.99", "img" => "producto12.jpg"
    ],
    12 => [
        "nombre" => "Seasonic Vertex GX-1000", 
        "desc" => "Fuente de 1000W 80+ Gold con estándar ATX 3.0.", 
        "precio" => "$219.00", "img" => "producto13.jpg"
    ],
    13 => [
        "nombre" => "ASUS ROG Swift OLED 27\"", 
        "desc" => "Monitor gaming OLED, 240Hz, respuesta de 0.03ms.", 
        "precio" => "$899.99", "img" => "producto14.jpg"
    ],
    14 => [
        "nombre" => "Wooting 60HE", 
        "desc" => "Teclado mecánico analógico ultra rápido.", 
        "precio" => "$199.50", "img" => "producto15.jpg"
    ],
    15 => [
        "nombre" => "Secretlab Titan EVO", 
        "desc" => "Silla ergonómica premium ajustable para largas sesiones.", 
        "precio" => "$549.00", "img" => "producto16.jpg"
    ]
];

// Función auxiliar para convertir el texto de precio ($1,799.00) a un número puro (1799.00)
function obtenerPrecioNumerico($precioStr) {
    return floatval(str_replace(['$', ','], '', $precioStr));
}

/* ==========================================================================
   2. PROCESAMIENTO DE ACCIONES (POST Y GET)
   ========================================================================== */

// CASO A: Viene desde productos.php (Múltiples productos seleccionados en grupo)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'agregar_multiples') {
    if (isset($_POST['productos']) && is_array($_POST['productos'])) {
        foreach ($_POST['productos'] as $prod) {
            $id = intval($prod['id']);
            $cantidad = intval($prod['cantidad']);
            
            if (isset($productos[$id])) {
                if (isset($_SESSION['carrito'][$id])) {
                    $_SESSION['carrito'][$id] += $cantidad;
                } else {
                    $_SESSION['carrito'][$id] = $cantidad;
                }
                // Forzamos el límite de 12 unidades por artículo en el carrito
                if ($_SESSION['carrito'][$id] > 12) {
                    $_SESSION['carrito'][$id] = 12;
                }
            }
        }
    }
    header("Location: carrito.php");
    exit();
}

// CASO B: Viene desde detalle.php (Un solo producto añadido)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : -1;
    $cantidad = isset($_POST['cantidad']) ? intval($_POST['cantidad']) : 1;
    
    if (isset($productos[$id])) {
        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id] += $cantidad;
        } else {
            $_SESSION['carrito'][$id] = $cantidad;
        }
        // Límite de 12 unidades
        if ($_SESSION['carrito'][$id] > 12) {
            $_SESSION['carrito'][$id] = 12;
        }
    }
    header("Location: carrito.php");
    exit();
}

// CASO C: Eliminar un producto individual desde el mismo carrito (Vía GET)
if (isset($_GET['accion']) && $_GET['accion'] === 'eliminar' && isset($_GET['id'])) {
    $idEliminar = intval($_GET['id']);
    if (isset($_SESSION['carrito'][$idEliminar])) {
        unset($_SESSION['carrito'][$idEliminar]);
    }
    header("Location: carrito.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito - ByteBrothers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .table-dark {
            --bs-table-bg: #0a141e !important;
            border-color: #00d4ff !important;
        }
        .img-carrito {
            width: 50px;
            height: 50px;
            object-fit: contain;
            background: white;
            border-radius: 5px;
            padding: 2px;
            margin-right: 15px;
        }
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

    <!-- Contenido Principal -->
    <div class="container mt-5" style="padding-top: 80px; max-width: 900px;">
        <h2 style="color: #00d4ff; margin-bottom: 30px; text-align: center;">Tu Carrito de Compras</h2>
        
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle" style="border: 1px solid #00d4ff;">
                <thead>
                    <tr style="color: #00d4ff; border-bottom: 2px solid #00d4ff;">
                        <th>Producto</th>
                        <th class="text-center">Precio Unitario</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-center">Subtotal</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $granTotal = 0;
                    
                    if (empty($_SESSION['carrito'])): 
                    ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: #aaa;">
                                ¡Tu carrito está vacío, Ve al catálogo a buscar componentes.
                            </td>
                        </tr>
                    <?php 
                    else: 
                        foreach ($_SESSION['carrito'] as $id => $cantidad):
                            if (isset($productos[$id])):
                                $p = $productos[$id];
                                $precioNum = obtenerPrecioNumerico($p['precio']);
                                $subtotal = $precioNum * $cantidad;
                                $granTotal += $subtotal;
                    ?>
                        <tr>
                            <!-- Imagen y Nombre -->
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="img/<?php echo $p['img']; ?>" class="img-carrito" alt="Componente">
                                    <span class="fw-bold text-white"><?php echo $p['nombre']; ?></span>
                                </div>
                            </td>
                            <!-- Precio -->
                            <td class="text-center"><?php echo $p['precio']; ?></td>
                            <!-- Cantidad -->
                            <td class="text-center">
                                <span class="badge bg-secondary fs-6" style="padding: 8px 15px;"><?php echo $cantidad; ?></span>
                            </td>
                            <!-- Subtotal -->
                            <td class="text-center text-info fw-bold">
                                $<?php echo number_format($subtotal, 2); ?>
                            </td>
                            <!-- Botón Eliminar -->
                            <td class="text-center">
                                <a href="carrito.php?accion=eliminar&id=<?php echo $id; ?>" class="btn btn-sm btn-danger" style="font-weight: bold;">
                                    ✕ Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php 
                            endif;
                        endforeach; 
                    ?>
                        <!-- Fila del Gran Total Final -->
                        <tr style="border-top: 2px solid #00d4ff; background-color: rgba(0, 212, 255, 0.05) !important;">
                            <td colspan="3" class="text-end fw-bold text-white" style="font-size: 1.2rem; padding: 15px;">Total Compra:</td>
                            <td class="text-center fw-bold text-success" style="font-size: 1.3rem; padding: 15px;">
                                $<?php echo number_format($granTotal, 2); ?>
                            </td>
                            <td></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Botones de Acción Inferiores -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <a href="productos.php" class="btn btn-outline-info" style="font-weight: bold; padding: 10px 20px;">
                &larr; Volver al catálogo
            </a>
            
            <?php if (!empty($_SESSION['carrito'])): ?>
                <a href="pago.php" class="btn btn-success" style="font-weight: bold; padding: 10px 25px; box-shadow: 0 4px 15px rgba(40, 167, 69, 0.4);">
                    Proceder al Pago &rarr;
                </a>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>