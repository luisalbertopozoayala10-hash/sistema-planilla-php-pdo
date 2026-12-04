<?php
session_start();
include_once 'config/database.php';

$db = new Database();
$connection = $db->connect();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioLogin = trim($_POST['usuario_login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($connection && $usuarioLogin !== '' && $password !== '') {
        $sql = "SELECT * FROM usuario WHERE usuario_login = :login LIMIT 1";
        $stmt = $connection->prepare($sql);
        $stmt->execute([':login' => $usuarioLogin]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
            $_SESSION['id_usuario'] = $user['id_usuario'];
            $_SESSION['nombre_completo'] = $user['nombre_completo'];
            $_SESSION['tipo'] = (int)$user['tipo'];

            if ($_SESSION['tipo'] === 1) {
                header('Location: views/admin_planilla.php');
                exit;
            } else {
                header('Location: views/boleta_trabajador.php');
                exit;
            }
        } else {
            $error = 'Usuario o contraseña incorrectos.';
        }
    } else {
        $error = 'Complete todos los campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Planilla</title>
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <div class="login-box">
        <h2>Iniciar Sesión</h2>
        <form method="post" action="index.php">
            <label for="usuario_login">Usuario</label>
            <input type="text" name="usuario_login" id="usuario_login" required>

            <label for="password">Contraseña</label>
            <input type="password" name="password" id="password" required>

            <button type="submit">Ingresar</button>
        </form>
        <?php if ($error !== ''): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
    </div>
</body>
</html>