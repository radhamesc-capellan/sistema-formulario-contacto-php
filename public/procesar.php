<?php
/**
 * Procesar formulario de contacto
 * Valida los datos en el servidor e inserta en la base de datos
 */

// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

require_once 'conexion.php';

// Inicializar variables
$errores = [];
$nombre = '';
$correo = '';
$mensaje = '';

// Verificar que la petición sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// Obtener y sanitizar datos del formulario
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$mensaje = isset($_POST['mensaje']) ? trim($_POST['mensaje']) : '';

// Validación en el servidor
if (empty($nombre)) {
    $errores[] = 'El nombre es obligatorio';
} elseif (strlen($nombre) < 3) {
    $errores[] = 'El nombre debe tener al menos 3 caracteres';
} elseif (strlen($nombre) > 100) {
    $errores[] = 'El nombre no puede exceder 100 caracteres';
} elseif (!preg_match('/^[a-záéíóúñA-ZÁÉÍÓÚÑ\s]+$/u', $nombre)) {
    $errores[] = 'El nombre solo puede contener letras y espacios';
}

if (empty($correo)) {
    $errores[] = 'El correo electrónico es obligatorio';
} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El formato del correo electrónico no es válido';
} elseif (strlen($correo) > 100) {
    $errores[] = 'El correo no puede exceder 100 caracteres';
}

if (empty($mensaje)) {
    $errores[] = 'El mensaje es obligatorio';
} elseif (strlen($mensaje) < 10) {
    $errores[] = 'El mensaje debe tener al menos 10 caracteres';
} elseif (strlen($mensaje) > 1000) {
    $errores[] = 'El mensaje no puede exceder 1000 caracteres';
}

// Si hay errores, mostrarlos y detener la ejecución
if (!empty($errores)) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error - Formulario de Contacto</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>
    <body>
        <div class="container">
            <div class="form-wrapper">
                <h1>Error en el formulario</h1>
                <div class="alert alert-error">
                    <strong>Se encontraron los siguientes errores:</strong>
                    <ul style="margin-top: 0.5rem; padding-left: 1.5rem;">
                        <?php foreach ($errores as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <a href="index.html" class="btn-submit" style="display: inline-block; text-align: center; text-decoration: none; margin-top: 1rem;">Volver al formulario</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

// Si no hay errores, insertar en la base de datos
try {
    $conexion = getConexion();
    
    // Preparar la consulta con prepared statements para evitar SQL Injection
    $sql = "INSERT INTO mensajes (nombre, correo, mensaje) VALUES (:nombre, :correo, :mensaje)";
    $stmt = $conexion->prepare($sql);
    
    // Vincular parámetros
    $stmt->bindParam(':nombre', $nombre, PDO::PARAM_STR);
    $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
    $stmt->bindParam(':mensaje', $mensaje, PDO::PARAM_STR);
    
    // Ejecutar la consulta
    $stmt->execute();
    
    // Obtener el ID del mensaje insertado
    $idMensaje = $conexion->lastInsertId();
    
    // Mostrar página de confirmación
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Mensaje Enviado - Formulario de Contacto</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>
    <body>
        <div class="container">
            <div class="form-wrapper confirmation">
                <div class="icon">✓</div>
                <h2>¡Mensaje Enviado Exitosamente!</h2>
                <p>Gracias por contactarnos. Hemos recibido tu mensaje y te responderemos lo antes posible.</p>
                
                <div class="message-details">
                    <div class="detail-item">
                        <span class="detail-label">Nombre:</span>
                        <div class="detail-value"><?php echo htmlspecialchars($nombre); ?></div>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Correo Electrónico:</span>
                        <div class="detail-value"><?php echo htmlspecialchars($correo); ?></div>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">Mensaje:</span>
                        <div class="detail-value"><?php echo nl2br(htmlspecialchars($mensaje)); ?></div>
                    </div>
                    
                    <div class="detail-item">
                        <span class="detail-label">ID de Referencia:</span>
                        <div class="detail-value">#<?php echo str_pad($idMensaje, 6, '0', STR_PAD_LEFT); ?></div>
                    </div>
                </div>
                
                <a href="index.html" class="btn-back">Enviar otro mensaje</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    
} catch (PDOException $e) {
    // Error en la base de datos
    error_log("Error al insertar mensaje: " . $e->getMessage());
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error - Formulario de Contacto</title>
        <link rel="stylesheet" href="css/estilos.css">
    </head>
    <body>
        <div class="container">
            <div class="form-wrapper">
                <h1>Error del Sistema</h1>
                <div class="alert alert-error">
                    <strong>Lo sentimos.</strong> Ha ocurrido un error al procesar tu mensaje. Por favor, intenta nuevamente más tarde.
                </div>
                <a href="index.html" class="btn-submit" style="display: inline-block; text-align: center; text-decoration: none; margin-top: 1rem;">Volver al formulario</a>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}
?>
