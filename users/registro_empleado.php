<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Registro empleado</title>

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
        $tmp_apellido1 = depurar($_POST["apellido1"]);
        $tmp_apellido2 = depurar($_POST["apellido2"]);
        $tmp_email = depurar($_POST["email"]);
        $tmp_contrasena_1 = depurar($_POST["nueva_contrasena"]);
        $tmp_contrasena_2 = depurar($_POST["nueva_contrasena_2"]);
        $tmp_telefono = depurar($_POST["telefono"]);
        $tipo = isset($_POST["tipo"]) ? "veterinario" : "auxiliar";
        $tmp_num_colegiado = depurar($_POST["num_colegiado"]);
        $tmp_especialidad = depurar($_POST["especialidad"]);
        $tmp_centro = depurar($_POST["centro"]);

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
        //VALIDACION PRIMER APELLIDO
        if ($tmp_apellido1 == "") {
            $err_apellido1 = "Introduzca el nombre de nombre";
        } else {
            if (strlen($tmp_apellido1) < 2 || strlen($tmp_apellido1) > 50) {
                $err_apellido1 = "Debe contener minimo 2 y maximo 50 caracteres";
            } else {
                $patron = "/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ ]{2,50}$/";
                if (!preg_match($patron, $tmp_apellido1)) {
                    $err_apellido1 = "Solo se permiten letras y espacios en blanco";
                } else {
                    $apellido1 = $tmp_apellido1;
                }
            }
        }
        //VALIDACION SEGUNDO APELLIDO
        if ($tmp_apellido2 == "") {
            $err_apellido2 = "Introduzca el nombre de nombre";
        } else {
            if (strlen($tmp_apellido2) < 2 || strlen($tmp_apellido2) > 50) {
                $err_apellido2 = "Debe contener minimo 2 y maximo 50 caracteres";
            } else {
                $patron = "/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ ]{2,50}$/";
                if (!preg_match($patron, $tmp_apellido2)) {
                    $err_apellido2 = "Solo se permiten letras y espacios en blanco";
                } else {
                    $apellido2 = $tmp_apellido2;
                }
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
        // VALIDACIÓN EMAIL
        if ($tmp_email == "") {
            $err_email = "Introduzca el correo electronico";
        } else {
            $email = $tmp_email;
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
        //VALIDACION NUMERO DE COLEGIADO
        if ($tmp_num_colegiado == '') {
            $num_colegiado = $tmp_num_colegiado;
        } else {
            $patron = "/^\d{2}\/\d{3,5}$/";
            if (!preg_match($patron, $tmp_num_colegiado)) {
                $err_num_colegiado = "El numero de colegiado introducido no es válido";
            } else {
                $num_colegiado = $tmp_num_colegiado;
            }
        }
        //VALIDACION ESPECIALIDAD
        if ($tmp_especialidad == '') {
            $especialidad = $tmp_especialidad;
        } else {
            if (strlen($tmp_especialidad) > 100) {
                $err_especialidad = "La especialidad introducida no es correcta";
            } else {
                $especialidad = $tmp_especialidad;
            }
        }
        //VALIDACION CENTRO
        if($tmp_centro == ''){
            $err_centro = "El centro es obligatorio introducirlo";
        } else {
            $centro = $tmp_centro;
        }
    }

    if (isset($nombre) and isset($contrasena_cifrada)) {

        $sql = "SELECT * FROM empleados WHERE nombre = '$nombre'";
        $resultado = $_conexion->query($sql);

        #1. Prepare
        $sql = $_conexion->prepare("INSERT INTO empleados (nombre, primer_apellido, segundo_apellido, email, telefono, contrasena, tipo, id_centro) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        #2. Bind
        $sql->bind_param("sssssssi", $nombre, $apellido1, $apellido2, $email, $telefono, $contrasena_cifrada, $tipo, $centro);
        #3. Execute
        $sql->execute();

        $id_empleado = $_conexion->insert_id;

        if ($tipo == "veterinario") {
            #1. Prepare
            $sql_vet = $_conexion->prepare("INSERT INTO veterinarios (id_empleado, numero_colegiado, especialidad) VALUES (?, ?, ?)");
            #2. Bind
            $sql_vet->bind_param("iss", $id_empleado, $num_colegiado, $especialidad);
            #3. Execute
            $sql_vet-> execute();

            $_conexion->close();
            header("location: ./login.php");
            exit;
        }
        $_conexion->close();
        header("location: ./login.php");
        exit;
        
        
    }

    // Almaceno los centros que estén registrados para mostrarlos en el SELECT
    $centros = [];
    $resultado = $_conexion->query("SELECT id_centro, nombre_centro FROM centros");
    while ($fila = $resultado->fetch_assoc()) {
        $centros[] = $fila;
    }

?>

    <div class="container">
        <h1>Registro</h1>

        <form class="col-6" action="" method="post">

                <div class="mb-3">
                    <label class="form-label">Centro donde se registra</label>
                    <select class="form-control" name="centro" id="centro">
                    <option value="">Seleccione un centro</option>
                    <?php foreach ($centros as $centro): ?>
                        <option value="<?= $centro['id_centro'] ?>"><?= $centro['nombre_centro'] ?></option>
                    <?php endforeach; ?>
                </select>
                </div>

                <div class="mb-3">
                <label class="form-label">Nombre</label>
                <input class="form-control" type="text" name="nombre">
                <?php if (isset($err_nombre)) echo "<span class='error'>$err_nombre</span>" ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Primer Apellido</label>
                    <input class="form-control" type="text" name="apellido1">
                    <?php if (isset($err_apellido1)) echo "<span class='error'>$err_apellido1</span>" ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Segundo apellido</label>
                    <input class="form-control" type="text" name="apellido2">
                    <?php if (isset($err_apellido2)) echo "<span class='error'>$err_apellido2</span>" ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">email</label>
                    <input type="text" class="form-control" name="email">
                    <?php if (isset($err_email)) echo "<span class='error'>$err_email</span>" ?>
                </div>

                <div class="mb-3">
                    <label for="nueva_contrasena" class="form-label">Contraseña</label>
                    <input class="form-control" type="password" name="nueva_contrasena">
                <?php if (isset($err_nueva_contrasena)) echo "<span class='error'>$err_nueva_contrasena</span>" ?>
                </div>

                <div class="mb-3">
                    <label for="nueva_contrasena_2" class="form-label">Confirmar contraseña</label><br>
                    <input class="form-control" type="password" name="nueva_contrasena_2">
                <?php if (isset($err_nueva_contrasena_2)) echo "<span class='error'>$err_nueva_contrasena_2</span>" ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teléfono</label>
                    <input type="text" class="form-control" name="telefono">
                <?php if (isset($err_tfno)) echo "<span class='error'>$err_tfno</span>" ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tipo de empleado</label>
                    <select class="form-control" name="tipo">
                        <option value="veterinario">Veterinario</option>
                        <option value="auxiliar">Auxiliar</option>
                    </select>
                </div>

                <p>Rellenar los siguientes campos solo si se marcó veterinario</p>
                
                <div class="mb-3">
                    <label class="form-label">Numero de colegiado</label>
                    <input type="text" class="form-control" name="num_colegiado">
                    <?php if (isset($err_num_colegiado)) echo "<span class='error'>$err_num_colegiado</span>" ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Especialidad</label>
                    <input type="text" class="form-control" name="especialidad">
                    <?php if (isset($err_especialidad)) echo "<span class='error'>$err_especialidad</span>" ?>
                </div>

                <div class="mb-3">
                    <input class="btn btn-success" type="submit" value="Registrarse">
                    <a href="../index.php" class="btn btn-primary">Volver al inicio</a>
                    <?php if (isset($err_nombre)) echo "<span class='error'>$err_nombre</span>" ?>
                </div>

        </form>

    </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
            crossorigin="anonymous"></script>
</body>

</html>