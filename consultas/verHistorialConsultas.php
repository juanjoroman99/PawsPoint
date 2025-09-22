<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <?php
        error_reporting( E_ALL );
        ini_set( "display_errors", 1 );    
        require "../util/conexion.php";

        session_start();
        if(isset($_SESSION["vet_email"]) and isset($_SESSION["id_mascota"])) {
            echo "<h2>Bienvenid@ Veterinari@ " . $_SESSION["vet_email"] .  "</h2>";
        } else {
            header("location: ../index.php");
            exit;
        }
    ?>
    <style>
        .error{
            color: red;
        }
    </style>
</head>
<body>

    <div class="container">


    <h1>Historial de consultas</h1>

    <?php

        $id_mascota = $_SESSION["id_mascota"];

        $sql = $_conexion -> prepare("SELECT * FROM consultas WHERE id_mascota = ?");

        $sql -> bind_param("i", $id_mascota);

        $sql -> execute();

        $resultado = $sql -> get_result();



    ?>


        <table class="table table-striped table-hover align-middle">    
            <thead class="table-info">
                <tr>
                    <th>Nombre Mascota</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Observaciones</th>
                    <th>Tratamiento</th>
                    <th>Posología</th>  
                    <th>Fecha de realizacion</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    while($fila = $resultado -> fetch_assoc()){ // trata el resultado como un array asociativo
                        echo "<tr>";
                        echo "<td>" . $fila["nombre_mascota"] . "</td>";
                        echo "<td>" . $fila["especie"] . "</td>";
                        echo "<td>" . $fila["raza"] . "</td>";
                        echo "<td>" . $fila["observaciones"] . "</td>";
                        echo "<td>" . $fila["tratamiento"] . "</td>";
                        echo "<td>" . $fila["posologia"] . "</td>";
                        echo "<td>" . $fila["fecha"] . "</td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>