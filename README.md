# Sistema Punto de Venta (POS) 🛒

Sistema web de gestión de inventario y movimientos operativos desarrollado bajo arquitectura cliente-servidor (N-Capas / MVC) y Programación Orientada a Objetos (POO).

## 🚀 Tecnologías Utilizadas
- **Backend:** PHP 8.2 (POO, PDO con consultas preparadas, Patrón DAO, Helpers).
- **Frontend:** HTML5, CSS3, JavaScript (Fetch/AJAX), Bootstrap 5, Bootstrap Icons.
- **Base de Datos:** MySQL (XAMPP/phpMyAdmin).
- **Librerías:** PHPMailer (recuperación y restablecimiento de contraseña vía SMTP).
- **Protocolos:** FTP (gestión remota de archivos y directorios).
- **DevOps / CI:** GitHub Actions para verificación automática de sintaxis PHP y estructura del proyecto.

## ✨ Características Principales
- **Autenticación y Roles:** Login con encriptación Bcrypt, manejo de sesiones, CRUD de usuarios y roles con control de acceso por permisos.
- **Recuperación de Contraseña:** Envío de enlace con token de restablecimiento vía correo electrónico (SMTP).
- **Gestión de Catálogos e Inventario:** CRUD completo de productos, categorías, almacenes, proveedores y clientes (con soporte para ventas a crédito y registro de abonos).
- **Movimientos Operativos y Punto de Venta:** Registro de entradas, transferencias entre almacenes y ventas con carrito dinámico (Fetch/AJAX), cálculo automático de totales y control de existencias.
- **Reportes Dinámicos:** Historial de ventas y movimientos exportable en formatos Excel, CSV y PDF.
- **Administración FTP:** Conexión remota para subir, descargar y eliminar archivos, así como crear y eliminar directorios.
- **Gestión Integral de Cookies:** Establecer, leer, caducar y eliminar cookies para preferencias y sesión de usuario.

## ⚙️ Instalación y Configuración
1. Clona el repositorio en tu carpeta `htdocs` de XAMPP:
   ```bash
   git clone [https://github.com/moyomorrison/mi-proyecto-pos.git](https://github.com/moyomorrison/mi-proyecto-pos.git)