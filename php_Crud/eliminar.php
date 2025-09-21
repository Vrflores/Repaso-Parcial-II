<?php
include("conexion.php");

$id = $_GET['id'];
$sql = "DELETE FROM Productos WHERE idProducto=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
