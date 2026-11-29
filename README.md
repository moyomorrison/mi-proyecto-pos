# Sistema Punto de Venta (POS) 🛒

Sistema web de gestión de inventario y movimientos operativos desarrollado bajo arquitectura cliente-servidor (N-Capas / MVC) y Programación Orientada a Objetos (POO).

## 🚀 Tecnologías Utilizadas
*   **Backend:** PHP 8 (POO, PDO, Patrón DAO)
*   **Frontend:** HTML5, CSS3, JavaScript (Fetch/AJAX), Bootstrap 5, Bootstrap Icons.
*   **Base de Datos:** MySQL (XAMPP/phpMyAdmin).
*   **Librerías:** PHPMailer (Recuperación de contraseña).
*   **Protocolos:** FTP (Gestión de archivos remotos).

## ✨ Características Principales
*   **Autenticación Segura:** Login con encriptación Bcrypt, control de sesiones y roles (Administrador/Cajero).
*   **Recuperación de Contraseña:** Envío de enlace de restablecimiento vía correo electrónico (SMTP).
*   **Gestión de Inventario:** CRUD completo de productos, categorías y entradas de mercancía.
*   **Punto de Venta:** Carrito de compras dinámico (Fetch/AJAX) con cálculo automático de totales y actualización de stock.
*   **Reportes:** Historial de ventas exportable a Excel, CSV y PDF.
*   **Administración FTP:** Conexión remota para subir, descargar y eliminar archivos y carpetas.
*   **Cookies:** Gestión de cookies para recordar el correo del usuario.

## ⚙️ Instalación y Configuración
1.  Clona el repositorio en tu carpeta `htdocs` de XAMPP: `git clone https://github.com/tu-usuario/tu-repositorio.git`
2.  Crea una base de datos en phpMyAdmin llamada `punto_venta_db` e importa el archivo `database.sql` (debes crear este script SQL con tus tablas).
3.  Crea un archivo `.env` en la raíz del proyecto con tus credenciales de base de datos:
    ```env
    DB_HOST=localhost
    DB_NAME=punto_venta_db
    DB_USER=root
    DB_PASS=