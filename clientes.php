<?php
// Usamos el nuevo usuario 'franccool' en lugar de 'root'
$conexion = new mysqli("localhost", "franccool", "clave123", "administracion");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$resultado = $conexion->query("SELECT * FROM clientes");

echo "<h1>Panel de Control de Franccool</h1>";
echo "<table border='1'><tr><th>ID</th><th>Nombre</th><th>Web</th></tr>";

while($fila = $resultado->fetch_assoc()) {
    echo "<tr><td>".$fila['id']."</td><td>".$fila['nombre']."</td><td>".$fila['web']."</td></tr>";
}
echo "</table>";

$conexion->close();
?>

