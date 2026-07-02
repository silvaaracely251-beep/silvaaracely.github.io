<?php
session_start();
if (isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario_ingresado = $_POST['usuario'];
    $password_ingresado = $_POST['password'];

    $usuario_correcto = "bytebrothers";
    $password_correcto = "admin2026";

    if ($usuario_ingresado == $usuario_correcto && $password_ingresado == $password_correcto) {
        $_SESSION['usuario'] = $usuario_ingresado;
        header("Location: index.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/style.css">
    <title>Login - ByteBrothers</title>
</head>
<body style="background-color: #050505; display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100vh; margin: 0; font-family: sans-serif;">

    <!-- Título con la misma animación de flotación -->
    <div class="animacion-flotante" style="margin-bottom: 30px;">
        <h1 style="color: #00d4ff; font-size: 3.5rem; letter-spacing: 3px; margin: 0; text-shadow: 0 0 10px #00d4ff;">BYTEBROTHERS</h1>
    </div>

    <!-- Formulario con las clases: contenedor-brillante + animacion-flotante -->
    <form method="POST" class="contenedor-brillante animacion-flotante" style="width: 300px; border: 2px solid #00d4ff;">
        <h2 style="color: #fff; margin-bottom: 20px;">Iniciar Sesión</h2>
        
        <input type="text" name="usuario" placeholder="Usuario" required style="width: 100%; padding: 10px; margin-bottom: 15px; background: #111; border: 1px solid #333; color: white; border-radius: 5px; box-sizing: border-box;">
        
        <input type="password" name="password" placeholder="Contraseña" required style="width: 100%; padding: 10px; margin-bottom: 20px; background: #111; border: 1px solid #333; color: white; border-radius: 5px; box-sizing: border-box;">
        
        <button type="submit" class="btn-shop" style="width: 100%; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Entrar</button>
        
        <?php if(isset($error)) echo "<p style='color: #ff4444; margin-top: 15px;'>$error</p>"; ?>
    </form>

</body>
</html>