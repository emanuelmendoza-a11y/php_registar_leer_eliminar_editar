<?php
// --- Procesar el formulario ---
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $sexo = $_POST['sexo'];

    $mensaje = "✅ Registro exitoso:<br>
                Nombre: $nombre<br>
                Apellido: $apellido<br>
                Fecha de nacimiento: $fecha_nacimiento<br>
                Sexo: $sexo";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Persona</title>
</head>
<body>
    <h2>Formulario de Registro</h2>
    <form method="post" action="">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <label>Apellido:</label>
        <input type="text" name="apellido" required><br><br>

        <label>Fecha de Nacimiento:</label>
        <input type="date" name="fecha_nacimiento" required><br><br>

        <label>Sexo:</label><br>
        <input type="radio" name="sexo" value="Femenino" required> Femenino<br>
        <input type="radio" name="sexo" value="Masculino" required> Masculino<br><br>

        <button type="submit">Enviar</button>
    </form>

    <p><?php echo $mensaje; ?></p>
</body>
</html>