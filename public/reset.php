<?php
require_once __DIR__ . '/../config/database.php';

$db = new Database();
$conn = $db->getConnection();

// Generamos el hash y lo actualizamos en la BD al mismo tiempo
$password = '123456';
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE usuarios SET password = :password WHERE email = 'admin@minegocio.com'");
$stmt->execute([':password' => $hash]);

echo "<h3>¡Contraseña actualizada correctamente en la base de datos!</h3>";
echo "<p>El hash real y completo es: " . $hash . "</p>";
echo "<p>Ya puedes ir a iniciar sesión con 123456.</p>";
?>