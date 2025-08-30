<?php
// --- Procesar el formulario ---
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];

    // Usuario y contraseña "correctos" (ejemplo)
    $usuario_valido = "admin";
    $contrasena_valida = "1234";

    if ($usuario === $usuario_valido && $contrasena === $contrasena_valida) {
        $mensaje = "✅ Bienvenido, $usuario";
    } else {
        $mensaje = "❌ Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login PHP</title>
</head>
<body>
    <h2>Formulario de Login</h2>
    <form method="post" action="">
        <label>Usuario:</label>
        <input type="text" name="usuario" required><br><br>

        <label>Contraseña:</label>
        <input type="password" name="contrasena" required><br><br>

        <button type="submit">Enviar</button>
    </form>

    <p><?php echo $mensaje; ?></p>
</body>
</html>