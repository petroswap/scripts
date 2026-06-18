<?php
/**
 * Registra un evento en un archivo de log diario.
 * 
 * @param mixed  $mensaje El texto o array/objeto a guardar
 * @param string $nivel   INFO, WARNING, ERROR o SUCCESS
 */
function escribir_log($mensaje, string $nivel = 'INFO'): void
{
    $directorio_logs = __DIR__ . '/logs';
    
    // Asegurar que la carpeta de logs existe
    if (!is_dir($directorio_logs)) {
        mkdir($directorio_logs, 0777, true);
    }

    $fecha_hora = date('Y-m-d H:i:s');
    $nombre_archivo = $directorio_logs . '/app_' . date('Y-m-d') . '.log';
    
    // Si el mensaje es un array u objeto, lo convertimos a JSON con formato legible
    if (is_array($mensaje) || is_object($mensaje)) {
        $mensaje = json_encode($mensaje, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    // Diferenciar niveles visualmente en el log para facilitar la lectura
    $nivel = str_pad(strtoupper($nivel), 7, " ", STR_PAD_RIGHT);
    
    $linea = "[$fecha_hora] [$nivel] $mensaje" . PHP_EOL;
    
    file_put_contents($nombre_archivo, $linea, FILE_APPEND);
}
?>