<?php
// Accede a la lógica del helper dentro del módulo en scripts/php/onesignal/
require_once __DIR__ . '/../utilities.php';

// Ejemplo de ejecución: Enviar a todos
$result = sendToAll(
    "¡Garrido desde el Pueblo!",
    "El MARTES ponemos en Repositorios y en todas partes las 3 partes del todo. Todo a lavez en todas partes."
);

// Mostrar resultado
echo "<pre>";
echo "HTTP Code: " . $result["http_code"] . "\n\n";
if ($result["success"]) {
    echo "✅ Notificación enviada correctamente.\n";
    echo "Destinatarios: " . ($result["response"]["recipients"] ?? "?") . "\n";
    echo "Notification ID: " . ($result["response"]["id"] ?? "?") . "\n";
} else {
    echo "❌ Error al enviar.\n";
    if (isset($result["response"]["errors"])) {
        if (is_array($result["response"]["errors"])) {
            echo "Errores: " . implode(", ", $result["response"]["errors"]) . "\n";
        } else {
            echo "Errores: " . $result["response"]["errors"] . "\n";
        }
    }
    echo "Respuesta completa:\n";
    print_r($result["response"]);
}
echo "</pre>";
?>