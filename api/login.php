<?php
// api/login.php

// 1. Configuración de CORS (Vital para que funcione la cookie de sesión entre dominios)
// Nota: En producción real, "Access-Control-Allow-Origin" no debería ser *, sino el dominio específico del frontend.
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Inicio de sesión
session_start();

// Si es una petición OPTIONS (pre-chequeo del navegador), terminamos.
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Leer los datos que llegan (JSON)
$inputJSON = file_get_contents('php://input');
$datos = json_decode($inputJSON, true);

// Verificar qué acción queremos hacer (Login o Logout)
// Se espera recibir algo como: { "accion": "login", "usuario": "Juan" }
$accion = $datos['accion'] ?? $_GET['accion'] ?? null;

if ($accion === 'login') {
    // --- LOGICA DE LOGIN ---
    if (isset($datos['usuario'])) {
        // Aquí iría la validación con base de datos (password, etc.)
        // Como es una simulación, confiamos en el usuario.
        
        $_SESSION["usuario"] = $datos['usuario'];
        
        echo json_encode([
            "estado" => "exito",
            "mensaje" => "Sesión iniciada correctamente",
            "usuario" => $_SESSION["usuario"]
        ]);
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Falta el nombre de usuario"]);
    }

} elseif ($accion === 'logout') {
    // --- LOGICA DE LOGOUT ---
    session_unset();    // Libera todas las variables de sesión
    session_destroy();  // Destruye la sesión
    
    echo json_encode([
        "estado" => "exito",
        "mensaje" => "Sesión cerrada (Logout exitoso)"
    ]);

} elseif ($accion === 'check') {
    // --- EXTRA: VERIFICAR SESIÓN ---
    // Útil para saber si ya estamos logueados
    if (isset($_SESSION['usuario'])) {
        echo json_encode(["logueado" => true, "usuario" => $_SESSION['usuario']]);
    } else {
        echo json_encode(["logueado" => false]);
    }

} else {
    // Acción no reconocida
    http_response_code(400);
    echo json_encode(["error" => "Acción no válida. Usa 'login', 'logout' o 'check'."]);
}
?>