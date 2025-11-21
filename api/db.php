<?php
// api/db.php

// 1. Configuración de Credenciales (Pon aquí lo que copiaste de TiDB)
$host = "gateway01.us-east-1.prod.aws.tidbcloud.com"; // Tu Host
$usuario = "3vk2og8M8eXAjjm.root";              // Tu User
$password = "9xvc3lsURDgDOYKk";          // Tu Password
$base_datos = "test";                 // Tu Database (o la que hayas creado)
$puerto = 4000;                       // IMPORTANTE: TiDB usa el puerto 4000

// 2. Inicializar MySQLi
$conexion = mysqli_init();

// CONFIGURACIÓN SSL (Necesaria para TiDB Cloud)
// Esto le dice a PHP que confíe en los certificados de seguridad estándar de Linux (Codespaces/Render)
mysqli_ssl_set($conexion, NULL, NULL, "/etc/ssl/certs/ca-certificates.crt", NULL, NULL);

// 3. Establecer conexión real
// Usamos mysqli_real_connect en lugar de mysqli_connect para poder pasar el puerto y los flags SSL
$conectado = mysqli_real_connect(
    $conexion, 
    $host, 
    $usuario, 
    $password, 
    $base_datos, 
    $puerto
);

// 4. Validación de conexión
if (!$conectado) {
    // Si falla, matamos el proceso y mostramos el error
    die("Error crítico de conexión a MySQL: " . mysqli_connect_error());
}

// (Opcional) Asegurar que los caracteres especiales (tildes, ñ) se guarden bien
mysqli_set_charset($conexion, "utf8mb4");

// NOTA EDUCATIVA:
// Antiguamente se usaban funciones como 'mysql_query' o 'mysql_connect' (sin la "i").
// Esas funciones son inseguras y fueron eliminadas en versiones modernas de PHP.
// Siempre debes usar 'mysqli_' (MySQL Improved) o 'PDO'.
?>