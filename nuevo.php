<?php
$conexion = new mysqli("localhost", "franccool", "clave123", "administracion");

// Si el usuario presionó el botón de "Guardar"
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $web = $_POST['web'];

    $sql = "INSERT INTO clientes (nombre, web) VALUES ('$nombre', '$web')";
    
    if ($conexion->query($sql) === TRUE) {
        echo "<p style='color:green;'>¡Cliente guardado con éxito!</p>";
    } else {
        echo "Error: " . $conexion->error;
    }
}
?>

<h1>Agregar Nuevo Cliente</h1>
<form method="post" action="nuevo.php">
    Nombre: <input type="text" name="nombre" required><br><br>
    Web: <input type="text" name="web" required><br><br>
    <input type="submit" value="Guardar Cliente">
</form>

<br>
<a href="clientes.php">Ver lista de clientes</a>
