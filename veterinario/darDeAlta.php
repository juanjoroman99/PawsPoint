
    <?php

    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    require '../util/conexion.php';
    session_start();
    if (!isset($_SESSION["vet_email"])) {
        header("location: ../users/iniciar_sesion.php");
        exit;
    }
    ?>
    <style>
        .error {
            color: red;
        }
    </style>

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
        $tmp_first = depurar($_POST["first"]);
        $tmp_second = depurar($_POST["second"]);
        $contrasena_cifrada = password_hash("pawspoint", PASSWORD_DEFAULT);
        $tmp_direccion = depurar($_POST["direccion"]);
        $tmp_ciudad = depurar($_POST["ciudad"]);
        $tmp_email = depurar($_POST["email"]);
        $tmp_telefono = depurar($_POST["telefono"]);


        $tmp_nombre_mascota = depurar($_POST["name"]);
        $tmp_chip = depurar($_POST["chip"]);
        $fecha_nacimiento = depurar($_POST["date"]);
        $tmp_especie = depurar($_POST["specie"]);
        $tmp_raza = depurar($_POST["race"]);

        //VALIDACION NOMBRE
        if ($tmp_nombre == '') {
            $err_nombre = "Introduzca el nombre del cliente";
        } else {
            if (strlen($tmp_nombre) < 2 || strlen($tmp_nombre) > 50) {
                $err_nombre = "El nombre debe contener entre 2 y 50 caracteres.";
            } else {
                $patron = "/^[a-zA-Z ]+$/";
                if (!preg_match($patron, $tmp_nombre)) {
                    $err_nombre = "El nombre sólo puede constar de caracteres alfanuméricos y espacios en blanco.";
                } else {
                    $nombre = $tmp_nombre;
                }
            }
        }

        //VALIDACION NOMBRE MASCOTA
        if ($tmp_nombre_mascota == '') {
            $err_nombre_mascota = "Introduzca el nombre de la mascota";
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

        //VALIDACION APELLIDOS
        if ($tmp_first == '') {
            $err_first = "Introduzca un apellido para el cliente.";
        } else {
            if (strlen($tmp_first) < 2 || strlen($tmp_first) > 50) {
                $err_first = "El apellido debe contener entre 2 y 50 caracteres.";
            } else {
                $patron = "/^[a-zA-Z ]+$/";
                if (!preg_match($patron, $tmp_first)) {
                    $err_first = "El nombre sólo puede constar de caracteres alfanuméricos y espacios en blanco.";
                } else {
                    $first = $tmp_first;
                }
            }
        }
        
        if (strlen($tmp_second) > 50) {
                $err_second = "El segundo apellido debe contener menos de 50 caracteres.";
        } else {
            $patron = "/^[a-zA-Z ]+$/";
            if (!preg_match($patron, $tmp_second)) {
                $err_second = "El nombre sólo puede constar de caracteres alfanuméricos y espacios en blanco.";
            } else {
                $second = $tmp_second;
            }
        }       

        //VALIDACION DIRECCION
        if ($tmp_direccion == '') {
            $err_dir = "Debes introducir una dirección";
        } else {
            if (strlen($tmp_direccion) > 100) {
                $err_dir = "Introduce una dirección real";
            } else {
                $patron = "/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑ ]+$/";
                if (!preg_match($patron, $tmp_direccion)) {
                    $err_dir = "La dirección introducida no es válida";
                } else {
                    $direccion = $tmp_direccion;
                }
            }
        }

        //VALIDACION EMAIL
        if ($tmp_email == "") {
            $err_email = "Introduzca el correo electronico";
        } else {
            $patron = "/^((?!\.)[\w\-_.]*[^.])(@\w+)(\.\w+(\.\w+)?[^.\W])$/";
            if (!preg_match($patron, $tmp_email)) {
                $err_email = "Introduce un correo válido";
            } else {
                $email = $tmp_email;
            }
        }

        //VALIDACION DEL TELEFONO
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

        //VALIDACION DE LA CIUDAD
        if ($tmp_ciudad == '') {
            $err_ciudad = "Introduzca el nombre de la ciudad";
        } else {
            if (strlen($tmp_ciudad) < 2 || strlen($tmp_ciudad) > 100) {
                $err_ciudad = "El nombre debe contener entre 2 y 100 caracteres.";
            } else {
                $patron = "/^[a-zA-Z ]+$/";
                if (!preg_match($patron, $tmp_ciudad)) {
                    $err_ciudad = "El nombre sólo puede constar de caracteres alfanuméricos y espacios en blanco.";
                } else {
                    $ciudad = $tmp_ciudad;
                }
            }
        }

        //VALIDACION CHIP  
        if (preg_match("/^[a-zA-Z0-9]{15}$/", $tmp_chip) || $tmp_chip == '') {
            $chip = $tmp_chip;
        } else {
            $err_chip = "Número de chip no válido";
        }

        //VALIDACION ESPECIE
        if ($tmp_especie == '') {
            $err_especie = "La especie del animal es obligatoria";
        } else {
            if (strlen($tmp_especie) < 2 || strlen($tmp_especie) > 50) {
                $err_especie = "El nombre de la especie debe tener entre 2 y 50 caracteres";
            } else {
                $patron = "/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/";
                if (!preg_match($patron, $tmp_especie)) {
                    $err_especie = "La especie introducida no es válida";
                } else {
                    $especie = $tmp_especie;
                }
            }
        }

        //VALIDACION RAZA
        if ($tmp_raza == '') {
            $err_raza = "La raza del animal es obligatoria";
        } else {
            if (strlen($tmp_raza) < 2 || strlen($tmp_raza) > 50) {
                $err_raza = "El nombre de la raza debe tener entre 2 y 50 caracteres";
            } else {
                $patron = "/^[a-zA-ZáéíóúÁÉÍÓÚñÑ ]+$/";
                if (!preg_match($patron, $tmp_raza)) {
                    $err_raza = "La raza introducida no es válida";
                } else {
                    $raza = $tmp_raza;
                }
            }
        }

    }

    $contrasena_defecto = "hola1234";

    if (!isset($err_nombre, $err_nombre_mascota, $err_first, $err_second, $err_dir, $err_email, $err_tfno, $err_ciudad, $err_chip, $err_especie, $err_raza, $err_fecha)) {

        #1. Prepare
        $insertar_cliente = $_conexion->prepare("INSERT INTO clientes (nombre, apellidos, direccion, email, dni, telefono) VALUES (?, ?, ?, ?, ?, ?)");
        #2. Bind
        $insertar_cliente->bind_param("ssssss", $nombre, $apellidos, $direccion, $email, $dni, $telefono);
        #3. Execute
        $insertar_cliente->execute();

        # Junto el nombre y los apellidos del dueño para insertarlos en la tabla
        $nombre_dueno = $nombre . " " . $apellidos;

        #1. Prepare
        $insertar_mascota = $_conexion->prepare("INSERT INTO mascotas (nombre, chip, especie, raza, fecha_nacimiento, id_cliente) VALUES (?, ?, ?, ?, ?, ?)");
        #2. Bind
        $insertar_mascota->bind_param("sssssss", $nombre_mascota, $nombre_dueno, $chip, $fecha_nacimiento, $especie, $raza, $aportaciones);
        #3. Execute
        $insertar_mascota->execute();
        $_conexion->close();

        if ($insertar_cliente->affected_rows > 0 && $insertar_mascota->affected_rows > 0) {
            header("location: ../index.php");
            exit;
        } else {
            echo "Error al insertar datos: " . $_conexion->error;
        }
    }


    ?>
