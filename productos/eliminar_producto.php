<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

include '../conexion.php';

if (isset($_POST['id'])) {
    $id = $_POST['id'];
    
    // Verificar si el producto está en alguna venta
    $sql_verificar = "SELECT COUNT(*) as total FROM detalle_ventas WHERE producto_id = ?";
    $stmt_verificar = $conn->prepare($sql_verificar);
    $stmt_verificar->bind_param("i", $id);
    $stmt_verificar->execute();
    $resultado = $stmt_verificar->get_result();
    $row = $resultado->fetch_assoc();
    
    if ($row['total'] > 0) {
        echo json_encode(['error' => 'No se puede eliminar el producto porque está asociado a una o más ventas']);
        exit();
    }
    
    // Eliminar el producto
    $sql = "DELETE FROM productos WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['error' => 'Error al eliminar el producto: ' . $stmt->error]);
    }
    
    $stmt->close();
} else {
    echo json_encode(['error' => 'ID de producto no proporcionado']);
}

$conn->close();
?> 