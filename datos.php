<?php
// ---------- Configuración de la conexión ----------
$host = 'j3i117.h.filess.io';
$db   = 'Contactos_firmblood';
$user = 'Contactos_firmblood';
$pass = 'cbbb7c464e0b3de907808fffa5d245bf99a214f5';

$mensaje = '';
$error   = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('No se pudo conectar a la base de datos.');
}

// ---------- Guardar el formulario ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre   = trim($_POST['nombre'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');

    if ($nombre === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Escribe un nombre y un correo válido.';
    } else {
        $stmt = $pdo->prepare(
            'INSERT INTO contactos (nombre, email, telefono) VALUES (?, ?, ?)'
        );
        $stmt->execute([$nombre, $email, $telefono !== '' ? $telefono : null]);
        $mensaje = 'Contacto guardado correctamente.';
    }
}

// ---------- Leer los registros ----------
$contactos = $pdo->query(
    'SELECT id, nombre, email, telefono FROM contactos ORDER BY id DESC LIMIT 50'
)->fetchAll();

function e($t) { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
?>
