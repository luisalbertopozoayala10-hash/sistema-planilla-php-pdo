<?php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: ../index.php');
    exit;
}

include_once '../config/database.php';
$db = new Database();
$connection = $db->connect();

function obtenerSueldoBasico($cargo) {
    switch ($cargo) {
        case 'Jefe':
            return 4000.00;
        case 'Administrador':
            return 3000.00;
        case 'Oficinista':
            return 2200.00;
        case 'Servicio':
            return 1500.00;
        default:
            return 0.00;
    }
}

$idUsuario = (int)$_SESSION['id_usuario'];

$sql = "SELECT u.nombre_completo, p.cargo, p.dias_trabajados
        FROM usuario u
        INNER JOIN planilla p ON u.id_usuario = p.id_usuario
        WHERE u.id_usuario = :id_usuario
        LIMIT 1";
$stmt = $connection->prepare($sql);
$stmt->execute([':id_usuario' => $idUsuario]);
$datos = $stmt->fetch(PDO::FETCH_ASSOC);

$nombreTrabajador = $datos['nombre_completo'] ?? $_SESSION['nombre_completo'];
$cargo = $datos['cargo'] ?? 'Sin asignar';
$diasTrabajados = (int)($datos['dias_trabajados'] ?? 0);

$sueldoBasico = obtenerSueldoBasico($cargo);
$aportes = $sueldoBasico / 30;
$descuento = $sueldoBasico / 30;
$neto = ($sueldoBasico + $aportes) - $descuento;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta de Pago Individual</title>
    <link rel="stylesheet" href="../assets/css/boleta.css">
</head>
<body>
    <div class="topbar">
        <h2>BOLETA DE PAGO — <?= htmlspecialchars($nombreTrabajador, ENT_QUOTES, 'UTF-8') ?></h2>
        <a href="../controllers/cerrar_sesion.php">Cerrar Sesión</a>
    </div>

    <div class="boleta-box">
        <div class="boleta-titulo">BOLETA DE PAGO INDIVIDUAL — CONSULTA USUARIO TIPO 2 (PDO)</div>

        <table>
            <tr>
                <td class="etiqueta">Trabajador:</td>
                <td class="valor"><?= htmlspecialchars($nombreTrabajador, ENT_QUOTES, 'UTF-8') ?></td>
                <td class="etiqueta">Cargo:</td>
                <td class="valor"><?= htmlspecialchars($cargo, ENT_QUOTES, 'UTF-8') ?></td>
            </tr>
            <tr>
                <td class="etiqueta">Días Trabajados:</td>
                <td class="valor"><?= $diasTrabajados ?> días</td>
                <td class="etiqueta">Sueldo Básico:</td>
                <td class="calculo">S/ <?= number_format($sueldoBasico, 2) ?></td>
            </tr>
            <tr>
                <td class="etiqueta">Aportes (+):</td>
                <td class="calculo">S/ <?= number_format($aportes, 2) ?></td>
                <td class="etiqueta">Descuento (-):</td>
                <td class="calculo">S/ <?= number_format($descuento, 2) ?></td>
            </tr>
            <tr class="neto-fila">
                <td colspan="3" style="text-align:right;">NETO A PAGAR:</td>
                <td>S/ <?= number_format($neto, 2) ?></td>
            </tr>
        </table>
    </div>
</body>
</html>