<<?php
// config.php - Cargador de variables de entorno
function loadEnv($filePath) {
    if (!file_exists($filePath)) {
        die("❌ ERROR: No se encuentra el archivo .env");
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
        }
    }
}

function env($key, $default = null) {
    return $_ENV[$key] ?? $default;
}

// Cargar configuración
loadEnv(__DIR__ . '/.env');
date_default_timezone_set(env('TIMEZONE', 'UTC'));

if (env('DEBUG_MODE') === 'true') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
?>
?>