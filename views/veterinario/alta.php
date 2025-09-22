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

    require '../..//util/conexion.php';

    session_start();
    if (isset($_SESSION["vet_email"])) {
        echo "<h2>Bienvenid@ Veterinari@ " . $_SESSION["vet_email"] . "</h2>";
    } else {
        header("location: ../login.html");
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
                                <li><a class="dropdown-item" href="#">Cerrar Sesión</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

<!-- FORMULARIO -->

<div class="container-fluid" style="margin-top: 80px;">
   
        <div class="container mt-5 ">
            <h2>Alta de Clientes</h2>
         
            <form action="../../veterinario/darDeAlta.php" method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                </div>

                <div class="mb-3">
                    <label for="first" class="form-label">Primer Apellido</label>
                    <input type="text" class="form-control" id="first" name="first" required>
                </div>
                <div class="mb-3">
                    <label for="second" class="form-label">Segundo Apellido</label>
                    <input type="text" class="form-control" id="second" name="second" required>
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
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" class="form-control" id="ciudad" name="ciudad" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

              
            
        </div>

        <div class="container mt-5 "> 
            <h2>Alta del Animal</h2>
            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="mb-3">
                <label for="chip" class="form-label">Chip</label>
                <input type="text" class="form-control" id="chip" name="chip">
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Fecha Nacimiento</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="mb-3">
                <label for="specie" class="form-label">Especie</label>
                <input type="text" class="form-control" id="specie" name="specie" required>
            </div>
            <div class="mb-3">
                <label for="race" class="form-label">Raza</label>
                <input type="text" class="form-control" id="race" name="race" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Registrar</button>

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