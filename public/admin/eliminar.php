<?php
/**
 * Script para eliminar mensajes
 * Utiliza prepared statements para seguridad
 */

// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

session_start();

// Verificar que el usuario esté autenticado
if (!isset($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
    header('Location: login.php');
    exit;
}

require_once '../conexion.php';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

// Obtener el ID del mensaje a eliminar
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id <= 0) {
    header('Location: admin.php?error=id_invalido');
    exit;
}

try {
    $conexion = getConexion();
    
    // Preparar la consulta para eliminar el mensaje
    $sql = "DELETE FROM mensajes WHERE id = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    
    // Ejecutar la eliminación
    $resultado = $stmt->execute();
    
    if ($resultado && $stmt->rowCount() > 0) {
        // Mensaje eliminado correctamente
        header('Location: admin.php?eliminado=1');
    } else {
        // No se encontró el mensaje o ya fue eliminado
        header('Location: admin.php?error=no_encontrado');
    }
    exit;
    
} catch (PDOException $e) {
    error_log("Error al eliminar mensaje: " . $e->getMessage());
    header('Location: admin.php?error=db');
    exit;
}
?>
