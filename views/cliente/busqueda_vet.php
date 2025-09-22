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
        header("location: ../../users/login.php");
        exit;
    }

    ?>
</head>

<body>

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
                            <li><a class="dropdown-item" href="all_vet.php">Nuestros veterinarios</a></li>
                            <li><a class="dropdown-item" href="#">Búsqueda Veterinario</a></li>

                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="mis_citas.php">Mis citas</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class='bx bx-user-circle'></i>
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="../../users/cambioCredenciales.php">Configuración</a></li>
                            <li><a class="dropdown-item"
                                    href="../../users/logout.php">Cerrar Sesión</a></li>
                        </ul>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <main class="flex-fill">
        <div class="header-image d-flex align-items-center justify-content-center mt-3">
            <div class="header-overlay text-center">
                <h1 class="text-white">Nombre de la Clinica</h1>
                <p class="text-white">Direccion</p>
            </div>
        </div>
        <div class="container-fluid" style="margin-top: 80px;">

            <div class="container d-flex mt-4 gap-4">
                <!-- Reservas -->
                <div class="reservas bg-white p-3 rounded shadow-sm flex-grow-1">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <select class="form-select w-auto">
                            <option>Mes</option>
                        </select>
                        <select class="form-select w-auto">
                            <option>Hoy</option>
                        </select>
                        <select class="form-select w-auto">
                            <option>Filtros</option>
                        </select>
                        <!-- <button class="btn btn-outline-secondary">Filtros</button> -->
                    </div>
                    <div class="calendar-table">
                        <!-- Aquí va la tabla de reservas -->
                        <p>[Tabla de horarios]</p>
                    </div> 
                </div>
                
              
                <!-- Sidebar -->
                <div class="sidebar d-flex flex-column gap-3" style="width: 300px;">
                    <div class="horario-box p-3 text-center rounded">
                        <!--  <p class="display-6">Horarios</p> -->
                        <h1 class="text-center">Horarios</h1>

                        <table class="table table-borderless">
                            <thead>
                                <tr>
                                    <th scope="col">Día</th>
                                    <th scope="col">Hora</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Lunes</td>
                                    <td>10:00 - 20:00</td>
                                </tr>
                                <tr>
                                    <td>Martes</td>
                                    <td>10:00 - 20:00</td>
                                </tr>
                                <tr>
                                    <td>Miércoles</td>
                                    <td>10:00 - 20:00</td>
                                </tr>
                                <tr>
                                    <td>Jueves</td>
                                    <td>10:00 - 20:00</td>
                                </tr>
                                <tr>
                                    <td>Viernes</td>
                                    <td>10:00 - 20:00</td>
                                </tr>

                            </tbody>
                        </table>
                        <a href="cita_vet.html" class="btn btn-primary mt-3">Reserva ya tu cita</a>
                    </div>
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d2623.062660892481!2d2.4313181764665455!3d48.89514297133715!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNDjCsDUzJzQyLjUiTiAywrAyNicwMi4wIkU!5e0!3m2!1ses!2ses!4v1746117890721!5m2!1ses!2ses"
                        width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                
            </div>
           <!--  <div class="card--vet mb-3">
                <img src="../../img/dosperritos.jpg" class="img-card--vet" alt="">
                <div class="card-body">
                  <h5 class="card-title">Card title</h5>
                  <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                  <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                </div>
              </div> -->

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