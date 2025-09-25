<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include '../conexion.php';

// Recibir datos del formulario
$id = isset($_POST['id']) ? $_POST['id'] : null;
$codigo = $_POST['codigo'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];
$precio_venta = $_POST['precio_venta'];
$stock = $_POST['stock'];

// Verificar si el código ya existe (excepto para el mismo producto en caso de edición)
$sql_verificar = "SELECT id FROM productos WHERE codigo = ? AND id != COALESCE(?, 0)";
$stmt_verificar = $conn->prepare($sql_verificar);
$stmt_verificar->bind_param("si", $codigo, $id);
$stmt_verificar->execute();
$resultado = $stmt_verificar->get_result();

if ($resultado->num_rows > 0) {
    echo json_encode(['error' => 'El código del producto ya existe']);
    exit();
}

if ($id) {
    // Actualizar producto existente
    $sql = "UPDATE productos SET codigo = ?, nombre = ?, descripcion = ?, precio_venta = ?, stock = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssdii", $codigo, $nombre, $descripcion, $precio_venta, $stock, $id);
} else {
    // Insertar nuevo producto
    $sql = "INSERT INTO productos (codigo, nombre, descripcion, precio_venta, stock) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssdi", $codigo, $nombre, $descripcion, $precio_venta, $stock);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['error' => 'Error al guardar el producto: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?> 