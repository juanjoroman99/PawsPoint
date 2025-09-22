<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Link a la carpeta CSS -->
    <link rel="stylesheet" href="../../styles/forms.css" />

    <!-- Página de iconos -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <?php
        require("../..//util/conexion.php");

        session_start();
        if(isset($_SESSION["vet_email"])) {
            echo "<h2>Bienvenid@ Veterinari@ " . $_SESSION["vet_email"] .  "</h2>";
        } else {
            header("location: ../../index.html");
            exit;
        }
    ?>

</head>

<body>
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

        <?php
    
        function depurar(string $entrada) : string {
            $salida = htmlspecialchars($entrada);
            $salida = trim($salida);
            $salida = stripslashes($salida);
            $salida = preg_replace('!\s+!', ' ', $salida);
            return $salida;
        }

        if($_SERVER["REQUEST_METHOD"] == "POST") {
            $tmp_nombre = depurar($_POST["nombre"]);
            $tmp_apellido1 = depurar($_POST["apellido1"]);
            $tmp_apellido2 = depurar($_POST["apellido2"]);
            $tmp_nombre_mascota = depurar($_POST["nombre_mascota"]);

            //VALIDACION NOMBRE
            if($tmp_nombre == ""){
                $err_nombre = "El campo del nombre es obligatorio.";
            } else {
                if(strlen($tmp_nombre) < 2 || strlen($tmp_nombre) > 50){
                    $err_nombre = "Debe contener minimo 2 y maximo 50 caracteres";
                }else{
                    $patron = "/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ ]{2,50}$/";
                    if(!preg_match($patron,$tmp_nombre)){
                        $err_nombre = "Solo se permiten letras y espacios en blanco";
                    }else {
                        $nombre = $tmp_nombre;
                    }
                }
            }

            //VALIDACION PRIMER APELLIDO
            if($tmp_apellido1 == ""){
                $err_apellido1 = "El campo del primer apellido es obligatorio.";
            } else {
                if(strlen($tmp_apellido1) < 2 || strlen($tmp_apellido1) > 50){
                    $err_apellido1 = "Debe contener minimo 2 y maximo 50 caracteres";
                }else{
                    $patron = "/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ ]{2,50}$/";
                    if(!preg_match($patron,$tmp_apellido1)){
                        $err_apellido1 = "Solo se permiten letras y espacios en blanco";
                    }else {
                        $apellido1 = $tmp_apellido1;
                    }
                }
            }

            //VALIDACION SEGUNDO APELLIDO
            if($tmp_apellido2 == ""){
                $err_apellido2 = "El campo del segundo apellido es obligatorio.";
            } else {
                if(strlen($tmp_apellido2) < 2 || strlen($tmp_apellido2) > 50){
                    $err_apellido2 = "Debe contener minimo 2 y maximo 50 caracteres";
                }else{
                    $patron = "/^[a-zA-ZáéíóúÁÉÍÓÚäëïöüÄËÏÖÜñÑ ]{2,50}$/";
                    if(!preg_match($patron,$tmp_apellido2)){
                        $err_apellido2 = "Solo se permiten letras y espacios en blanco";
                    }else {
                        $apellido2 = $tmp_apellido2;
                    }
                }
            }

            //VALIDACION NOMBRE MASCOTA
            if ($tmp_nombre_mascota == '') {
                $err_nombre_mascota = "Introduzca el nombre de su mascota.";
            } else {
                if (strlen($tmp_nombre_mascota) < 2 || strlen($tmp_nombre_mascota) > 50) {
                    $err_nombre_mascota = "El nombre debe contener entre 2 y 50 caracteres.";
                } else {
                    $patron = "/^[a-zA-Z0-9 ]+$/";
                    if (!preg_match($patron, $tmp_nombre_mascota)) {
                        $err_nombre_mascota = "El nombre sólo puede constar de caracteres alfanuméricos y espacios en blanco.";
                    } else {
                        $nombre_mascota = $tmp_nombre_mascota;
                    }
                }
            }
        }

        if(isset($nombre) and isset($apellido1) and isset($apellido2) and isset($nombre_mascota)){

           #1. Prepare
            $sql = $_conexion -> prepare("SELECT mascotas.id_mascota
                                          FROM mascotas
                                          JOIN clientes ON mascotas.id_usuario = clientes.id_usuario
                                          WHERE clientes.nombre = ?
                                          AND clientes.primer_apellido = ? 
                                          AND clientes.segundo_apellido = ?
                                          AND mascotas.nombre = ?");
            #2. Bind
            $sql -> bind_param("ssss", $nombre, $apellido1, $apellido2, $nombre_mascota);
            #3. Execute
            $sql -> execute();
            #4. Retrieve
            $resultado = $sql->get_result();

            if ($fila = $resultado->fetch_assoc()) {

                //Lo guardo en la sesion
                $_SESSION["id_mascota"] =  $fila["id_mascota"];

                echo "<a class='btn btn-primary' href='crearConsulta.php?id_mascota=" . $_SESSION['id_mascota'] . "'>Crear Consulta</a>";
                echo "<a class='btn btn-primary' href='ver_consulta.php?id_mascota=" . $_SESSION['id_mascota'] . "'>Ver historial consultas</a>";
            } else {
                echo "<h2>No se encontró ninguna mascota con esos datos.</h2>";
            }
           $_conexion -> close();

          // header("location: ./login.php");
          // exit;
       }


    ?>

        <form class="col-6" action="" method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Nombre del cliente: </label>
                <input type="text" class="form-control" name="nombre">
                <?php if(isset($err_nombre)) echo "<span class='error'>$err_nombre</span>" ?>
            </div>
            <div class="mb-3">
                <label class="form-label">Primer apellido del cliente: </label>
                <input type="text" class="form-control" name="apellido1">
                <?php if(isset($err_apellido1)) echo "<span class='error'>$err_apellido1</span>" ?>
            </div>
            <div class="mb-3">
                <label class="form-label">Segundo apellido del cliente: </label>
                <input type="text" class="form-control" name="apellido2">
                <?php if(isset($err_apellido2)) echo "<span class='error'>$err_apellido2</span>" ?>
            </div>
            <div class="mb-3"> 
                <label class="form-label">Nombre de la mascota del cliente: </label>
                <input type="text" class="form-control" name="nombre_mascota">
                <?php if(isset($err_nombre_mascota)) echo "<span class='error'>$err_nombre_mascota</span>" ?>
                
            </div>
            <div  class="mb-3">
                <input class="btn btn-primary" type="submit" value="Proceder">            
            </div>
            
        </form>

    </main>


    <!-- FOOTER --> <!-- ARREGLAR FOOTER -->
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