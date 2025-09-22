<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservar cita veterinaria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php
    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    require '../../util/conexion.php';

    session_start();
    if (isset($_SESSION["client_email"])) {
        echo "<h2>Bienvenid@ Usuario " . $_SESSION["client_email"] . "</h2>";
    } else {
        header("location: ../users/login.php");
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
    <div class="container">
        <h1>Reservar cita veterinaria</h1>
        <?php
            function depurar($entrada)
            {
                $salida = htmlspecialchars($entrada);
                $salida = trim($salida);
                $salida = stripcslashes($salida);
                $salida = preg_replace('!\s+!', ' ', $salida);
                return $salida;
            }

            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $tmp_fecha = depurar($_POST["fecha"]);
                $tmp_hora = depurar($_POST["hora"]);
                $tmp_centro = depurar($_POST["centro"]);

                //VALIDACIONES        
                if ($tmp_fecha == '') {
                    $err_fecha = "La fecha es obligatoria";
                } else {
                    $fecha = $tmp_fecha;
                }

                if ($tmp_hora == '') {
                    $err_hora = "La hora es obligatoria";
                } else {
                    $hora = $tmp_hora;
                }

                if ($tmp_centro == '') {
                    $err_centro = "El centro veterinario es obligatorio";
                } else {
                    $centro = $tmp_centro;
                }

                // Miramos en la tabla de reservas para ver todas las reservas
                if (isset($fecha) && isset($hora) && isset($centro)) {
                    // Verificación para evitar reservas duplicadas
                    $sql_check = $_conexion->prepare("SELECT * FROM reservas WHERE fecha = ? AND hora = ? AND centro_id = ?");
                    $sql_check->bind_param("ssi", $fecha, $hora, $centro);
                    $sql_check->execute();
                    $resultado = $sql_check->get_result();

                    if ($resultado->num_rows > 0) {
                        // Si existe la reserva a esa hora, día y centro, se muestra el error
                        $err_reserva = "Ya existe una reserva para esa fecha, hora y centro.";
                    } else {
                        // Si no hay ninguna reserva duplicada, se guarda la nueva reserva
                        $sql_insert = $_conexion->prepare("INSERT INTO reservas (centro_id, fecha, hora) VALUES (?, ?, ?)");
                        $sql_insert->bind_param("iss", $centro, $fecha, $hora);
                        $sql_insert->execute();
                        echo '<div class="alert alert-success">Reserva realizada con éxito</div>';
                    }
                }
            }

            // Almaceno los centros que estén registrados para mostrarlos en el SELECT
            $centros = [];
            $resultado = $_conexion->query("SELECT id, nombre FROM centros");
            while ($fila = $resultado->fetch_assoc()) {
                $centros[] = $fila;
            }
        ?>

        <form class="col-6" action="" method="post">
            <div class="mb-3">
                <label class="form-label">Centro veterinario</label>
                <select class="form-control" name="centro" id="centro">
                    <option value="">Seleccione un centro</option>
                    <?php foreach ($centros as $centro): ?>
                        <option value="<?= $centro['id_centro'] ?>"><?= $centro['nombre_centro'] ?></option>
                    <?php endforeach; ?>
                </select>

                <?php if (isset($err_centro))
                    echo "<span class='error'>$err_centro</span>"; ?>
            </div>
            <div class="mb-3">
                <label class="form-label">Fecha</label>
                <input class="form-control" type="date" name="fecha" id="fecha">
                <?php if (isset($err_fecha))
                    echo "<span class='error'>$err_fecha</span>"; ?>
            </div>
            <div class="mb-3">
                <label class="form-label">Hora</label>
                <select class="form-control" name="hora" id="hora">
                    <option value="">Seleccione una hora</option>
                    <?php
                    $inicio = strtotime("12:00");
                    $fin = strtotime("20:00");
                    while ($inicio <= $fin) {
                        $hora_str = date("H:i", $inicio);
                        echo "<option value='$hora_str'>$hora_str</option>";
                        $inicio = strtotime("+30 minutes", $inicio);
                    }
                    ?>
                </select>
                <?php if (isset($err_hora))
                    echo "<span class='error'>$err_hora</span>"; ?>
            </div>
            <?php if (isset($err_reserva))
                echo "<div class='error mb-3'>$err_reserva</div>"; ?>
            <div class="mb-3">
                <input class="btn btn-success" type="submit" value="Reservar">
                <a class="btn btn-secondary" href="index.php">Volver</a>
            </div>
        </form>
    </div>
        <script>
            /*Esta funcion en principio es para borrar las horas escogidas en una fecha, pero no funca de momento */
            document.addEventListener('DOMContentLoaded', function() {
            const centro = document.getElementById('centro');
            const fecha = document.getElementById('fecha');
            const hora = document.getElementById('hora');

            async function actualizarHoras() {
            const centroVal = centro.value;
            const fechaVal = fecha.value;

            if (!centroVal || !fechaVal) {
            // Si no se ha seleccionado centro o fecha, no hacer nada
            return;
            }

            try {
            const respuesta = await fetch(`../assets/obtener_horas_ocupadas.php?centro=${centroVal}&fecha=${fechaVal}`);
            if (!respuesta.ok) {
                throw new Error('Error en la respuesta del servidor');
            }
            const horasOcupadas = await respuesta.json();

            // Reiniciar todas las opciones: habilitar y eliminar cualquier estilo previo
            for (let option of hora.options) {
                if (option.value === '') continue; // Omitir la opción por defecto
                option.disabled = false;
                option.style.textDecoration = 'none';
                option.style.color = '';
            }

            // Deshabilitar y estilizar las horas ocupadas
            for (let option of hora.options) {
                if (option.value === '') continue;
                if (horasOcupadas.includes(option.value)) {
                    option.disabled = true;
                    option.style.textDecoration = 'line-through';
                    option.style.color = 'gray';
                }
            }
        } catch (error) {
            console.error('Error al obtener las horas ocupadas:', error);
        }
    }

    centro.addEventListener('change', actualizarHoras);
    fecha.addEventListener('change', actualizarHoras);

    // Si hay valores preseleccionados al cargar la página, actualizar las horas
    if (centro.value && fecha.value) {
        actualizarHoras();
    }
});
        </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>