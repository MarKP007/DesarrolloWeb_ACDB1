# Sistema de Autenticación PHP + MySQL

Aplicación web con registro, login, zona privada de perfil, actualización de datos y cambio de contraseña seguro usando sesiones PHP.

## Requisitos

- PHP 7.4 o superior
- MySQL 5.7+ / MariaDB
- Apache (XAMPP recomendado)

## Instalación

1. Clona o copia este proyecto en la carpeta `htdocs` de XAMPP:
   ```
   c:\xampp\htdocs\DesarrolloWeb_ACDB1
   ```

2. Inicia Apache y MySQL desde el panel de control de XAMPP.

3. Importa la base de datos ejecutando el script SQL:
   - Abre phpMyAdmin: `http://localhost/phpmyadmin`
   - Importa el archivo `sql/schema.sql`

   O desde la terminal:
   ```
   mysql -u root < sql/schema.sql
   ```

4. Configura las credenciales de MySQL en `config/database.php` si no usas `root` sin contraseña.

5. Crea la base de datos:
   - Opción A: importa `sql/schema.sql` en phpMyAdmin (`http://localhost/phpmyadmin`)
   - Opción B: ejecuta `php install_db.php` desde la carpeta del proyecto

6. Accede a la aplicación:
   ```
   http://localhost/DesarrolloWeb_ACDB1/
   ```

## Estructura del proyecto

```
DesarrolloWeb_ACDB1/
├── config/
│   └── db.php              # Conexión PDO a MySQL
├── includes/
│   ├── auth.php            # Manejo de sesiones y protección de rutas
│   ├── funciones.php       # Validaciones y utilidades
│   ├── header.php          # Cabecera HTML compartida
│   └── footer.php          # Pie de página compartido
├── sql/
│   └── schema.sql          # Script de creación de BD y tabla
├── assets/css/
│   └── style.css           # Estilos
├── index.php               # Redirección según estado de sesión
├── registro.php            # Registro de nuevos usuarios
├── login.php               # Inicio de sesión
├── perfil.php              # Zona privada y actualización de datos
├── cambiar_password.php    # Cambio seguro de contraseña
└── logout.php              # Cierre de sesión
```

## Funcionalidades

- **Registro:** valida correo único, guarda contraseña con `password_hash`.
- **Login:** verifica credenciales con `password_verify`, crea sesión PHP.
- **Perfil:** solo accesible con sesión activa; permite actualizar nombre y correo.
- **Cambio de contraseña:** verifica contraseña actual antes de guardar la nueva con hash.
- **Logout:** destruye la sesión y redirige al login.

## Seguridad implementada

- Contraseñas hasheadas con `password_hash` / `password_verify` (bcrypt).
- Consultas preparadas con PDO (prevención de SQL injection).
- Validación de inputs en servidor (campos vacíos, formato de correo).
- Protección de rutas privadas con verificación de sesión (`requiereLogin()`).
- Escape de salida HTML con `htmlspecialchars` (prevención de XSS).
- Regeneración de ID de sesión tras login exitoso.

## Flujo de prueba

1. Registrar un usuario en `/registro.php`
2. Iniciar sesión en `/login.php`
3. Ver y editar datos en `/perfil.php`
4. Cambiar contraseña en `/cambiar_password.php`
5. Cerrar sesión en `/logout.php`
6. Intentar acceder a `/perfil.php` sin sesión (debe redirigir al login)

## Autor

Proyecto académico — Desarrollo Web
