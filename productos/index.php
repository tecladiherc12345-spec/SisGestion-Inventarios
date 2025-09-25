<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}
include '../conexion.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos - Sistema de Ventas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="../inicio.php">Sistema de Ventas</a>
            <div class="navbar-text text-white">
                <a href="../inicio.php" class="btn btn-outline-light btn-sm">Volver al Inicio</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestión de Productos</h2>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalProducto">
                <i class="fas fa-plus"></i> Nuevo Producto
            </button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="tablaProductos" class="table table-striped">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM productos ORDER BY nombre";
                        $resultado = $conn->query($sql);

                        while ($row = $resultado->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['codigo']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['descripcion']) . "</td>";
                            echo "<td>$" . number_format($row['precio_venta'], 2) . "</td>";
                            echo "<td>" . $row['stock'] . "</td>";
                            echo "<td>
                                    <button class='btn btn-sm btn-primary editar-producto' data-id='" . $row['id'] . "'><i class='fas fa-edit'></i></button>
                                    <button class='btn btn-sm btn-danger eliminar-producto' data-id='" . $row['id'] . "'><i class='fas fa-trash'></i></button>
                                  </td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para Nuevo/Editar Producto -->
    <div class="modal fade" id="modalProducto" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nuevo Producto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formProducto" action="guardar_producto.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id" id="producto_id">
                        <div class="mb-3">
                            <label for="codigo" class="form-label">Código</label>
                            <input type="text" class="form-control" id="codigo" name="codigo" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="precio_venta" class="form-label">Precio de Venta</label>
                            <input type="number" step="0.01" class="form-control" id="precio_venta" name="precio_venta" required>
                        </div>
                        <div class="mb-3">
                            <label for="stock" class="form-label">Stock</label>
                            <input type="number" class="form-control" id="stock" name="stock" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#tablaProductos').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json'
                }
            });

            // Manejar clic en botón editar
            $('.editar-producto').click(function() {
                var id = $(this).data('id');
                $.get('obtener_producto.php', {id: id}, function(data) {
                    var producto = JSON.parse(data);
                    $('#producto_id').val(producto.id);
                    $('#codigo').val(producto.codigo);
                    $('#nombre').val(producto.nombre);
                    $('#descripcion').val(producto.descripcion);
                    $('#precio_venta').val(producto.precio_venta);
                    $('#stock').val(producto.stock);
                    $('.modal-title').text('Editar Producto');
                    $('#modalProducto').modal('show');
                });
            });

            // Manejar clic en botón eliminar
            $('.eliminar-producto').click(function() {
                var id = $(this).data('id');
                if (confirm('¿Está seguro de que desea eliminar este producto?')) {
                    $.post('eliminar_producto.php', {id: id}, function(response) {
                        var data = JSON.parse(response);
                        if (data.success) {
                            location.reload();
                        } else {
                            alert(data.error || 'Error al eliminar el producto');
                        }
                    });
                }
            });

            // Limpiar modal al cerrarlo
            $('#modalProducto').on('hidden.bs.modal', function() {
                $('#formProducto')[0].reset();
                $('#producto_id').val('');
                $('.modal-title').text('Nuevo Producto');
            });

            // Manejar envío del formulario
            $('#formProducto').submit(function(e) {
                e.preventDefault();
                $.post('guardar_producto.php', $(this).serialize(), function(response) {
                    var data = JSON.parse(response);
                    if (data.success) {
                        location.reload();
                    } else {
                        alert(data.error || 'Error al guardar el producto');
                    }
                });
            });
        });
    </script>
</body>
</html> 