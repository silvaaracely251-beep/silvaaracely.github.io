<?php
session_start();

$productos = [
    0 => [
        "nombre" => "Intel Core i9-14900K", 
        "desc" => "Poder absoluto de procesamiento.", 
        "precio" => "$589.99", "img" => "producto1.jpg", 
        "detalle" => "Dominio total en gaming y productividad. Con 24 núcleos y frecuencias de hasta 6.0 GHz, este procesador redefine el rendimiento extremo. Ideal para creadores de contenido exigentes y gamers que no aceptan menos que la perfección."
    ],
    1 => [
        "nombre" => "NVIDIA RTX 4090", 
        "desc" => "La joya de la corona gráfica.", 
        "precio" => "$1,799.00", "img" => "producto2.jpg", 
        "detalle" => "Experimenta gráficos de próxima generación. Gracias a sus 24GB de VRAM y la revolucionaria arquitectura Ada Lovelace, obtendrás trazado de rayos realista y DLSS 3 para una fluidez sin precedentes en cualquier juego o renderizado 3D."
    ],
    2 => [
        "nombre" => "Corsair Vengeance 32GB", 
        "desc" => "Velocidad DDR5 de élite.", 
        "precio" => "$115.50", "img" => "producto3.jpg", 
        "detalle" => "Optimiza tu sistema con latencias ultra bajas y una velocidad asombrosa de 6000MHz. Este kit de 32GB garantiza multitarea sin esfuerzo y un rendimiento estable para exprimir al máximo tu procesador en cada sesión."
    ],
    3 => [
        "nombre" => "Samsung 990 Pro 2TB", 
        "desc" => "Carga todo en un instante.", 
        "precio" => "$174.99", "img" => "producto4.jpg", 
        "detalle" => "Velocidad extrema de lectura y escritura para quienes odian esperar. Esta unidad NVMe PCIe 4.0 no solo ofrece 2TB de espacio masivo, sino también una durabilidad superior para proteger tus archivos más importantes."
    ],
    4 => [
        "nombre" => "LG UltraGear 27\"", 
        "desc" => "Claridad 4K sin límites.", 
        "precio" => "$649.00", "img" => "producto5.jpg", 
        "detalle" => "Sumérgete en un mundo de colores vibrantes y nitidez absoluta. Con resolución 4K, 144Hz de refresco y un tiempo de respuesta de 1ms, este monitor es la ventaja competitiva que necesitas para reaccionar antes que nadie."
    ],
    5 => [
        "nombre" => "Logitech G Pro X", 
        "desc" => "Precisión profesional TKL.", 
        "precio" => "$129.99", "img" => "producto6.jpg", 
        "detalle" => "El teclado favorito de los esports. Su diseño compacto TKL libera espacio para tu mouse, mientras que sus switches mecánicos intercambiables ofrecen una respuesta táctil impecable y resistente para años de competencia intensa."
    ],
    6 => [
        "nombre" => "Logitech G Pro X Superlight", 
        "desc" => "Agilidad pura, sin cables.", 
        "precio" => "$149.99", "img" => "producto7.jpg", 
        "detalle" => "Tan ligero que olvidarás que lo tienes en la mano. Diseñado meticulosamente para eliminar fricción y peso, este mouse inalámbrico ofrece una precisión milimétrica y una batería de larga duración para que nunca falles tu objetivo."
    ],
    7 => [
        "nombre" => "HyperX Cloud III", 
        "desc" => "Inmersión total, sonido 7.1.", 
        "precio" => "$99.99", "img" => "producto8.jpg", 
        "detalle" => "Escucha cada paso y detalle en el campo de batalla. Con una comodidad legendaria y sonido envolvente 7.1 optimizado, estos auriculares te sitúan en el centro de la acción con una claridad de audio profesional."
    ]
];

// Validación: si el ID no existe o no es válido, regresamos al catálogo
$id = $_GET['id'] ?? null;
if ($id === null || !isset($productos[$id])) {
    header("Location: productos.php");
    exit();
}

$p = $productos[$id];

