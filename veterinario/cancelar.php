<?php
session_start();
require '../util/conexion.php';

// Credenciales de PayPal
$client_id = "Abj6C-xRXxGg6cmhdSsF2208N0Tzd_ru2AhbwwY14WgQ8W_t6YUOXLrn5lZfD00GfHQCvP5nZ_67VWLw";
$secret = "EJ5Qldl6mFgWuxd7M2E_9tuPbzfyX9xal89QT7b8QabVlTYi1mjneo5wxiCOa9nRdrkrpHYncfJdgTt7";
$basicAuth = base64_encode("$client_id:$secret");
$paypalUrl = "https://api-m.sandbox.paypal.com/v1/oauth2/token";

// ID del usuario desde la sesión
$vet_email = $_SESSION['vet_email'];

$sql = $_conexion -> prepare("SELECT * FROM empleados WHERE email = ?");

$sql -> bind_param("s", $email);

$sql -> execute();

$resultado = $sql -> get_result();

while($fila = $resultado -> fetch_assoc()){
    $id_centro= $fila["id_centro"];
}

// Obtener subscription_id si el status actual es APPROVAL_PENDING que significa activa
$sql2 = "SELECT subscription_id FROM suscripciones WHERE id_centro = ? AND status = 'APPROVAL_PENDING'";
$stmt = $_conexion->prepare($sql2);
$stmt->bind_param("i", $id_centro);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("ℹ️ No se encontró una suscripción activa para este usuario.");
}

$row = $result->fetch_assoc();
$subscription_id = $row['subscription_id'];

// Paso 1: Obtener token de acceso de PayPal
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $paypalUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Basic $basicAuth",
    "Content-Type: application/x-www-form-urlencoded"
]);

$result = curl_exec($ch);
if (!$result) {
    die("Error al obtener el token de acceso: " . curl_error($ch));
}
curl_close($ch);

$json = json_decode($result, true);
$access_token = $json['access_token'] ?? null;

if (!$access_token) {
    die("No se pudo obtener el token de acceso.");
}

// Paso 2: Cancelar la suscripción en PayPal
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v1/billing/subscriptions/$subscription_id/cancel");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $access_token",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["reason" => "Cancelación solicitada por el usuario."]));

$result = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// Paso 3: Si se canceló correctamente, obtener el nuevo estado desde PayPal
if ($http_code === 204) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api-m.sandbox.paypal.com/v1/billing/subscriptions/$subscription_id");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPGET, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer $access_token",
        "Content-Type: application/json"
    ]);

    $result = curl_exec($ch);
    curl_close($ch);

    $subscription_info = json_decode($result, true);
    $nuevo_status = $subscription_info['status'] ?? 'UNKNOWN';

    // Paso 4: Actualizar el estado en la base de datos
    $sql_update = "UPDATE suscripciones SET status = ? WHERE email = ?";
    $stmt_update = $_conexion->prepare($sql_update);
    $stmt_update->bind_param("ss", $nuevo_status, $vet_email);
    $stmt_update->execute();

    echo "Suscripción cancelada correctamente. Estado actualizado: <strong>$nuevo_status</strong>";
} else {
    echo "Error al cancelar la suscripción: $result";
}
?>
