<?php
session_start();
if (!isset($_SESSION['id_usuario']) || (int)$_SESSION['tipo'] !== 1) {
    header('Location: ../index.php');
    exit;
}

include_once '../config/database.php';
$db = new Database();
$connection = $db->connect();

// Función para sueldo básico según cargo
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

// Procesar acciones CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'insert') {
        $nombre = trim($_POST['nombre_completo'] ?? '');
        $cargo = $_POST['cargo'] ?? '';
        $dias = (int)($_POST['dias_trabajados'] ?? 0);

        if ($nombre !== '' && $cargo !== '' && $dias >= 1 && $dias <= 30) {
            // Generar login automático simple y clave 123456
            $loginBase = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $nombre));
            $usuarioLogin = substr($loginBase, 0, 10) . rand(10, 99);
            $passHash = password_hash('123456', PASSWORD_DEFAULT);
            $tipoUsuario = ($cargo === 'Administrador') ? 1 : 2;

            $stmtUser = $connection->prepare(
                "INSERT INTO usuario (nombre_completo, usuario_login, password, tipo) VALUES (?, ?, ?, ?)"
            );
            $stmtUser->execute([$nombre, $usuarioLogin, $passHash, $tipoUsuario]);
            $idUsuarioNuevo = $connection->lastInsertId();

            $stmtPlan = $connection->prepare(
                "INSERT INTO planilla (id_usuario, cargo, dias_trabajados) VALUES (?, ?, ?)"
            );
            $stmtPlan->execute([$idUsuarioNuevo, $cargo, $dias]);
        }
        header('Location: admin_planilla.php');
        exit;
    }

    if ($accion === 'update') {
        $idPlanilla = (int)($_POST['id_planilla'] ?? 0);
        $idUsuario = (int)($_POST['id_usuario'] ?? 0);
        $nombre = trim($_POST['nombre_completo'] ?? '');
        $cargo = $_POST['cargo'] ?? '';
        $dias = (int)($_POST['dias_trabajados'] ?? 0);

        if ($idPlanilla > 0 && $idUsuario > 0 && $nombre !== '' && $dias >= 1 && $dias <= 30) {
            $tipoUsuario = ($cargo === 'Administrador') ? 1 : 2;

            $stmtUser = $connection->prepare(
                "UPDATE usuario SET nombre_completo = ?, tipo = ? WHERE id_usuario = ?"
            );
            $stmtUser->execute([$nombre, $tipoUsuario, $idUsuario]);

            $stmtPlan = $connection->prepare(
                "UPDATE planilla SET cargo = ?, dias_trabajados = ? WHERE id_planilla = ?"
            );
            $stmtPlan->execute([$cargo, $dias, $idPlanilla]);
        }
        header('Location: admin_planilla.php');
        exit;
    }

    if ($accion === 'delete') {
        $idUsuario = (int)($_POST['id_usuario'] ?? 0);
        if ($idUsuario > 0) {
            
            $stmtDel = $connection->prepare("DELETE FROM usuario WHERE id_usuario = ?");
            $stmtDel->execute([$idUsuario]);
        }
        header('Location: admin_planilla.php');
        exit;
    }
}


$sql = "SELECT p.id_planilla, p.id_usuario, u.nombre_completo, u.usuario_login, p.cargo, p.dias_trabajados
        FROM planilla p
        INNER JOIN usuario u ON p.id_usuario = u.id_usuario
        ORDER BY p.id_planilla ASC";
$registros = $connection->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$totalDesembolso = 0;
$cantidadTrabajadores = count($registros);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planilla de Sueldos - Administrador</title>
    <link rel="stylesheet" href="../assets/css/planilla.css">
