<?php
session_start();

// Usamos realpath para que PHP resuelva la ruta física exacta del sistema operativo
define('ROOT_PATH', dirname(__DIR__) . '/app/');

$controller = $_GET['controller'] ?? 'cliente';
$action = $_GET['action'] ?? 'dashboard';

// Cambiamos los require por rutas absolutas también para evitar fallos
$controllerPath = ROOT_PATH . 'controllers/' . ucfirst($controller) . 'Controller.php';

if (file_exists($controllerPath)) {
    require_once $controllerPath;
    $controllerName = ucfirst($controller) . 'Controller';
    $obj = new $controllerName();
} else {
    die("El controlador {$controller} no existe en la ruta: {$controllerPath}");
}

if (method_exists($obj, $action)) {
    $obj->$action();
} else {
    die("La acción {$action} no existe en el controlador.");
}