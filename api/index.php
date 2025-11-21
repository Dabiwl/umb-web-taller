<?php
// api/index.php

// 1. Configuración de CORS (Permisos para que el Frontend hable con el Backend)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

// Manejo de la petición "preflight" (necesaria para Chrome/Edge)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// 2. Incluir el modelo (nuestras funciones SQL)
require_once 'modelo.php';

// 3. Detectar el método HTTP y leer los datos
$metodo = $_SERVER['REQUEST_METHOD'];

// Leemos el cuerpo JSON que nos envía el frontend (React/JS)
$inputJSON = file_get_contents('php://input');
$datos = json_decode($inputJSON, true); // Convertimos JSON a Array PHP

switch ($metodo) {
    case 'GET':
        // LEER: Devuelve la lista de tareas
        $tareas = obtenerTareas();
        echo json_encode($tareas);
        break;

    case 'POST':
        // CREAR: Recibe { "titulo": "Comprar pan" }
        if (isset($datos['titulo'])) {
            crearTarea($datos['titulo']);
            echo json_encode(['mensaje' => 'Tarea creada correctamente']);
        } else {
            http_response_code(400); // Bad Request
            echo json_encode(['error' => 'Falta el título de la tarea']);
        }
        break;

    case 'PUT':
        // ACTUALIZAR: Recibe { "id": 1, "completada": true }
        if (isset($datos['id']) && isset($datos['completada'])) {
            actualizarTarea($datos['id'], $datos['completada']);
            echo json_encode(['mensaje' => 'Estado de tarea actualizado']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Faltan datos (id o completada)']);
        }
        break;

    case 'DELETE':
        // ELIMINAR: Puede venir como ?id=1 en la URL o en el JSON
        $id = $_GET['id'] ?? $datos['id'] ?? null;

        if ($id) {
            eliminarTarea($id);
            echo json_encode(['mensaje' => 'Tarea eliminada']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Falta el ID de la tarea']);
        }
        break;

    default:
        http_response_code(405); // Method Not Allowed
        echo json_encode(['mensaje' => 'Método no permitido']);
        break;
}
?>