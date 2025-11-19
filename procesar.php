<?php

$servidor = "localhost";
$usuario_bd = "root";
$contrasena_bd = "";
$nombre_bd = "test";

$conexion = new mysqli($servidor, $usuario_bd, $contrasena_bd, $nombre_bd, 3306);

if ($conexion->connect_error) {
    die("Error de conexion: " . $conexion->connect_error);
}

$nombre_completo = $_POST['nombre_completo'];
$correo = $_POST['correo'];
$telefono = $_POST['telefono'];
$lugar_residencia = $_POST['lugar_residencia'];
$fecha_nacimiento = $_POST['fecha_nacimiento'];
$mensaje = $_POST['mensaje'];

// Validación simple
if (
    empty($nombre_completo) ||
    empty($correo) ||
    empty($telefono) ||
    empty($lugar_residencia) ||
    empty($fecha_nacimiento) ||
    empty($mensaje)
) {
    die("Todos los campos son obligatorios.");
}

// Insertar datos
$sql = "INSERT INTO contacto (nombre_completo, correo, telefono, lugar_residencia, fecha_nacimiento, mensaje)
        VALUES ('$nombre_completo', '$correo', '$telefono', '$lugar_residencia', '$fecha_nacimiento', '$mensaje')";

if ($conexion->query($sql) === TRUE) {
    echo "<h2>¡Mensaje enviado correctamente!</h2>";
    echo "<p>Gracias por contactarme, <strong>$nombre_completo</strong>.</p>";
    echo "<a href='index.html'>Volver al inicio</a>";
} else {
    echo "Error al guardar: " . $conexion->error;
}

$conexion->close();
?>