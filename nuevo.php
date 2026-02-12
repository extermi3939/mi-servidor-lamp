<?php
$conexion = new mysqli("localhost", "franccool", "clave123", "administracion");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $web = $_POST['web'];

    // --- SEGURIDAD NIVEL PROFESIONAL ---
    // Preparamos la sentencia con "?" en lugar de las variables directo
    $stmt = $conexion->prepare("INSERT INTO clientes (nombre, web) VALUES (?, ?)");
    
    // "ss" significa que enviaremos 2 variables de tipo String (texto)
    $stmt->bind_param("ss", $nombre, $web);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>¡Cliente guardado con seguridad extrema!</p>";
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
?>

