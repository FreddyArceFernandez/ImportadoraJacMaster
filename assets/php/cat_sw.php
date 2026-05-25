<?php
include 'conn.php';

$query = "SELECT * FROM categorias";
$result = $conexion->query($query);

$categorias = array();
while ($row = $result->fetch_assoc()) {
    $categorias[] = $row;
}
header('Content-Type: application/json');
echo json_encode($categorias);
$conexion->close();
?>
