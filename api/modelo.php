<?php
// api/modelo.php
require_once 'db.php';

// 1. CREATE (Crear una tarea)
function crearTarea($titulo) {
    global $conexion;
    
    // SEGURIDAD: Escapamos los caracteres especiales para evitar SQL Injection
    // (Es mejor que htmlspecialchars para guardar en BD)
    $titulo_seguro = mysqli_real_escape_string($conexion, $titulo);
    
    $sql = "INSERT INTO tareas (titulo) VALUES ('$titulo_seguro')";
    
    // Retornamos true si funcionó, false si falló
    return mysqli_query($conexion, $sql);
}

// 2. READ (Leer todas las tareas)
function obtenerTareas() {
    global $conexion;
    
    // Ordenamos por ID descendente para ver las nuevas primero
    $sql = "SELECT * FROM tareas ORDER BY id DESC";
    $resultado = mysqli_query($conexion, $sql);
    
    $tareas = [];
    // Convertimos el resultado de MySQL a un Array de PHP
    while ($fila = mysqli_fetch_assoc($resultado)) {
        // Convertimos el 1/0 de la BD a true/false real para el JSON
        $fila['completada'] = $fila['completada'] == 1; 
        $tareas[] = $fila;
    }
    return $tareas;
}

// 3. UPDATE (Actualizar estado de la tarea)
function actualizarTarea($id, $completada) {
    global $conexion;
    
    // Aseguramos que el ID sea un número entero
    $id = (int)$id;
    // Convertimos el booleano (true/false) a 1 o 0 para MySQL
    $estado = $completada ? 1 : 0;
    
    $sql = "UPDATE tareas SET completada = $estado WHERE id = $id";
    
    return mysqli_query($conexion, $sql);
}

// 4. DELETE (Eliminar una tarea)
function eliminarTarea($id) {
    global $conexion;
    
    $id = (int)$id;
    
    $sql = "DELETE FROM tareas WHERE id = $id";
    
    return mysqli_query($conexion, $sql);
}
?>