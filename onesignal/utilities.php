<?php
require_once __DIR__ . '/config.php';

/**
 * Envía una notificación a TODOS los usuarios suscritos.
 */
function sendToAll($title, $message, $data = []) {
    $payload = [
        "app_id"             => ONESIGNAL_APP_ID,
        "included_segments"  => ["All"],
        "headings"           => ["en" => $title],
        "contents"           => ["en" => $message],
        "android_channel_id" => "df5bbd1a-aa97-4cfc-be9c-549f871980c5",
        "android_small_icon" => "ic_stat_onesignal_default",
        "priority"           => 10,
        "ttl"                => 259200
    ];
    
    if (!empty($data)) {
        $payload["data"] = $data;
    }
    return callOneSignalAPI($payload);
}

/**
 * Envía una notificación a UN dispositivo específico por su Player ID.
 */
function sendToDevice($title, $message, $playerId, $data = []) {
    $payload = [
        "app_id"             => ONESIGNAL_APP_ID,
        "include_player_ids" => [$playerId],
        "headings"           => ["en" => $title],
        "contents"           => ["en" => $message],
    ];
    if (!empty($data)) {
        $payload["data"] = $data;
    }
    return callOneSignalAPI($payload);
}

/**
 * Envía a varios dispositivos a la vez.
 */
function sendToMultipleDevices($title, $message, array $playerIds, $data = []) {
    $payload = [
        "app_id"             => ONESIGNAL_APP_ID,
        "include_player_ids" => $playerIds,
        "headings"           => ["en" => $title],
        "contents"           => ["en" => $message],
    ];
    if (!empty($data)) {
        $payload["data"] = $data;
    }
    return callOneSignalAPI($payload);
}

/**
 * Función base: realiza el POST a la API de OneSignal.
 */
function callOneSignalAPI($payload) {
    $jsonPayload = json_encode($payload);

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://onesignal.com/api/v1/notifications");
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json; charset=utf-8",
        "Authorization: Basic " . ONESIGNAL_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);

    $response  = curl_exec($ch);
    $httpCode  = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError) {
        return ["success" => false, "error" => $curlError];
    }

    $decoded = json_decode($response, true);
    return [
        "success"   => ($httpCode === 200),
        "http_code" => $httpCode,
        "response"  => $decoded,
        "raw"       => $response
    ];
}
?>