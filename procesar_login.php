<?php
session_start();
include 'conexion.php';

$usuario = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

// Buscar el usuario
$sql = "SELECT * FROM usuarios WHERE usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 1) {
    $fila = $resultado->fetch_assoc();

    // Verificar la contraseña
    if ($contrasena === $fila['contrasena']) {
        $_SESSION['usuario_id'] = $fila['id'];
        $_SESSION['usuario'] = $fila['usuario'];

        // Registrar inicio de sesión
        $fecha = date('Y-m-d H:i:s');
        $accion = "inicio";
        $sql_log = "INSERT INTO sesiones (usuario_id, fecha_hora, accion) VALUES (?, ?, ?)";
        $stmt_log = $conn->prepare($sql_log);
        $stmt_log->bind_param("iss", $fila['id'], $fecha, $accion);
        $stmt_log->execute();

        header("Location: inicio.php");
        exit();
    } else {
        header("Location: login.php?error=La contraseña ingresada es incorrecta");
        exit();
    }
} else {
    header("Location: login.php?error=El usuario no existe en el sistema");
    exit();
}
