<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Producto</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4 text-center">Crear Producto</h1>

        <div class="card shadow-lg p-4">
            <form action="" method="post">
                <div class="mb-3">
                    <label class="form-label">Producto</label>
                    <input type="text" name="producto" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Marca</label>
                    <select name="idMarca" class="form-select">
                        <?php
                        $marcas = $conn->query("SELECT * FROM Marcas");
                        while($m = $marcas->fetch_assoc()){
                            echo "<option value='{$m['idMarca']}'>{$m['marca']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="Descripcion" class="form-control">
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Precio Costo</label>
                        <input type="number" step="0.01" name="precio_costo" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Precio Venta</label>
                        <input type="number" step="0.01" name="precio_venta" class="form-control" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">Existencia</label>
                        <input type="number" name="existencia" class="form-control" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Volver</a>
                    <button type="submit" class="btn btn-success">Guardar</button>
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

                $sql = "INSERT INTO Productos (producto, idMarca, Descripcion, precio_costo, precio_venta, existencia)
                        VALUES ('$producto', '$idMarca', '$Descripcion', '$precio_costo', '$precio_venta', '$existencia')";
                
                if ($conn->query($sql) === TRUE) {
                    echo "<div class='alert alert-success'> Producto agregado correctamente.</div>";
                } else {
                    echo "<div class='alert alert-danger'> Error: " . $conn->error . "</div>";
                }
            }
            ?>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>