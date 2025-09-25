<?php
session_start();
include 'conexion.php';

if (isset($_SESSION['usuario_id'])) {
    $usuario_id = $_SESSION['usuario_id'];
    $fecha = date('Y-m-d H:i:s');
    $accion = "cierre";

    $sql = "INSERT INTO sesiones (usuario_id, fecha_hora, accion) VALUES (?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("iss", $usuario_id, $fecha, $accion);
    $stmt->execute();
}

session_destroy();
header("Location: login.html");
exit();
