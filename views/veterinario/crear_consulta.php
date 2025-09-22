<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear consulta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Link a la carpeta CSS -->
    <link rel="stylesheet" href="../../styles/forms.css" />

    <!-- Página de iconos -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <?php
        error_reporting( E_ALL );
        ini_set( "display_errors", 1 );    
        require "../../util/conexion.php";

        session_start();
        if(isset($_SESSION["vet_email"]) and isset($_SESSION["id_mascota"])) {
            echo "<h2>Bienvenid@ Veterinari@ " . $_SESSION["vet_email"] .  "</h2>";
        } else {
            header("location: ../../index.php");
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

    function depurar($entrada) : string {
        $salida = htmlspecialchars($entrada);
        $salida = trim($salida);
        $salida = stripslashes($salida);
        $salida = preg_replace("!\s+!", " ", $salida);        
        return $salida;
    }

    $id_mascota = $_SESSION["id_mascota"];

    $sql = $_conexion -> prepare("SELECT * FROM mascotas WHERE id_mascota = ?");

    $sql -> bind_param("i", $id_mascota);

    $sql -> execute();

    $resultado = $sql -> get_result();

    while($fila = $resultado -> fetch_assoc()){
        $id_mascota = $fila["id_mascota"];
        $id_usuario = $fila["id_usuario"];
        $nombre = $fila["nombre"];
    //$color = $fila["color"];
        $especie = $fila["especie"];
        $raza = $fila["raza"];
    }

    $sql2 = $_conexion -> prepare("SELECT * FROM empleados WHERE email = ?");

    $sql2 -> bind_param("i", $_SESSION["vet_email"]);

    $sql2 -> execute();

    $resultado2 = $sql -> get_result();

    while($fila2 = $resultado2 -> fetch_assoc()){
        $id_empleado = $fila2["id_empleado"];
    }

    $sql3 = $_conexion -> prepare("SELECT id_cliente FROM mascotas WHERE id_mascota = ?;");

    $sql3 -> bind_param("i", $id_mascota);

    $sql3 -> execute();

    $resultado3 = $sql -> get_result();

    while($fila3 = $resultado2 -> fetch_assoc()){
        $id_cliente = $fila3["id_cliente"];
    }

    /*var_dump($id_mascota);
    var_dump($id_usuario);
    var_dump($nombre);
    var_dump($especie);
    var_dump($raza);*/

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $tmp_nombre_mascota = depurar($_POST["nombre_mascota"]);
    $tmp_especie = depurar($_POST["especie"]);
    $tmp_raza = depurar($_POST["raza"]);
    $tmp_observaciones = depurar($_POST["observaciones"]);
    $tmp_tratamiento = depurar($_POST["tratamiento"]);

    //Validación Nombre Mascota
    if($tmp_nombre_mascota == ""){
        $err_nombre_mascota = "El nombre es obligatorio";
    } else {
        $patron = "/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/";
        if(!preg_match($patron, $tmp_nombre_mascota)){
            $err_nombre_mascota = "El nombre solo puede tener letras y espacios en blanco";
        } else {
            if(strlen($tmp_nombre_mascota) > 50 || strlen($tmp_nombre_mascota) < 2 ){
                $err_nombre_mascota = "El nombre no puede tener más de 50 caracteres o menos de 2";
            } else {
                $tmp_nombre_mascota = ucwords(strtolower($tmp_nombre_mascota));
                $nombre_mascota = $tmp_nombre_mascota;                     
            }
        }
    }

    //Validacion especie
    if($tmp_especie == ""){
        $err_especie = "La especie es obligatoria";
    } else {
        $patron = "/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/";
        if(!preg_match($patron, $tmp_especie)){
            $err_especie = "La especie solo puede tener letras y espacios en blanco";
        } else {
            if(strlen($tmp_especie) > 50 || strlen($tmp_especie) < 2 ){
                $err_especie = "La especie no puede tener más de 50 caracteres o menos de 2";
            } else {
                $tmp_especie = ucwords(strtolower($tmp_especie));
                $especie_fin = $tmp_especie;                     
            }
        }
    }

    //Validacion raza
    if($tmp_raza == ""){
        $err_raza = "La raza es obligatoria";
    } else {
        $patron = "/^[A-Za-zÁÉÍÓÚáéíóúñÑ ]+$/";
        if(!preg_match($patron, $tmp_raza)){
            $err_raza = "La raza solo puede tener letras y espacios en blanco";
        } else {
            if(strlen($tmp_raza) > 50 || strlen($tmp_raza) < 2 ){
                $err_raza = "La raza no puede tener más de 50 caracteres o menos de 2";
            } else {
                $tmp_raza = ucwords(strtolower($tmp_raza));
                $raza_fin = $tmp_raza;                     
            }
        }
    }

    //Validacion observaciones
    if($tmp_observaciones == ""){
        $err_observaciones = "Las observaciones son obligatorias";
    } else {
        if(strlen($tmp_observaciones) > 255){
            $err_observaciones = "Las observaciones no pueden tener más de 255 caracteres";
        } else {
            //$tmp_observaciones= ucwords(strtolower($tmp_observaciones));
            $observaciones = $tmp_observaciones;                     
        }
    }

    //Validacion tratamiento
    if($tmp_tratamiento == ""){
        $err_tratamiento = "El tratamiento es obligatorio";
    } else {
        if(strlen($tmp_tratamiento) > 255){
            $err_tratamiento = "El tratamiento no pueden tener más de 255 caracteres";
        } else {
            //$tmp_observaciones= ucwords(strtolower($tmp_observaciones));
            $tratamiento = $tmp_tratamiento;                     
        }
    }



    if(isset($nombre_mascota) and isset($especie_fin) and isset($raza_fin) and isset($observaciones) and isset($tratamiento)){

        $sql = $_conexion->prepare("INSERT INTO consultas (id_mascota, id_veterinario, id_cliente, nombre_mascota, especie, raza, diagnostico, tratamiento) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
        $sql -> bind_param("iiisssss", $id_mascota, $id_empleado, $id_cliente, $nombre_mascota, $especie_fin, $raza_fin, $observaciones, $tratamiento);
    
        $sql -> execute();
    
        $sql -> close();

        header("location: consulta.php");
        exit;
    }

}

    ?>

    <div class="container-fluid" style="margin-top: 80px;">
        
    <form class="col-6" action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nombre de la mascota</label>
            <input type="text" class="form-control" name="nombre_mascota" value="<?php echo $nombre?>">
            <?php if(isset($err_nombre_mascota)) echo "<span class='error'>$err_nombre_mascota</span>" ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Especie</label>
            <input type="text" class="form-control" name="especie" value="<?php echo $especie?>">
            <?php if(isset($err_especie)) echo "<span class='error'>$err_especie</span>" ?>
        </div>
        <div class="mb-3">
            <label class="form-label">Raza</label>
            <input type="text" class="form-control" name="raza" value="<?php echo $raza?>">
            <?php if(isset($err_raza)) echo "<span class='error'>$err_raza</span>" ?>
        </div>
        <div class="mb-3"> 
            <label class="form-label">Diagnostico</label>
            <textarea class="form-control" name="observaciones"></textarea>
            <?php if(isset($err_observaciones)) echo "<span class='error'>$err_observaciones</span>" ?>
        </div>
        <div class="mb-3"> 
            <label class="form-label">Tratamiento</label>
            <textarea class="form-control" name="tratamiento"></textarea>
            <?php if(isset($err_tratamiento)) echo "<span class='error'>$err_tratamiento</span>" ?>
        </div>
        <input type="hidden" name="id_mascota" value="<?php echo $id_mascota ?>">
        <input class="btn btn-primary" type="submit" value="Confirmar">
        <a class="btn btn-secondary" href="consulta.php">Volver a buscar mascota</a>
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