<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Registro centro</title>

    <?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    require '../util/conexion.php';
    session_start();
    if (isset($_SESSION["usuario"])) {
        header("location: iniciar_sesion.php");
        exit;
    }
    ?>
    <style>
        .error {
            color: red;
        }
    </style>
</head>

<body>

    <?php
    function depurar(string $entrada): string
    {
        $salida = htmlspecialchars($entrada);
        $salida = trim($salida);
        $salida = stripslashes($salida);
        $salida = preg_replace('!\s+!', ' ', $salida);
        return $salida;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $tmp_nombre = depurar($_POST["nombre"]);
        $tmp_direccion = depurar($_POST["direccion"]);
        $tmp_ciudad = depurar($_POST["ciudad"]);
        $tmp_contrasena_1 = depurar($_POST["nueva_contrasena"]);
        $tmp_contrasena_2 = depurar($_POST["nueva_contrasena_2"]);
        $tmp_telefono = depurar($_POST["telefono"]);
        $peluqueria = isset($_POST["peluqueria"]) ?  "si" : "no";

        // VALIDACION NOMBRE
        if ($tmp_nombre == "") {
            $err_nombre = "Introduzca el nombre de nombre";
        } else {
            if (strlen($tmp_nombre) < 2 || strlen($tmp_nombre) > 50) {
                $err_nombre = "Debe contener minimo 2 y maximo 50 caracteres";
            } else {
                $patron = "/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ ]{2,50}$/";
                if (!preg_match($patron, $tmp_nombre)) {
                    $err_nombre = "Solo se permiten letras y espacios en blanco";
                } else {
                    $nombre = $tmp_nombre;
                }
            }
        }
        // VALIDACION TELFONO
        if ($tmp_telefono == '') {
            $err_tfno = "Debes introducir un numero de telefono";
        } else {
            if (strlen($tmp_telefono) < 9 or strlen($tmp_telefono) > 15) {
                $err_tfno = "El telefono debe ser de 9 (666666666) o de 15 (+34 666 666 666) caracteres";
            } else {
                $patron = "/^(?:(?:\+34|0034)[\s-]?)?(?:\(?\d{3}\)?[\s-]?\d{3}[\s-]?\d{3})$/";
                if (!preg_match($patron, $tmp_telefono)) {
                    $err_tfno = "El telefono debe ser valido según el formato de España";
                } else {
                    $telefono = $tmp_telefono;
                }
            }
        }
        // VALIDACION DIRECCION
        if ($tmp_direccion == '') {
            $err_dir = "Debes introducir una dirección";
        } else {
            if (strlen($tmp_direccion) > 100) {
                $err_dir = "Debes introducir una dirección real";
            } else {
                $direccion = $tmp_direccion;
            }
        }
        //VALIDACION CIUDAD
        if ($tmp_ciudad == '') {
            $err_ciudad = "Debes introducir una ciudad";
        } else {
            if (strlen($tmp_ciudad) > 50) {
                $err_ciudad = "La ciudad no puede superar los 50 caracteres";
            } else {
                $ciudad = $tmp_ciudad;
            }
        }
        // VALIDACION CONTRASENA
        if ($tmp_contrasena_1 == '') {
            $err_nueva_contrasena = "El campo es obligatorio.";
        } elseif ($tmp_contrasena_2 == '') {
            $err_nueva_contrasena_2 = "El campo es obligatorio.";
        } else {
            if (strlen($tmp_contrasena_1) < 8 || strlen($tmp_contrasena_1) > 15) {
                $err_nueva_contrasena = "La contraseña debe comprender entre 8 y 15 caracteres.";
            } elseif (strlen($tmp_contrasena_2) < 8 || strlen($tmp_contrasena_2) > 15) {
                $err_nueva_contrasena_2 = "La contraseña debe comprender entre 8 y 15 caracteres.";
            } else {
                $patron = "/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[a-zA-Z]).{8,15}$/";
                if (!preg_match($patron, $tmp_contrasena_1)) {
                    $err_nueva_contrasena = "La contraseña debe contener al menos una minúscula,
                        una mayúscula y un número.";
                } elseif (!preg_match($patron, $tmp_contrasena_2)) {
                    $err_nueva_contrasena_2 = "La contraseña debe contener al menos una minúscula,
                        una mayúscula y un número.";
                } else {
                    if (strcmp($tmp_contrasena_1, $tmp_contrasena_2) != 0) {
                        $err_nueva_contrasena = "Las contraseñas no coinciden";
                        $err_nueva_contrasena_2 = "Las contraseñas no coinciden";
                    } else {
                        /* Usar strcmp para comparar que las dos cadenas son iguales, 
                        y en el caso de que no lo sean devolver un error
                        printeando por pantalla. */
                        /* else {
                            $iguales = strcmp($)
                        } */
                        $contrasena_correcta = $tmp_contrasena_2;
                        $contrasena_cifrada = password_hash($contrasena_correcta, PASSWORD_DEFAULT);
                    }
                }
            }
        }

    }


    if (isset($nombre, $direccion, $ciudad, $contrasena_cifrada)) {

        $sql = "SELECT * FROM centros WHERE nombre_centro = '$nombre'";
        $resultado = $_conexion->query($sql);

        #1. Prepare
        $sql = $_conexion->prepare("INSERT INTO centros (nombre_centro, telefono, direccion, ciudad, peluqueria, contrasena) VALUES (?, ?, ?, ?, ?, ?)");
        #2. Bind
        $sql->bind_param("ssssis", $nombre, $telefono, $direccion, $ciudad, $peluqueria, $contrasena_cifrada);
        #3. Execute
        $sql->execute();
        $_conexion->close();

        header("location: ./login.php");
        exit;
    }
    ?>

    <div class="container">
        <h1>Registro</h1>

        <form class="col-6" action="" method="post">
            <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input class="form-control" type="text" name="nombre">
                <?php if (isset($err_nombre))
                    echo "<span class='error'>$err_nombre</span>" ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Direccion</label>
                    <input type="text" class="form-control" name="direccion">
                </div>

                <div class="mb-3">
                    <label class="form-label">Ciudad</label>
                    <input type="text" class="form-control" name="ciudad">
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="telefono">
                </div>

                <div class="mb-3">
                    <label class="form-label">Peluquería</label>
                    <select class="form-control" name="peluqueria">
                        <option value="si">Sí</option>
                        <option value="no">No</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="nueva_contrasena" class="form-label">Contraseña</label>
                    <input class="form-control" type="password" name="nueva_contrasena">
                <?php if (isset($err_nueva_contrasena))
                    echo "<span class='error'>$err_nueva_contrasena</span>" ?>
                </div>

                <div class="mb-3">
                    <label for="nueva_contrasena_2" class="form-label">Confirmar contraseña</label><br>
                    <input class="form-control" type="password" name="nueva_contrasena_2">
                <?php if (isset($err_nueva_contrasena_2))
                    echo "<span class='error'>$err_nueva_contrasena_2</span>" ?>
                </div>

                <div class="mb-3">
                    <input class="btn btn-success" type="submit" value="Registrarse">
                    <a href="../index.php" class="btn btn-primary">Volver al inicio</a>
                </div>

            </form>

        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>
</body>

</html>