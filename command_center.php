<?php
// Subimos un nivel para encontrar el config
require_once '../config.php';

// Verificación doble de seguridad
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin' || !isset($_SESSION['is_god'])) {
    session_destroy();
    header("Location: ../login.php?error=no_sos_admin");
    exit();
}

include '../includes/header.php';

// METRICAS RAPIDAS
$total_vendedores = $pdo->query("SELECT COUNT(*) FROM locales_puestos")->fetchColumn();
$pedidos_hoy = $pdo->query("SELECT COUNT(*) FROM pedidos WHERE DATE(fecha) = CURDATE()")->fetchColumn();
$ventas_mes = $pdo->query("SELECT SUM(total) FROM pedidos WHERE estado = 'entregado' AND MONTH(fecha) = MONTH(CURRENT_DATE())")->fetchColumn();
?>

<div class="container-fluid mt-4 px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="glass-card p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Command Center</h2>
                    <span class="badge bg-success">SISTEMA ONLINE</span>
                </div>
                <div class="text-end">
                    <p class="small text-muted mb-0">Sesión iniciada como:</p>
                    <strong class="text-primary"><?= $_SESSION['nombre'] ?></strong>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4 text-center">
        <div class="col-md-4">
            <div class="glass-card p-3 border-start border-primary border-5">
                <small class="text-muted d-block">PUESTOS ACTIVOS</small>
                <h2 class="fw-bold"><?= $total_vendedores ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-3 border-start border-warning border-5">
                <small class="text-muted d-block">PEDIDOS HOY</small>
                <h2 class="fw-bold"><?= $pedidos_hoy ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-3 border-start border-success border-5">
                <small class="text-muted d-block">VENTAS MES (ARS)</small>
                <h2 class="fw-bold">$<?= number_format($ventas_mes, 0) ?></h2>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-4">Gestión de Feriantes</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Local</th>
                                <th>Dueño</th>
                                <th>Reputación</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $locales = $pdo->query("SELECT l.*, u.nombre as dueno, u.email 
                                                   FROM locales_puestos l 
                                                   JOIN usuarios u ON l.usuario_id = u.id")->fetchAll();
                            foreach($locales as $l): ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?= $l['nombre_fantasia'] ?></div>
                                    <small class="text-muted"><?= $l['email'] ?></small>
                                </td>
                                <td><?= $l['dueno'] ?></td>
                                <td><span class="badge bg-dark"><?= strtoupper($l['reputacion']) ?></span></td>
                                <td>
                                    <?= $l['abierto'] ? '<span class="text-success">● Abierto</span>' : '<span class="text-danger">○ Cerrado</span>' ?>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary rounded-pill">Ver Métricas</button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill">Suspender</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>