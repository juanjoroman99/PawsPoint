<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indice Clientes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Link a la carpeta CSS -->
    <link rel="stylesheet" href="../../styles/forms.css" />

    <!-- Página de iconos -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <?php
    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    require '../../util/conexion.php';

    session_start();
    if (isset($_SESSION["client_email"])) {
        echo "<h2>Bienvenid@ Usuario " . $_SESSION["client_email"] . "</h2>";
    } else {
        header("location: ../login.html");
        exit;
    }

    ?>

</head>

<body>
    <main class="flex-fill">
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
                                Servicios
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="#">Nuestros veterinarios</a></li>
                                <li><a class="dropdown-item" href="reservaCita.php">Búsqueda Veterinario</a></li>
    
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="mis_citas.html">Mis citas</a>
                        </li>
    
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class='bx bx-user-circle'></i>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="../../users/cambioCredenciales.php">Configuración</a></li>
                                <li><a class="dropdown-item" href="../../users/logout.php">Cerrar Sesión</a></li>
                            </ul>
                        </li>
        
                    </ul>
                </div>
            </div>
        </nav> 

        <?php
            // Select con todos los centros para rellenar las tarjetas
        ?>
    
    
        <div class="container-fluid" style="margin-top: 80px;">
            
            <div class="container py-5 mb-5">
                <h3 class="text-center mb-4" id="Team">Centros mejor valorados</h3>
                <div class="row justify-content-center gy-4">

                    <div class="col-sm-12 col-md-6 col-lg-3 d-flex justify-content-center">
                        <div class="card--vet" style="width: 18rem;">
                            <img src="../../img/cat-8525662_1280.png" class="card-img-top" alt="...">
                            <div class="card-body">
                                <h5 class="card-title">Centro Veterinario Manuel</h5> <!-- Nombre del centro-->
                                <p class="card-text">Texto de ejemplo para esta tarjeta de centro.</p> <!-- Direccion -->
                                <a href="../../cliente/reservaCita.php" class="btn btn-primary">Ver más</a> <!-- Va a ser como editar producto, mandara poor get el id del centro pulsado y reenviara a reservar cita, hace falta editarlo-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
                
    </main>
    <!-- POR RETOCAR -->
    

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
                        <li><a href="clientes.html">Inicio</a></li>
                        <li><a href="../about_us.html">¿Quiénes somos?</a></li>
                        <li><a href="../politica_privacidad.html">Política de privacidad</a></li>
                        <li><a href="../faq.html">FAQ</a></li>
                    </ul>
                </div>
                <!-- PROBAR MAPA  -->
                <div class="col-md-3 mb-5 mt-3">
                    <h2>Servicios</h2>
                    <ul class="list-unstyled">
                        <li><a href="clientes.html">Clientes</a></li>
                        <li><a href="../veterinario/veterinario.html">Veterinarios</a></li>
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