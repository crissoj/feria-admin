<?php
require_once '../auth_check.php';
permitirSolo(['admin']);
include '../includes/header.php';

$pedidos = $pdo->query("SELECT p.*, u.nombre as cliente, u.telefono, l.nombre_fantasia 
                        FROM pedidos p 
                        JOIN usuarios u ON p.usuario_id = u.id 
                        JOIN locales_puestos l ON p.id_puesto = l.id 
                        ORDER BY p.fecha DESC")->fetchAll();
?>
<div class="container mt-4">
    <div class="glass-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Historial Global de Pedidos</h4>
            <button onclick="window.print()" class="btn btn-light border btn-sm"><i class="fas fa-print"></i> Imprimir Reporte</button>
        </div>
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Local</th>
                    <th>Ubicación</th>
                    <th>Total</th>
                    <th>Token</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($pedidos as $ped): ?>
                <tr>
                    <td><?= date('d/m H:i', strtotime($ped['fecha'])) ?></td>
                    <td><?= $ped['cliente'] ?><br><small class="text-muted"><?= $ped['telefono'] ?></small></td>
                    <td><?= $ped['nombre_fantasia'] ?></td>
                    <td>
                        <a href="https://www.google.com/maps?q=<?= $ped['lat'] ?>,<?= $ped['lng'] ?>" target="_blank" class="btn btn-sm btn-outline-primary py-0">Ver Mapa</a>
                    </td>
                    <td class="fw-bold">$<?= number_format($ped['total'], 0) ?></td>
                    <td><code class="fw-bold text-dark"><?= $ped['token_seguridad'] ?></code></td>
                    <td><span class="badge bg-<?= $ped['estado']=='entregado'?'success':'warning' ?>"><?= $ped['estado'] ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>