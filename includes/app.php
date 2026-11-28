<?php 

$archivoEnv = dirname(__DIR__) . '/.env';

if (is_file($archivoEnv)) {
    $variablesEnv = parse_ini_file($archivoEnv, false, INI_SCANNER_RAW);

    if ($variablesEnv === false) {
        throw new RuntimeException('No se pudo leer el archivo .env.');
    }

    foreach ($variablesEnv as $nombre => $valor) {
        if (getenv($nombre) === false) {
            putenv("{$nombre}={$valor}");
            $_ENV[$nombre] = $valor;
            $_SERVER[$nombre] = $valor;
        }
    }
}

require 'funciones.php';
require 'database.php';
require __DIR__ . '/../vendor/autoload.php';

// Conectarnos a la base de datos
use Model\ActiveRecord;
ActiveRecord::setDB($db);