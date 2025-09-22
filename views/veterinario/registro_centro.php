<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contratacion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Link a la carpeta CSS -->
    <link rel="stylesheet" href="../../styles/forms.css" />

    <!-- Página de iconos -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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
    <main class="flex-fill">
        <!-- POR RETOCAR -->
        <nav class="navbar navbar-expand-lg fixed-top">

            <div class="container-fluid">
                <a class="navbar-brand" href="../../index.html"><img src="../../img/logo.png" /> Paws Point</a>
                <button class="navbar-toggler sticky-top" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <!--El nav-link active , diferencia en que pagina está -->
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link" href="../../index.html">Inicio</a>
                        </li>
        
                        <li class="nav-item">
                            <a class="nav-link" href="../faq.html">Contacto</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Clientes
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="alta.html">Añadir cliente</a></li>
                                <li><a class="dropdown-item" href="lista_clientes.html">Lista clientes</a></li>
        
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="consulta.html">Consultas</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                Servicios
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="contratacion.html">Contratación</a></li>
                                <li><a class="dropdown-item" href="calendario_reservas.html">Calendario de citas</a></li>
                                <li><a class="dropdown-item" href="registro_centro.html">Registro del Centro</a></li>
                            </ul>
                        </li>
        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class='bx bx-user-circle'></i>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#">Configuración</a></li>
                                <li><a class="dropdown-item"
                                        href="#">Cerrar Sesión</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- FORMULARIO -->

        <div class="container-fluid" style="margin-top: 80px;">

            <div class="container mt-5 ">
                <h2>Registra Tu Centro Veterinario</h2>

                <form action="#" method="POST">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required>
                    </div>


                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" required>
                    </div>

                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="direccion" name="direccion" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="formFileMultiple" class="form-label">Fotos de la clínica</label>
                        <input class="form-control" type="file" id="formFileMultiple" name="imagenes[]" multiple
                            accept="image/* .jpg, .jpeg, .png">
                    </div>


            </div>

            <div class="container mt-5 ">


                <button type="submit" class="btn btn-primary">Enviar</button>
                <button type="submit" class="btn btn-primary">Editar</button> <!-- modificar el botón -->
                </form>

            </div>
    </main>


    <!-- FOOTER -->
    <footer class="footer text-center text-lg-start mt-5 ">

        <div class="container">
            <div class="row justify-content-center ">
                <!-- he cambiado el mb con respecto al otro para centrar el contenido -->
                <div
                    class="col-12 col-md-3 text-md-end text-center justify-content-start d-flex align-items-center  mt-3">
                    <a href="../../index.html">
                        <img src="../../img/logo.png" alt="Logo" style="max-width: 120px;">
                    </a>
                    <h5 class="mt-2">© PAWS POINT 2025</h5>
                </div>
                <div class="col-md-3 mb-5 mt-3">
                    <h2>Información</h2>
                    <ul class="list-unstyled">
                        <li><a href="veterinario.html">Inicio</a></li>
                        <li><a href="../about_us.html">¿Quiénes somos?</a></li>
                        <li><a href="../politica_privacidad.html">Política de privacidad</a></li>
                        <li><a href="../faq.html">FAQ</a></li>
                    </ul>
                </div>
                <!-- PROBAR MAPA  -->
                <div class="col-md-3 mb-5 mt-3">
                    <h2>Servicios</h2>
                    <ul class="list-unstyled">
                        <li><a href="../cliente/clientes.html">Clientes</a></li>
                        <li><a href="veterinario.html">Veterinarios</a></li>
                    </ul>

                </div>
                <div class="col-md-3 mb-5 mt-3">
                    <h2>Conecta con nosotros</h2>
                    <ul class="list-unstyled">
                        <li><a href="../faq.html">Email</a></li>
                        <li>Social media</li>

                        <a href="#"><i class='bx bxl-instagram-alt'></i></a>
                        <a href="#"><i class='bx bxl-twitter'></i></a>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>