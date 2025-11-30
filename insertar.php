<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: citas.html");
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$servicio = trim($_POST['servicio'] ?? '');
$fecha = trim($_POST['fecha'] ?? '');
$hora = trim($_POST['hora'] ?? '');
$comentarios = trim($_POST['comentarios'] ?? '');

if ($nombre === '' || $telefono === '' || $servicio === '' || $fecha === '' || $hora === '') {
    echo "Por favor completa todos los campos obligatorios.";
    exit;
}

$stmt = $conexion->prepare("INSERT INTO registro (nombre, telefono, servicio, fecha, hora, comentarios) VALUES (?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    die("Error en prepare: " . $conexion->error);
}

$stmt->bind_param("ssssss", $nombre, $telefono, $servicio, $fecha, $hora, $comentarios);

if ($stmt->execute()) {
    $stmt->close();
       echo "<script>
            alert('Cita agendada correctamente');
            window.location = 'citas.html';
          </script>";
 exit;
} else {
    $error = $stmt->error;
    $stmt->close();
    die("Error al guardar la cita: " . $error);
}
?>
