<?php
require '../util/conexion.php';

$centro = $_GET['centro'];
$fecha = $_GET['fecha'];

// Obtener las horas ocupadas para un centro y fecha específicos
$sql = "SELECT hora FROM reservas WHERE centro_id = ? AND fecha = ?";
$stmt = $_conexion->prepare($sql);
$stmt->bind_param("is", $centro, $fecha);
$stmt->execute();
$resultado = $stmt->get_result();

$horas_ocupadas = [];
while ($fila = $resultado->fetch_assoc()) {
    $horas_ocupadas[] = $fila['hora'];
}

header('Content-Type: application/json');
echo json_encode($horas_ocupadas);
?>
