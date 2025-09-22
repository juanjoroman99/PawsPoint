<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancelar suscripcion</title>

    <?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    require("../util/conexion.php");


    session_start();
    if (isset($_SESSION["vet_email"])) {
        echo "<h2>Bienvenid@ Veterinario " . $_SESSION["vet_email"] . "</h2>";
    } else {
        header("location: ../users/login.php");
        exit;
    }

    ?>

</head>
<body>
    <form action="cancelar.php" method="post">
        <button type="submit">Cancelar suscripción</button>
    </form>
</body>
</html>