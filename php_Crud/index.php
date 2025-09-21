<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Productos</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        h1 {
            color: #343a40;
            font-weight: 600;
        }
        .table thead {
            background-color: #495057;
            color: #fff;
        }
        .table tbody tr:hover {
            background-color: #e9ecef;
        }
        .btn-custom {
            border-radius: 0.35rem;
            font-weight: 500;
        }
        .btn-success {
            background-color: #198754;
            border: none;
        }
        .btn-warning {
            background-color: #ffc107;
            color: #212529;
            border: none;
        }
        .btn-danger {
            background-color: #dc3545;
            border: none;
        }
        .search-input {
            max-width: 300px;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center mb-4">Gestión de Productos</h1>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <input type="text" id="searchInput" class="form-control search-input" placeholder="Buscar producto...">
            <a href="crear.php" class="btn btn-success btn-custom">Crear Producto</a>
        </div>

        <div class="table-responsive shadow-sm">
            <table class="table table-bordered table-hover table-striped align-middle bg-white">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Marca</th>
                        <th>Descripción</th>
                        <th>Precio Costo</th>
                        <th>Precio Venta</th>
                        <th>Existencia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="productTable">
                    <?php
                    $sql = "SELECT p.idProducto, p.producto, m.marca, p.Descripcion, p.precio_costo, p.precio_venta, p.existencia 
                            FROM Productos p 
                            INNER JOIN Marcas m ON p.idMarca = m.idMarca";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()){
                            echo "<tr>
                                <td>{$row['idProducto']}</td>
                                <td>{$row['producto']}</td>
                                <td>{$row['marca']}</td>
                                <td>{$row['Descripcion']}</td>
                                <td>Q {$row['precio_costo']}</td>
                                <td>Q {$row['precio_venta']}</td>
                                <td>{$row['existencia']}</td>
                                <td>
                                    <a href='editar.php?id={$row['idProducto']}' class='btn btn-warning btn-sm btn-custom'>Editar</a>
                                    <a href='eliminar.php?id={$row['idProducto']}' class='btn btn-danger btn-sm btn-custom' onclick=\"return confirm('¿Seguro que deseas eliminar este producto?');\">Eliminar</a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center text-muted'>No hay productos registrados</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Función de búsqueda en la tabla
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            const rows = document.querySelectorAll('#productTable tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>
</html>