</head>
<body>
    <div class="topbar">
        <h2>PLANILLA DE SUELDOS — Bienvenido, <?= htmlspecialchars($_SESSION['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></h2>
        <a href="../controllers/cerrar_sesion.php">Cerrar Sesión</a>
    </div>

    <div class="contenedor">
        <div class="acciones-top">
            <button type="button" class="btn-agregar" onclick="abrirModalAgregar()">+ Agregar Trabajador</button>
            <div class="leyenda">
                <span class="zona-celeste">Datos BD</span>
                <span class="zona-naranja">Cálculo Automático</span>
                <span class="zona-verde">Totales</span>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Trabajador (Entrada)</th>
                    <th>Cargo (Combobox)</th>
                    <th>Días (1-30)</th>
                    <th>Sueldo Básico (Cargo)</th>
                    <th>Aportes (SB / 30)</th>
                    <th>Descuento (SB / 30)</th>
                    <th>Total a Pagar (SB + Ap - Desc)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($cantidadTrabajadores > 0): ?>
                    <?php $contador = 1; ?>
                    <?php foreach ($registros as $fila): ?>
                        <?php
                        $sueldoBasico = obtenerSueldoBasico($fila['cargo']);
                        $aportes = $sueldoBasico / 30;
                        $descuento = $sueldoBasico / 30;
                        $totalPagar = ($sueldoBasico + $aportes) - $descuento;
                        $totalDesembolso += $totalPagar;
                        ?>
                        <tr>
                            <td class="zona-celeste"><?= $contador++ ?></td>
                            <td class="zona-celeste"><?= htmlspecialchars($fila['nombre_completo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="zona-celeste"><?= htmlspecialchars($fila['cargo'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="zona-celeste"><?= (int)$fila['dias_trabajados'] ?></td>

                            <td class="zona-naranja">S/ <?= number_format($sueldoBasico, 2) ?></td>
                            <td class="zona-naranja">S/ <?= number_format($aportes, 2) ?></td>
                            <td class="zona-naranja">S/ <?= number_format($descuento, 2) ?></td>
                            <td class="zona-naranja"><strong>S/ <?= number_format($totalPagar, 2) ?></strong></td>

                            <td>
                                <button type="button" class="btn-editar"
                                    onclick="abrirModalEditar(
                                        <?= (int)$fila['id_planilla'] ?>,
                                        <?= (int)$fila['id_usuario'] ?>,
                                        '<?= htmlspecialchars($fila['nombre_completo'], ENT_QUOTES, 'UTF-8') ?>',
                                        '<?= htmlspecialchars($fila['cargo'], ENT_QUOTES, 'UTF-8') ?>',
                                        <?= (int)$fila['dias_trabajados'] ?>
                                    )">Editar</button>

                                <form method="post" action="admin_planilla.php" style="display:inline;"
                                      onsubmit="return confirm('¿Seguro que deseas eliminar este trabajador?');">
                                    <input type="hidden" name="accion" value="delete">
                                    <input type="hidden" name="id_usuario" value="<?= (int)$fila['id_usuario'] ?>">
                                    <button type="submit" class="btn-borrar">Borrar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9">No hay trabajadores registrados en la planilla.</td>
                    </tr>
                <?php endif; ?>

                <tr>
                    <td colspan="7" class="zona-verde" style="text-align:right;">TOTAL DESEMBOLSO PLANILLA (Suma de Total a Pagar):</td>
                    <td class="zona-verde">S/ <?= number_format($totalDesembolso, 2) ?></td>
                    <td class="zona-verde"></td>
                </tr>
                <tr>
                    <td colspan="7" class="zona-verde" style="text-align:right;">CANTIDAD TOTAL DE TRABAJADORES EN PLANILLA:</td>
                    <td class="zona-verde"><?= $cantidadTrabajadores ?> trabajadores</td>
                    <td class="zona-verde"></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Modal Agregar / Editar -->
    <div class="modal-fondo" id="modalPlanilla">
        <div class="modal-caja">
            <h3 id="modalTitulo">Agregar Trabajador</h3>
            <form method="post" action="admin_planilla.php">
                <input type="hidden" name="accion" id="accion" value="insert">
                <input type="hidden" name="id_planilla" id="id_planilla">
                <input type="hidden" name="id_usuario" id="id_usuario">

                <label for="nombre_completo">Nombre Completo</label>
                <input type="text" name="nombre_completo" id="nombre_completo" required>

                <label for="cargo">Cargo</label>
                <select name="cargo" id="cargo" required>
                    <option value="">-- Seleccione --</option>
                    <option value="Administrador">Administrador</option>
                    <option value="Jefe">Jefe</option>
                    <option value="Oficinista">Oficinista</option>
                    <option value="Servicio">Servicio</option>
                </select>

                <label for="dias_trabajados">Días Trabajados (1 - 30)</label>
                <input type="number" name="dias_trabajados" id="dias_trabajados" min="1" max="30" required>

                <div class="modal-botones">
                    <button type="button" class="btn-cerrar" onclick="cerrarModal()">Cancelar</button>
                    <button type="submit" class="btn-guardar">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function abrirModalAgregar() {
            document.getElementById('modalTitulo').innerText = 'Agregar Trabajador';
            document.getElementById('accion').value = 'insert';
            document.getElementById('id_planilla').value = '';
            document.getElementById('id_usuario').value = '';
            document.getElementById('nombre_completo').value = '';
            document.getElementById('cargo').value = '';
            document.getElementById('dias_trabajados').value = '';
            document.getElementById('modalPlanilla').style.display = 'flex';
        }

        function abrirModalEditar(idPlanilla, idUsuario, nombre, cargo, dias) {
            document.getElementById('modalTitulo').innerText = 'Editar Trabajador';
            document.getElementById('accion').value = 'update';
            document.getElementById('id_planilla').value = idPlanilla;
            document.getElementById('id_usuario').value = idUsuario;
            document.getElementById('nombre_completo').value = nombre;
            document.getElementById('cargo').value = cargo;
            document.getElementById('dias_trabajados').value = dias;
            document.getElementById('modalPlanilla').style.display = 'flex';
        }

        function cerrarModal() {
            document.getElementById('modalPlanilla').style.display = 'none';
        }
    </script>
</body>
</html>