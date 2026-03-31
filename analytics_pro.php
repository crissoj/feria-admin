<?php
require_once '../auth_check.php';
permitirSolo(['admin']);
include '../includes/header.php';

// Obtener los productos más vistos (Interés Real)
$vistas_productos = $pdo->query("SELECT p.nombre, p.vistas, l.nombre_fantasia 
                                FROM productos p JOIN locales_puestos l ON p.id_puesto = l.id 
                                ORDER BY p.vistas DESC LIMIT 10")->fetchAll();

// Obtener rutas de usuarios específicos
$tracking = $pdo->query("SELECT v.*, u.nombre as usuario 
                        FROM visitas_log v 
                        LEFT JOIN usuarios u ON v.usuario_id = u.id 
                        ORDER BY v.fecha DESC LIMIT 20")->fetchAll();
?>
<div class="container mt-4">
    <h3 class="fw-bold mb-4"><i class="fas fa-fingerprint text-primary"></i> Analytics Pro: El Ojo de la Feria</h3>
    
    <div class="row">
        <div class="col-md-6">
            <div class="glass-card p-4 mb-4">
                <h5 class="fw-bold mb-3">Productos con Mayor Interés</h5>
                <canvas id="chartVistas"></canvas> <ul class="list-group mt-3">
                    <?php foreach($vistas_productos as $vp): ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <?= $vp['nombre'] ?> (<?= $vp['nombre_fantasia'] ?>)
                        <span class="badge bg-primary rounded-pill"><?= $vp['vistas'] ?> vistas</span>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <div class="col-md-6">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3">Actividad en Tiempo Real</h5>
                <div class="table-responsive">
                    <table class="table table-sm x-small">
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Acción</th>
                                <th>IP</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($tracking as $t): ?>
                            <tr>
                                <td><?= $t['usuario'] ?? 'Invitado' ?></td>
                                <td>Vio <?= $t['tipo_item'] ?> #<?= $t['item_id'] ?></td>
                                <td><?= $t['ip'] ?></td>
                                <td><?= tiempo_hace($t['fecha']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>