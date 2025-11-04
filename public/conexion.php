<?php
/**
 * Archivo de conexión centralizada a la base de datos
 * Utiliza PDO para conexiones seguras con MySQL
 */

// Configuración de la base de datos
define('DB_HOST', 'db');
define('DB_NAME', 'formulario_contacto');
define('DB_USER', 'usuario');
define('DB_PASS', 'contrasenia_aca');
define('DB_CHARSET', 'utf8mb4');

/**
 * Función para obtener la conexión a la base de datos
 * @return PDO Objeto de conexión PDO
 * @throws PDOException Si hay error en la conexión
 */
function getConexion() {
    static $conexion = null;
    
    if ($conexion === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $opciones = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];
            
            $conexion = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        } catch (PDOException $e) {
            error_log("Error de conexión: " . $e->getMessage());
            throw new PDOException("Error al conectar con la base de datos. Por favor, intente más tarde.");
        }
    }
    
    return $conexion;
}

/**
 * Función para cerrar la conexión (opcional, PDO se cierra automáticamente)
 */
function cerrarConexion() {
    $conexion = null;
}
?>
