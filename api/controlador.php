<?php
// api/controlador.php
require_once 'modelo.php';

class TareaControlador {
    private $modelo;

    public function __construct() {
        $this->modelo = new TareaModelo();
    }

    public function manejarPeticion() {
        // Detectar el método HTTP (GET, POST, PUT, DELETE)
        $metodo = $_SERVER['REQUEST_METHOD'];
        
        // Leer el cuerpo de la petición (JSON)
        $cuerpo = file_get_contents("php://input");
        $datos = json_decode($cuerpo, true);

        switch ($metodo) {
            case 'GET':
                // Devolver todas las tareas
                echo json_encode($this->modelo->obtenerTodas());
                break;

            case 'POST':
                // Crear nueva tarea
                if (isset($datos['titulo'])) {
                    $id = $this->modelo->crear($datos['titulo']);
                    echo json_encode(["mensaje" => "Tarea creada", "id" => $id]);
                } else {
                    http_response_code(400);
                    echo json_encode(["error" => "Falta el título"]);
                }
                break;

            case 'PUT':
                // Actualizar estado
                if (isset($datos['id']) && isset($datos['completada'])) {
                    $this->modelo->actualizar($datos['id'], $datos['completada']);
                    echo json_encode(["mensaje" => "Tarea actualizada"]);
                } else {
                    http_response_code(400);
                    echo json_encode(["error" => "Faltan datos (id o completada)"]);
                }
                break;

            case 'DELETE':
                // Eliminar tarea (Se espera ?id=X en la URL o en el JSON)
                // Para simplificar, miramos si viene en el query string: api/?id=1
                $id = $_GET['id'] ?? $datos['id'] ?? null;
                
                if ($id) {
                    $this->modelo->eliminar($id);
                    echo json_encode(["mensaje" => "Tarea eliminada"]);
                } else {
                    http_response_code(400);
                    echo json_encode(["error" => "Falta el ID"]);
                }
                break;
                
            default:
                http_response_code(405); // Method Not Allowed
                echo json_encode(["error" => "Método no permitido"]);
                break;
        }
    }
}
?>
