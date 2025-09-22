<?php

require("../util/conexion.php");

    $email = $_SESSION["vet_email"];

    $sql = $_conexion -> prepare("SELECT * FROM empleados WHERE email = ?");

    $sql -> bind_param("s", $email);

    $sql -> execute();

    $resultado = $sql -> get_result();

    while($fila = $resultado -> fetch_assoc()){
        $nombre = $fila["nombre"];
        $id_centro= $fila["id_centro"];
    }

    function depurar(string $entrada): string {
            $salida = htmlspecialchars($entrada);
            $salida = trim($salida);
            $salida = stripslashes($salida);
            $salida = preg_replace('!\s+!', ' ', $salida);
            return $salida;
    }

// Configuración de PayPal
$clientId = 'Abj6C-xRXxGg6cmhdSsF2208N0Tzd_ru2AhbwwY14WgQ8W_t6YUOXLrn5lZfD00GfHQCvP5nZ_67VWLw';
$secret = 'EJ5Qldl6mFgWuxd7M2E_9tuPbzfyX9xal89QT7b8QabVlTYi1mjneo5wxiCOa9nRdrkrpHYncfJdgTt7';

// Datos recibidos del formulario

$planId = $_POST['plan']; // El ID del plan seleccionado


// URL de la API de PayPal (modo Sandbox)
$paypalUrl = "https://api-m.sandbox.paypal.com/v1/oauth2/token";

// Generamos la cabecera Authorization manualmente
$basicAuth = base64_encode("$clientId:$secret");

// Paso 1: Obtener el token de acceso
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $paypalUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Basic $basicAuth",
    "Content-Type: application/x-www-form-urlencoded"
]);

$response = curl_exec($ch);
curl_close($ch);

if (!$response) {
    die("Error al obtener token de acceso.");
}

$data = json_decode($response);

if (!isset($data->access_token)) {
    die("Error: No se pudo obtener el access token de PayPal. Respuesta: " . json_encode($data));
}

$accessToken = $data->access_token;  // El token de acceso

// Paso 2: Crear la suscripción
$subscriptionUrl = "https://api-m.sandbox.paypal.com/v1/billing/subscriptions";
$subscriptionData = [
    "plan_id" => $planId,
    "subscriber" => [
        "name" => [
            "given_name" => $nombre
        ],
        "email_address" => $_SESSION["vet_email"];
    ],
    "application_context" => [
        "brand_name" => "PawsPoint",
        "shipping_preference" => "NO_SHIPPING",
        "return_url" => "http://localhost/pawspoint/veterinario/pago_exitoso.php",
        "cancel_url" => "http://localhost/pawspoint/veterinario/pago_cancelado.php"
    ]
];

// Paso 3: Enviar la solicitud de suscripción
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $subscriptionUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($subscriptionData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken",
    "Content-Type: application/json"
]);

$response = curl_exec($ch);
curl_close($ch);

if (!$response) {
    die("Error al crear la suscripción.");
}

$subscriptionResponse = json_decode($response);

// Verificar la respuesta de PayPal
if (isset($subscriptionResponse->id)) {
    // Depuración: Mostrar la respuesta completa de PayPal (opcional para desarrollo)
    echo "<pre>";
    print_r($subscriptionResponse);
    echo "</pre>";

    $subscriptionId = $subscriptionResponse->id;  
    $status = $subscriptionResponse->status;  

    if ($status == 'APPROVAL_PENDING') {
        // Guardar la suscripción en la base de datos usando MySQLi
        $stmt = $_conexion->prepare("INSERT INTO suscripciones (subscription_id, id_centro, status) VALUES (?, ?, ?)");
        if ($stmt === false) {
            die('Error al preparar la consulta: ' . $_conexion->error);
        }

        $stmt->bind_param("sssssssss", $subscriptionId, $id_centro, $status);
        
        if ($stmt->execute()) {
            // Buscar la URL de aprobación en la respuesta de PayPal
            $approvalUrl = '';
            foreach ($subscriptionResponse->links as $link) {
                if ($link->rel === 'approve') {
                    $approvalUrl = $link->href;
                    break;
                }
            }

            if (!empty($approvalUrl)) {
                header("Location: $approvalUrl");
                exit;
            } else {
                die("No se encontró la URL de aprobación en la respuesta de PayPal.");
            }
        } else {
            echo "Error al guardar la suscripción: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "La suscripción no está pendiente de aprobación. Estado: $status";
        exit;
    }
} else {
    echo "Hubo un error al crear la suscripción. Respuesta de PayPal: " . json_encode($subscriptionResponse);
    exit;
}


?>