// Limpiamos el precio eliminando "$" y "," para poder operar matemáticamente en JS
$precioLimpio = floatval(str_replace(['$', ','], '', $p['precio']));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title><?php echo $p['nombre']; ?> - ByteBrothers</title>
    
    <!-- Estilos internos para el Botón Flotante y Animación de Salida -->
    <style>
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
            display: flex !important;
            align-items: center !important;
            gap: 8px !important;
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

        /* Clase base del botón volver */
        .btn-volver {
            display: inline-block;
            color: #00d4ff;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.2s ease;
        }
        .btn-volver:hover {
            text-shadow: 0 0 10px #00d4ff;
        }

        /* Clase de animación que se activará vía JS en el click */
        .animacion-click-regreso {
            animation: efectoSalida Catalogo 0.35s cubic-bezier(0.4, 0, 0.2, 1) forwards !important;
        }

        @keyframes efectoSalidaCatalogo {
            0% { transform: scale(1); opacity: 1; }
            40% { transform: scale(0.9) translateX(-10px); filter: blur(0px); }
            100% { transform: scale(0.8); opacity: 0; filter: blur(3px); }
        }
    </style>
</head>
<body style="padding-top: 100px;">

    <div class="producto-card" style="max-width: 500px; margin: auto; padding: 30px;">
        <h1 style="color: #00d4ff;"><?php echo $p['nombre']; ?></h1>
        
        <img src="img/<?php echo $p['img']; ?>" style="width:100%; border-radius:10px; margin: 20px 0;">
        
        <p style="color: #ddd; line-height: 1.6;"><?php echo $p['detalle']; ?></p>
        
        <!-- Contenedor del precio dinámico -->
        <h2 style="margin: 20px 0; color: #fff;">
            Total: $<span id="total-mostrar"><?php echo number_format($precioLimpio, 2); ?></span>
        </h2>
        
        <!-- Formulario asignado con ID -->
        <form id="form-detalles-producto" action="carrito.php" method="POST" style="margin: 20px 0;">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <input type="hidden" name="accion" value="agregar">
            
            <div style="display: flex; justify-content: center; align-items: center; gap: 15px; margin-bottom: 25px;">
                <!-- Botón de bajar cantidad -->
                <button type="button" onclick="actualizarCantidad(-1)" style="padding: 10px 20px; cursor:pointer; background:#333; color:white; border:none; border-radius:5px; font-weight:bold;">-</button>
                
                <!-- Input de cantidad -->
                <input type="text" id="cantidad-input" name="cantidad" value="1" readonly style="width: 40px; text-align:center; background:none; color:white; border:none; font-size: 1.2rem; font-weight:bold;">
                
                <!-- Botón de subir cantidad -->
                <button type="button" onclick="actualizarCantidad(1)" style="padding: 10px 20px; cursor:pointer; background:#333; color:white; border:none; border-radius:5px; font-weight:bold;">+</button>
            </div>
            
            <!-- EL BOTÓN AZUL INTERNO SE HA ELIMINADO TOTALMENTE DE AQUÍ -->
        </form>
        
        <!-- Enlace volver modificado con la animación cinemática -->
        <a href="productos.php" class="btn-volver" onclick="ejecutarAnimacionRegreso(event, this)">← Volver al catálogo</a>
    </div>

    <!-- BOTÓN FLOTANTE: Ahora procesa y envía el formulario al darle click -->
    <button type="button" onclick="document.getElementById('form-detalles-producto').submit();" class="boton-flotante-carrito">
        🛒 Agregar al Carrito
    </button>

    <!-- Lógicas JavaScript -->
    <script>
        const precioBase = <?php echo $precioLimpio; ?>;

        // Control de contadores (Mínimo 1, Máximo 12)
        function actualizarCantidad(cambio) {
            const inputCantidad = document.getElementById('cantidad-input');
            const totalMostrar = document.getElementById('total-mostrar');
            
            let cantidadActual = parseInt(inputCantidad.value);
            let nuevaCantidad = cantidadActual + cambio;
            
            if (nuevaCantidad < 1) nuevaCantidad = 1;
            if (nuevaCantidad > 12) nuevaCantidad = 12;
            
            inputCantidad.value = nuevaCantidad;
            
            let nuevoTotal = precioBase * nuevaCantidad;
            
            totalMostrar.innerText = nuevoTotal.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        // Animación temporizada para el botón Volver al Catálogo
        function ejecutarAnimacionRegreso(event, elemento) {
            event.preventDefault(); // Detiene la redirección instantánea brusca
            
            elemento.classList.add('animacion-click-regreso'); // Ejecuta los Keyframes
            
            // Espera exacta de 350 milisegundos a que la animación termine y salta de página
            setTimeout(() => {
                window.location.href = elemento.href;
            }, 350);
        }
    </script>

</body>
</html>