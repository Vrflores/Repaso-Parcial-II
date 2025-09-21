<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        h1 {
            color: #1f3c88;
            font-weight: 600;
        }
        .card {
            border-radius: 1rem;
            border: none;
        }
        .form-label {
            font-weight: 500;
            color: #495057;
        }
        .btn-primary {
            background-color: #1f3c88;
            border: none;
        }
        .btn-primary:hover {
            background-color: #16326b;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
        .btn-secondary:hover {
            background-color: #5a6268;
        }
        input, select {
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
        }
        .alert-success {
            background-color: #4cc067ff;
            color: #155724;
            border-radius: 0.5rem;
        }
        .alert-danger {
            background-color: #a1323cff;
            color: #721c24;
            border-radius: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center mb-4">✏️ Editar Producto</h1>

        <?php
        $id = $_GET['id'];
        $sql = "SELECT * FROM Productos WHERE idProducto=$id";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        ?>

        <div class="card shadow p-4 mb-3">
            <form action="" method="post">
                <div class="mb-3">
                    <label class="form-label">Producto</label>
                    <input type="text" name="producto" value="<?= $row['producto'] ?>" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Marca</label>
                    <select name="idMarca" class="form-select">
                        <?php
                        $marcas = $conn->query("SELECT * FROM Marcas");
                        while($m = $marcas->fetch_assoc()){
                            $selected = $m['idMarca'] == $row['idMarca'] ? "selected" : "";
                            echo "<option value='{$m['idMarca']}' $selected>{$m['marca']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="Descripcion" value="<?= $row['Descripcion'] ?>" class="form-control">
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Precio Costo</label>
                        <input type="number" step="0.01" name="precio_costo" value="<?= $row['precio_costo'] ?>" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Precio Venta</label>
                        <input type="number" step="0.01" name="precio_venta" value="<?= $row['precio_venta'] ?>" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Existencia</label>
                        <input type="number" name="existencia" value="<?= $row['existencia'] ?>" class="form-control" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">⬅ Volver</a>
                    <button type="submit" class="btn btn-primary">💾 Actualizar</button>
                </div>
            </form>
        </div>

        <div class="mt-3">
            <?php
            if ($_POST) {
                $producto = $_POST['producto'];
                $idMarca = $_POST['idMarca'];
                $Descripcion = $_POST['Descripcion'];
                $precio_costo = $_POST['precio_costo'];
                $precio_venta = $_POST['precio_venta'];
                $existencia = $_POST['existencia'];

                $sql = "UPDATE Productos SET 
                        producto='$producto',
                        idMarca='$idMarca',
                        Descripcion='$Descripcion',
                        precio_costo='$precio_costo',
                        precio_venta='$precio_venta',
                        existencia='$existencia'
                        WHERE idProducto=$id";
                
                if ($conn->query($sql) === TRUE) {
                    echo "<div class='alert alert-success'>✅ Producto actualizado correctamente.</div>";
                } else {
                    echo "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
                }
            }
            ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
