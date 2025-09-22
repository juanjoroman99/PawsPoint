<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Lista de clientes y mascotas</title>
    <?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    require '../util/conexion.php';
    session_start();
    if (isset($_SESSION["usuario"])) {
        header("location: ../users/iniciar_sesion.php");
        exit;
    }
    ?>
</head>

<body>
    <div class="container">
        <h1>Tabla de clientes</h1>
        <?php
        $sql = "SELECT * FROM clientes";
        $resultado = $_conexion->query($sql);

        ?>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Apellidos</th>
                    <th>Dirección</th>
                    <th>E-mail</th>
                    <th>DNI</th>
                    <th>Telédfono</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($fila = $resultado->fetch_assoc()) { //trata el resultado como un array asociativo
                    echo "<tr>";
                    echo "<td>" . $fila["nombre"] . "</td>";
                    echo "<td>" . $fila["apellidos"] . "</td>";
                    echo "<td>" . $fila["direccion"] . "</td>";
                    echo "<td>" . $fila["email"] . "</td>";
                    echo "<td>" . $fila["dni"] . "</td>";
                    echo "<td>" . $fila["telefono"] . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <div class="container">
        <h1>Tabla de mascotas</h1>
        <?php
        $sql = "SELECT * FROM mascotas";
        $resultado = $_conexion->query($sql);

        ?>
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Nombre del dueño</th>
                    <th>Nº Chip</th>
                    <th>Fecha de nacimiento</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Color</th>
                    <th>Apreciaciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($fila = $resultado->fetch_assoc()) { //trata el resultado como un array asociativo
                    echo "<tr>";
                    echo "<td>" . $fila["nombre"] . "</td>";
                    echo "<td>" . $fila["nombre_dueno"] . "</td>";
                    echo "<td>" . $fila["chip"] . "</td>";
                    echo "<td>" . $fila["fecha_nacimiento"] . "</td>";
                    echo "<td>" . $fila["especie"] . "</td>";
                    echo "<td>" . $fila["raza"] . "</td>";
                    echo "<td>" . $fila["color"] . "</td>";
                    if ($fila["aportaciones"] === null) {
                        echo "<td>Datos no encontrados</td>";
                    } else {
                        echo "<td>" . $fila["aportaciones"] . "</td>";
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        <a href="./index.php" class="btn btn-primary">Volver</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>