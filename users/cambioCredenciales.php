<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar credenciales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php
    error_reporting(E_ALL);
    ini_set("display_errors", 1);  

    require '../util/conexion.php'; 
    
    session_start();
    if (isset($_SESSION["client_email"])) {
        $email = $_SESSION["client_email"];
        echo "<h2>Bienvenid@ Cliente " . $email . "</h2>";
    } else if (isset($_SESSION["vet_email"])) {
        $email = $_SESSION["vet_email"];
        echo "<h2>Bienvenid@ Veterinario " . $email . "</h2>";
    } else {
        header("location: ../users/login.php");
        exit();
    }
    ?>
    <style>
        .error {
            color: red;
        }
        .titulo {
            color: grey;
        }
    </style>
</head>
<body>
<?php
    function depurar(string $entrada) : string {
        $salida = htmlspecialchars($entrada);
        $salida = trim($salida);
        $salida = stripslashes($salida);
        $salida = preg_replace('!\s+!', ' ', $salida);
        return $salida;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tabla = "usuarios";
        $tmp_telefono = depurar($_POST["nuevo_telefono"]);
        $tmp_direccion = depurar($_POST["nueva_direccion"]);
        $tmp_email = depurar($_POST["nuevo_email"]);
        $contrasena_actual = $_POST["contrasena_actual"];
        $nueva_contrasena = $_POST["nueva_contrasena"];
        $confirmar_contrasena = $_POST["confirmar_contrasena"];

        // VALIDACIÓN TELÉFONO
        if ($tmp_telefono == '') {
            $err_tfno = "Debes introducir un número de teléfono";
        } elseif (strlen($tmp_telefono) < 9 || strlen($tmp_telefono) > 15) {
            $err_tfno = "El teléfono debe ser de 9 (666666666) o de 15 (+34 666 666 666) caracteres";
        } elseif (!preg_match("/^(?:(?:\+34|0034)[\s-]?)?(?:\(?\d{3}\)?[\s-]?\d{3}[\s-]?\d{3})$/", $tmp_telefono)) {
            $err_tfno = "El teléfono debe ser válido según el formato de España";
        } else {
            $nuevo_telefono = $tmp_telefono;
        }

        // VALIDACIÓN DIRECCIÓN
        if ($tmp_direccion == '') {
            $err_dir = "Debes introducir una dirección";
        } elseif (strlen($tmp_direccion) > 100) {
            $err_dir = "La dirección es demasiado larga";
        } else {
            $nueva_direccion = $tmp_direccion;
        }

        // VALIDACIÓN EMAIL
        if ($tmp_email == '') {
            $err_email = "Debes introducir un correo electrónico";
        } elseif (!filter_var($tmp_email, FILTER_VALIDATE_EMAIL)) {
            $err_email = "Correo electrónico no válido";
        } else {
            $nuevo_email = $tmp_email;
        }

        // VALIDACIÓN CONTRASEÑA
        if (empty($contrasena_actual) || empty($nueva_contrasena) || empty($confirmar_contrasena)) {
            $err_contrasena = "Todos los campos de contraseña son obligatorios.";
        } elseif ($nueva_contrasena !== $confirmar_contrasena) {
            $err_contrasena = "Las contraseñas no coinciden.";
        } elseif (strlen($nueva_contrasena) < 6) {
            $err_contrasena = "La nueva contraseña debe tener al menos 6 caracteres.";
        } else {
            // Verificación contraseña actual
            $sql = $_conexion->prepare("SELECT contrasena FROM $tabla WHERE email = ?");
            $sql->bind_param("s", $email);
            $sql->execute();
            $resultado = $sql->get_result();
            //Actualizacion de los datos del usuario
            if ($resultado && $resultado->num_rows == 1) {
                $row = $resultado->fetch_assoc();
                if (password_verify($contrasena_actual, $row["contrasena"])) {
                    $nueva_contrasena_hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
                    $update_sql = $_conexion->prepare("UPDATE $tabla SET contrasena = ?, telefono = ?, direccion = ?, email = ? WHERE email = ?");
                    $update_sql->bind_param("sssss", $nueva_contrasena_hash, $nuevo_telefono, $nueva_direccion, $nuevo_email, $email);

                    if ($update_sql->execute()) {
                        echo "<div class='alert alert-success'>Credenciales actualizadas correctamente.</div>";
                        // Actualiza la sesión con el nuevo email
                        if (isset($_SESSION["client_email"])) $_SESSION["client_email"] = $nuevo_email;
                        if (isset($_SESSION["vet_email"])) $_SESSION["vet_email"] = $nuevo_email;
                        $email = $nuevo_email;
                    } else {
                        //Error que aparece si hubo algun problema
                        echo "<div class='alert alert-danger'>Error al actualizar los datos.</div>";
                    }
                } else {
                    $err_contrasena = "La contraseña actual no es correcta.";
                }
            } 
        }
    }
?>
<div class="container">
    <h1>Cambiar credenciales</h1>
    <form class="col-6" action="" method="post">

        <div class="mb-3">
            <label class="form-label">Nuevo teléfono</label>
            <input type="text" class="form-control" name="nuevo_telefono">
            <?php if (isset($err_tfno)) echo "<span class='error'>$err_tfno</span>"; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Nueva dirección</label>
            <input type="text" class="form-control" name="nueva_direccion">
            <?php if (isset($err_dir)) echo "<span class='error'>$err_dir</span>"; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Nuevo email</label>
            <input type="text" class="form-control" name="nuevo_email">
            <?php if (isset($err_email)) echo "<span class='error'>$err_email</span>"; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña actual</label>
            <input type="password" class="form-control" name="contrasena_actual" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nueva contraseña</label>
            <input type="password" class="form-control" name="nueva_contrasena" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Confirmar nueva contraseña</label>
            <input type="password" class="form-control" name="confirmar_contrasena" required>
            <?php if (isset($err_contrasena)) echo "<span class='error'>$err_contrasena</span>"; ?>
        </div>

        <div class="mb-3">
            <input class="btn btn-success" type="submit" value="Confirmar">
            <a class="btn btn-secondary" href="../index.php">Volver</a>
        </div>

    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>