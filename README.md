# Sistema de Formulario de Contacto con Panel de Administración

![PHP](https://img.shields.io/badge/PHP-8.2-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.0-orange)
![Docker](https://img.shields.io/badge/Docker-Compose-blue)
![License](https://img.shields.io/badge/License-MIT-green)

Sistema completo de gestión de contactos con formulario público y panel de administración protegido. Desarrollado con PHP, MySQL y Docker.

## 📋 Características

### Formulario de Contacto Público
- ✅ Validación en el cliente (JavaScript)
- ✅ Validación en el servidor (PHP)
- ✅ Campos: Nombre completo, correo electrónico y mensaje
- ✅ Mensajes de error dinámicos
- ✅ Confirmación visual del envío
- ✅ Diseño responsivo y moderno

### Panel de Administración
- 🔐 Login protegido con contraseñas hasheadas
- 📊 Vista de todos los mensajes recibidos
- 🗑️ Eliminación de mensajes
- 📄 Paginación (10 mensajes por página)
- 📈 Contador total de mensajes
- 🚪 Sistema de sesiones seguro

### Seguridad
- 🛡️ Prepared Statements (PDO) contra SQL Injection
- 🔒 Contraseñas hasheadas con `password_hash()`
- ✔️ Validación completa de datos
- 🔐 Protección de rutas administrativas
- 🧹 Sanitización de salidas con `htmlspecialchars()`

## 🚀 Instalación y Uso

### Requisitos Previos
- Docker
- Docker Compose
- Git

### 1. Clonar el Repositorio

```bash
git clone <tu-repositorio>
cd practica_sql
```

### 2. Configurar y Levantar los Contenedores

```bash
# Construir e iniciar los contenedores
docker-compose up -d

# Verificar que estén corriendo
docker ps
```

Los servicios estarán disponibles en:
- **Aplicación Web**: http://localhost:8080
- **phpMyAdmin**: http://localhost:8081
- **MySQL**: 
http://localhost:3307

### 3. Inicializar la Base de Datos

```bash
# Acceder al contenedor de MySQL
docker exec -it mysql_db bash

# Dentro del contenedor, ejecutar:
mysql -u usuario -p formulario_contacto < /tmp/init.sql
# Contraseña: dtan1928.

# O desde phpMyAdmin:
# 1. Ir a http://localhost:8081
# 2. Usuario: usuario, Contraseña: dtan1928.
# 3. Importar el archivo sql/init.sql
```

Alternativamente, copiar el script SQL al contenedor y ejecutarlo:

```bash
docker cp sql/init.sql mysql_db:/tmp/init.sql
docker exec -i mysql_db mysql -uusuario -pdtan1928. formulario_contacto < sql/init.sql
```

### 4. Acceder a la Aplicación

#### Formulario Público
Visita: http://localhost:8080

#### Panel de Administración
1. Ve a: http://localhost:8080/admin/login.php
2. Credenciales por defecto:
   - **Usuario**: `admin`
   - **Contraseña**: `1234`

## 📁 Estructura del Proyecto

```
practica_sql/
├── docker-compose.yml          # Configuración de Docker
├── Dockerfile                  # Imagen personalizada PHP + Apache
├── README.md                   # Este archivo
├── sql/
│   └── init.sql               # Script de inicialización BD
└── public/                    # Raíz web
    ├── index.html             # Formulario de contacto
    ├── procesar.php           # Procesamiento del formulario
    ├── conexion.php           # Conexión centralizada a BD
    ├── css/
    │   └── estilos.css        # Estilos CSS
    ├── js/
    │   └── validacion.js      # Validación JavaScript
    └── admin/
        ├── login.php          # Login administrador
        ├── admin.php          # Panel de administración
        ├── eliminar.php       # Eliminar mensajes
        └── logout.php         # Cerrar sesión
```

## 🗄️ Base de Datos

### Tabla `mensajes`
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- nombre (VARCHAR(100), NOT NULL)
- correo (VARCHAR(100), NOT NULL)
- mensaje (TEXT, NOT NULL)
- fecha_envio (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
```

### Tabla `usuarios_admin`
```sql
- id (INT, AUTO_INCREMENT, PRIMARY KEY)
- usuario (VARCHAR(50), NOT NULL, UNIQUE)
- contrasena (VARCHAR(255), NOT NULL) -- Hash BCrypt
- fecha_creacion (TIMESTAMP, DEFAULT CURRENT_TIMESTAMP)
```

## 🔧 Comandos Docker Útiles

```bash
# Ver logs de los contenedores
docker-compose logs -f

# Reiniciar los servicios
docker-compose restart

# Detener los contenedores
docker-compose down

# Eliminar todo (incluyendo volúmenes)
docker-compose down -v

# Reconstruir las imágenes
docker-compose build --no-cache

# Acceder a la base de datos
docker exec -it mysql_db mysql -uusuario -pdtan1928. formulario_contacto
```

## 🎨 Personalización

### Cambiar Credenciales de Administrador

Para crear un nuevo usuario administrador:

```php
<?php
// Generar hash de contraseña
$contrasena = '1234';
$hash = password_hash($contrasena, PASSWORD_DEFAULT);
echo $hash;
```

Luego ejecutar en MySQL:

```sql
INSERT INTO usuarios_admin (usuario, contrasena) 
VALUES ('nuevo_admin', 'hash_generado_aqui');
```

### Cambiar Contraseña de MySQL

Edita el archivo `docker-compose.yml`:

```yaml
environment:
  MYSQL_PASSWORD: tu_nueva_contraseña
```

Y actualiza `public/conexion.php`:

```php
define('DB_PASS', 'tu_nueva_contraseña');
```

### Ajustar Paginación

En `public/admin/admin.php`, línea 15:

```php
$mensajes_por_pagina = 10; // Cambiar a tu preferencia
```

## 🧪 Probar la Aplicación

1. **Enviar un mensaje de prueba**:
   - Ve a http://localhost:8080
   - Completa el formulario
   - Verifica que aparezca la confirmación

2. **Ver en el panel de admin**:
   - Inicia sesión en http://localhost:8080/admin/login.php
   - Verifica que el mensaje aparezca en la tabla

3. **Eliminar un mensaje**:
   - Haz clic en el botón "Eliminar"
   - Confirma la acción
   - Verifica que desaparezca

## 🐛 Solución de Problemas

### Puerto 3306 ya en uso
Si tienes MySQL instalado localmente:
```bash
# Cambiar puerto en docker-compose.yml
ports:
  - "3307:3306"  # Ya configurado
```

### Error de conexión a la BD
```bash
# Verificar que el contenedor esté corriendo
docker ps

# Ver logs del contenedor MySQL
docker-compose logs db

# Reiniciar servicios
docker-compose restart
```

### Permisos de archivos
```bash
# Dar permisos al directorio public
chmod -R 755 public/
```

## 📝 Tareas Pendientes

- [ ] Sistema de recuperación de contraseña
- [ ] Búsqueda y filtrado de mensajes
- [ ] Exportación a CSV/PDF
- [ ] Respuestas por email desde el panel
- [ ] Categorías o etiquetas para mensajes
- [ ] Dashboard con estadísticas

## 🤝 Contribuir

Las contribuciones son bienvenidas. Por favor:

1. Haz fork del proyecto
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 👨‍💻 Autor

Desarrollado para el curso IFCT0091 Desarrollo de Aplicaciones WEB Backend con PHP Y MYSQL

## 📞 Contacto

¿Preguntas o sugerencias? Abre un issue en el repositorio o por https://raddev.me.

---

⭐ **¡No olvides dar una estrella si te fue útil!**
