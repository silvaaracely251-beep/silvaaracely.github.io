<?php
session_start();
if (!isset($_SESSION['usuario'])) { header("Location: login.php"); exit(); }

// --- LÓGICA PARA EL CONTADOR DEL CARRITO ---
$total_articulos_carrito = 0;
if (isset($_SESSION['carrito']) && is_array($_SESSION['carrito'])) {
    $total_articulos_carrito = array_sum($_SESSION['carrito']);
}

// Array de productos destacados
$destacados = [
    ["nombre" => "Micrófono Pro", "desc" => "Condensador cardioide, alta fidelidad.", "precio" => "$129.99", "img" => "producto6.jpg"],
    ["nombre" => "Silla Ergonómica", "desc" => "Soporte lumbar y reposabrazos 4D.", "precio" => "$249.50", "img" => "producto2.jpg"],
    ["nombre" => "Audífonos ANC", "desc" => "Cancelación de ruido, 40h batería.", "precio" => "$99.99", "img" => "producto8.jpg"],
    ["nombre" => "Teclado Pro RGB", "desc" => "Mecánico, switches ópticos ultra rápidos.", "precio" => "$159.99", "img" => "producto3.jpg"]
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio - ByteBrothers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        /* Estilos para el badge del carrito */
        .carrito-container { position: relative; display: inline-block; }
        .carrito-badge {
            position: absolute; top: -10px; right: -10px; background: #ef4444; 
            color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; font-weight: bold;
        }

        @keyframes deslizarIzquierdaDerecha {
            from { transform: translateX(-100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .titulo-animado {
            color: #00d4ff; font-size: 2.8rem; font-weight: bold; text-transform: uppercase;
            text-shadow: 0 0 20px rgba(0, 212, 255, 0.6); text-align: center;
            margin-top: 60px; margin-bottom: 20px; letter-spacing: 2px;
            animation: deslizarIzquierdaDerecha 1.2s ease-out forwards;
        }

        .productos-container {
            display: flex !important; justify-content: center !important;
            width: 100% !important; max-width: 1400px !important;
            margin: 0 auto !important; padding: 20px !important;
        }

        .grid-productos {
            display: flex !important; flex-wrap: wrap !important;
            justify-content: center !important; gap: 25px !important;
            width: 100% !important;
        }

        .producto-card { flex: 0 1 280px !important; margin: 0 !important; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo"><a href="index.php" style="font-size: 1.5rem; color: #00d4ff; font-weight: bold; text-decoration: none;">BYTEBROTHERS</a></div>
        <div class="menu">
            <a href="index.php">Inicio</a>
            <a href="productos.php">Productos</a>
            <div class="carrito-container">
                <a href="carrito.php" style="text-decoration: none; font-size: 1.2rem;">🛒</a>
                <?php if ($total_articulos_carrito > 0): ?>
                    <span class="carrito-badge"><?php echo $total_articulos_carrito; ?></span>
                <?php endif; ?>
            </div>
        </div>
        <div class="user-info">
            <span><?php echo $_SESSION['usuario']; ?></span> 
            <a href="logout.php" class="logout-btn">Salir</a>
        </div>
    </nav>

    <div class="contenedor-brillante animacion-flotante">
        <h1>ByteBrothers</h1>
        <p>Determinación en cada byte, soluciones de confianza</p>
        <a href="productos.php" class="btn-shop">Ver Catálogo</a>
    </div>
    
    <div class="container-fluid" style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
        <div class="row g-4">
            <div class="col-md-6">
                <div id="carruselIzquierdo" class="carousel slide" data-bs-ride="carousel" style="border: 3px solid #00d4ff; border-radius: 15px; overflow: hidden; box-shadow: 0 0 25px rgba(0, 212, 255, 0.5);">
                    <div class="carousel-inner">
                        <div class="carousel-item active"><img src="img/muestra1.jpg" class="d-block w-100" alt="Muestra" style="height: 400px; object-fit: cover;"></div>
                        <div class="carousel-item"><img src="img/muestra2.jpg" class="d-block w-100" alt="Muestra" style="height: 400px; object-fit: cover;"></div>
                        <div class="carousel-item"><img src="img/muestra3.jpg" class="d-block w-100" alt="Muestra" style="height: 400px; object-fit: cover;"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div id="carruselDerecho" class="carousel slide" data-bs-ride="carousel" style="border: 3px solid #00d4ff; border-radius: 15px; overflow: hidden; box-shadow: 0 0 25px rgba(0, 212, 255, 0.5);">
                    <div class="carousel-inner">
                        <div class="carousel-item active"><img src="img/muestra4.jpg" class="d-block w-100" alt="Muestra" style="height: 400px; object-fit: cover;"></div>
                        <div class="carousel-item"><img src="img/muestra5.jpg" class="d-block w-100" alt="Muestra" style="height: 400px; object-fit: cover;"></div>
                        <div class="carousel-item"><img src="img/muestra6.jpg" class="d-block w-100" alt="Muestra" style="height: 400px; object-fit: cover;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <h2 class="titulo-animado">Más Vendidos</h2>

    <div class="productos-container">
        <div class="grid-productos">
            <?php foreach ($destacados as $p): ?>
                <div class="producto-card">
                    <div style="background:white; border-radius:10px; padding:10px; margin-bottom:10px;">
                        <img src="img/<?php echo $p['img']; ?>" style="width:100%; height:150px; object-fit:contain;">
                    </div>
                    <h3><?php echo $p['nombre']; ?></h3>
                    <p style="font-size: 0.8rem; color: #aaa;"><?php echo $p['desc']; ?></p>
                    <span class="precio"><?php echo $p['precio']; ?></span>
                    <a href="productos.php" style="display:block; margin-top:10px; color:#00d4ff; text-decoration:none;">Ver más</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <footer style="margin-top: 50px; padding: 30px; background: #0a141e; border-top: 1px solid #00d4ff; text-align: center; color: #aaa;">
        <p>&copy; 2026 ByteBrothers - Hardware de élite para usuarios exigentes.</p>
    </footer>
</body>
</html>