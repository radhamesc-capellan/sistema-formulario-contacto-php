<?php
/**
 * Panel de administración
 * Muestra todos los mensajes con paginación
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

// Configuración de paginación
$mensajes_por_pagina = 10;
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$pagina_actual = max(1, $pagina_actual); // Asegurar que sea al menos 1
$offset = ($pagina_actual - 1) * $mensajes_por_pagina;

try {
    $conexion = getConexion();
    
    // Obtener el total de mensajes
    $sqlTotal = "SELECT COUNT(*) as total FROM mensajes";
    $stmtTotal = $conexion->query($sqlTotal);
    $total_mensajes = $stmtTotal->fetch()['total'];
    
    // Calcular el número total de páginas
    $total_paginas = ceil($total_mensajes / $mensajes_por_pagina);
    
    // Obtener los mensajes de la página actual
    $sql = "SELECT id, nombre, correo, mensaje, fecha_envio 
            FROM mensajes 
            ORDER BY fecha_envio ASC 
            LIMIT :limit OFFSET :offset";
    $stmt = $conexion->prepare($sql);
    $stmt->bindValue(':limit', $mensajes_por_pagina, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $mensajes = $stmt->fetchAll();
    
    // Mensaje de confirmación si se eliminó un mensaje
    $mensaje_exito = isset($_GET['eliminado']) && $_GET['eliminado'] == '1' ? 
        'Mensaje eliminado correctamente' : '';
    
} catch (PDOException $e) {
    error_log("Error en admin.php: " . $e->getMessage());
    $error = 'Error al cargar los mensajes';
    $mensajes = [];
    $total_mensajes = 0;
    $total_paginas = 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="../css/estilos.css">
    <style>
        .container {
            max-width: 1200px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <div class="admin-header">
                <div>
                    <h1>Panel de Administración</h1>
                    <p class="subtitle" style="text-align: left; margin: 0;">Bienvenido, <?php echo htmlspecialchars($_SESSION['admin_usuario']); ?></p>
                </div>
                <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
            </div>

            <?php if (!empty($mensaje_exito)): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($mensaje_exito); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="stats">
                <div class="count"><?php echo $total_mensajes; ?></div>
                <div class="label">Total de mensajes recibidos</div>
            </div>

            <?php if (empty($mensajes)): ?>
                <div class="no-messages">
                    <p style="font-size: 1.2rem;">📭</p>
                    <p>No hay mensajes registrados</p>
                </div>
            <?php else: ?>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Mensaje</th>
                                <th>Fecha</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mensajes as $msg): ?>
                                <tr>
                                    <td><?php echo str_pad($msg['id'], 4, '0', STR_PAD_LEFT); ?></td>
                                    <td><?php echo htmlspecialchars($msg['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($msg['correo']); ?></td>
                                    <td class="mensaje-cell" title="<?php echo htmlspecialchars($msg['mensaje']); ?>">
                                        <?php echo htmlspecialchars(substr($msg['mensaje'], 0, 100)); ?>
                                        <?php if (strlen($msg['mensaje']) > 100) echo '...'; ?>
                                    </td>
                                    <td class="fecha-cell">
                                        <?php 
                                        $fecha = new DateTime($msg['fecha_envio']);
                                        echo $fecha->format('d/m/Y H:i');
                                        ?>
                                    </td>
                                    <td>
                                        <button type="button" class="btn-view" onclick="verMensaje(<?php echo $msg['id']; ?>)">Ver</button>
                                        <form method="POST" action="eliminar.php" style="display: inline;" 
                                              onsubmit="return confirm('¿Estás seguro de que deseas eliminar este mensaje?');">
                                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                            <button type="submit" class="btn-delete">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if ($total_paginas > 1): ?>
                    <div class="pagination">
                        <?php if ($pagina_actual > 1): ?>
                            <a href="?pagina=<?php echo $pagina_actual - 1; ?>">← Anterior</a>
                        <?php endif; ?>

                        <?php
                        // Mostrar páginas
                        $rango = 2; // Páginas a mostrar antes y después de la actual
                        $inicio = max(1, $pagina_actual - $rango);
                        $fin = min($total_paginas, $pagina_actual + $rango);

                        if ($inicio > 1) {
                            echo '<a href="?pagina=1">1</a>';
                            if ($inicio > 2) echo '<span>...</span>';
                        }

                        for ($i = $inicio; $i <= $fin; $i++) {
                            if ($i == $pagina_actual) {
                                echo '<span class="current">' . $i . '</span>';
                            } else {
                                echo '<a href="?pagina=' . $i . '">' . $i . '</a>';
                            }
                        }

                        if ($fin < $total_paginas) {
                            if ($fin < $total_paginas - 1) echo '<span>...</span>';
                            echo '<a href="?pagina=' . $total_paginas . '">' . $total_paginas . '</a>';
                        }
                        ?>

                        <?php if ($pagina_actual < $total_paginas): ?>
                            <a href="?pagina=<?php echo $pagina_actual + 1; ?>">Siguiente →</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal para ver mensaje completo -->
    <div id="modalMensaje" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detalle del Mensaje</h2>
                <span class="modal-close" onclick="cerrarModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="detail-item">
                    <span class="detail-label">ID:</span>
                    <div class="detail-value" id="modal-id"></div>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Nombre:</span>
                    <div class="detail-value" id="modal-nombre"></div>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Correo Electrónico:</span>
                    <div class="detail-value" id="modal-correo"></div>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Mensaje:</span>
                    <div class="detail-value" id="modal-mensaje"></div>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Fecha de Envío:</span>
                    <div class="detail-value" id="modal-fecha"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-submit" onclick="cerrarModal()">Cerrar</button>
            </div>
        </div>
    </div>

    <script>
        // Datos de los mensajes en formato JSON
        const mensajes = <?php echo json_encode($mensajes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

        function verMensaje(id) {
            const mensaje = mensajes.find(m => m.id == id);
            if (!mensaje) return;

            // Llenar el modal con los datos
            document.getElementById('modal-id').textContent = String(id).padStart(4, '0');
            document.getElementById('modal-nombre').textContent = mensaje.nombre;
            document.getElementById('modal-correo').textContent = mensaje.correo;
            document.getElementById('modal-mensaje').textContent = mensaje.mensaje;
            
            // Formatear fecha
            const fecha = new Date(mensaje.fecha_envio);
            const fechaFormateada = fecha.toLocaleDateString('es-ES', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            document.getElementById('modal-fecha').textContent = fechaFormateada;

            // Mostrar el modal
            document.getElementById('modalMensaje').style.display = 'flex';
        }

        function cerrarModal() {
            document.getElementById('modalMensaje').style.display = 'none';
        }

        // Cerrar modal al hacer clic fuera de él
        window.onclick = function(event) {
            const modal = document.getElementById('modalMensaje');
            if (event.target == modal) {
                cerrarModal();
            }
        }

        // Cerrar modal con la tecla ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                cerrarModal();
            }
        });
    </script>
</body>
</html>
