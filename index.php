<?php

// Habilitar errores para diagnóstico (puedes comentarlo después)
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * Front Controller - Router minimalista estilo CodeIgniter
 * Mapea: /{modulo}/{accion} -> /{modulo}/funcs/{accion}.php
 */

// Obtenemos la ruta desde el parámetro 'url' definido en .htaccess
$url = $_GET['url'] ?? '';
$segments = explode('/', trim($url, '/'));

// Definimos el Módulo (ej. onesignal) y la Acción (ej. main)
$module = (!empty($segments[0]) && $segments[0] !== '') ? preg_replace('/[^a-zA-Z0-9_-]/', '', $segments[0]) : null;
$action = (!empty($segments[1]) && $segments[1] !== '') ? preg_replace('/[^a-zA-Z0-9_-]/', '', $segments[1]) : 'main';

if ($module) {
    // Mapeo estilo CI: modulo/accion -> modulo/funcs/accion.php
    $modulePath = __DIR__ . DIRECTORY_SEPARATOR . $module;
    $targetFile = $modulePath . DIRECTORY_SEPARATOR . "funcs" . DIRECTORY_SEPARATOR . $action . ".php";

    if (file_exists($targetFile)) {
        require_once $targetFile;
        exit;
    }
}

// Respuesta en caso de que el módulo o la acción no existan
http_response_code(404);
echo "<h1>404 Not Found</h1>";
echo "La ruta <b>" . htmlspecialchars($url) . "</b> no corresponde a ningún módulo válido.<br>";
echo "Intentando cargar: " . (isset($targetFile) ? htmlspecialchars($targetFile) : 'Ninguno');