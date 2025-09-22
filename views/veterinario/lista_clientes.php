<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista Clientes</title>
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
    if (isset($_SESSION["usuario"])) {
        header("location: ../users/iniciar_sesion.php");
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
        <div class="container-fluid" style="margin-top: 80px;">
            <div class="container mb-5">
                <h2>Tabla Clientes</h2>
                <div class="container">
                    <?php
                    $sql = "SELECT * FROM clientes";
                    $resultado = $_conexion->query($sql);
            
                    ?>
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Primer apellido</th>
                                <th>Segundo apellido</th>
                                <th>Ciudad</th>
                                <th>Dirección</th>
                                <th>E-mail</th>
                                <th>Telédfono</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($fila = $resultado->fetch_assoc()) { //trata el resultado como un array asociativo
                                echo "<tr>";
                                echo "<td>" . $fila["nombre"] . "</td>";
                                echo "<td>" . $fila["primer_apellido"] . "</td>";
                                echo "<td>" . $fila["segundo_apellido"] . "</td>";
                                echo "<td>" . $fila["ciudad"] . "</td>";
                                echo "<td>" . $fila["direccion"] . "</td>";
                                echo "<td>" . $fila["email"] . "</td>";
                                echo "<td>" . $fila["telefono"] . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="container mt-5">
                <h2>Tabla Mascotas</h2>
                <div class="container">
                    <?php
                    $sql = "SELECT * FROM mascotas";
                    $resultado = $_conexion->query($sql);
            
                    ?>
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Chip</th>
                                <th>Especie</th>
                                <th>Raza</th>
                                <th>Fecha de nacimiento</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($fila = $resultado->fetch_assoc()) { //trata el resultado como un array asociativo
                                echo "<tr>";
                                echo "<td>" . $fila["nombre"] . "</td>";
                                echo "<td>" . $fila["chip"] . "</td>";
                                echo "<td>" . $fila["especie"] . "</td>";
                                echo "<td>" . $fila["raza"] . "</td>";
                                echo "<td>" . $fila["fecha_nacimiento"] . "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>