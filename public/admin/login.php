<?php
/**
 * Página de login para administradores
 * Valida credenciales usando password_verify()
 */

// Configurar charset UTF-8
header('Content-Type: text/html; charset=UTF-8');
mb_internal_encoding('UTF-8');

session_start();

// Si ya está autenticado, redirigir al panel
if (isset($_SESSION['admin_autenticado']) && $_SESSION['admin_autenticado'] === true) {
    header('Location: admin.php');
    exit;
}

require_once '../conexion.php';

$error = '';

// Procesar el formulario de login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
    $contrasena = isset($_POST['contrasena']) ? trim($_POST['contrasena']) : '';
    
    if (empty($usuario) || empty($contrasena)) {
        $error = 'Por favor, ingresa usuario y contraseña';
    } else {
        try {
            $conexion = getConexion();
            
            // Buscar el usuario en la base de datos
            $sql = "SELECT id, usuario, contrasena FROM usuarios_admin WHERE usuario = :usuario LIMIT 1";
            $stmt = $conexion->prepare($sql);
            $stmt->bindParam(':usuario', $usuario, PDO::PARAM_STR);
            $stmt->execute();
            
            $admin = $stmt->fetch();
            
            // Verificar si el usuario existe y la contraseña es correcta
            if ($admin && password_verify($contrasena, $admin['contrasena'])) {
                // Autenticación exitosa
                $_SESSION['admin_autenticado'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_usuario'] = $admin['usuario'];
                
                // Redirigir al panel de administración
                header('Location: admin.php');
                exit;
            } else {
                $error = 'Usuario o contraseña incorrectos';
            }
            
        } catch (PDOException $e) {
            error_log("Error en login: " . $e->getMessage());
            $error = 'Error del sistema. Por favor, intenta más tarde.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <h1>Acceso Administradores</h1>
            <p class="subtitle">Ingresa tus credenciales para continuar</p>
            
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="usuario">Usuario <span class="required">*</span></label>
                    <input 
                        type="text" 
                        id="usuario" 
                        name="usuario" 
                        placeholder="Ingresa tu usuario"
                        required
                        autofocus
                        value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>"
                    >
                </div>

                <div class="form-group">
                    <label for="contrasena">Contraseña <span class="required">*</span></label>
                    <input 
                        type="password" 
                        id="contrasena" 
                        name="contrasena" 
                        placeholder="Ingresa tu contraseña"
                        required
                    >
                </div>

                <button type="submit" class="btn-submit">
                    <span>Iniciar Sesión</span>
                </button>
            </form>

            <div class="admin-link">
                <a href="../index.html">← Volver al formulario de contacto</a>
            </div>
        </div>
    </div>
</body>
</html>
