<?php
require_once '../auth_check.php';
permitirSolo(['admin']);

// Acción: Resetear Likes o Bloquear Comentarios
if(isset($_GET['action'])){
    $pid = $_GET['id'];
    if($_GET['action'] == 'reset') $pdo->prepare("UPDATE productos SET likes = 0 WHERE id = ?")->execute([$pid]);
    if($_GET['action'] == 'toggle') $pdo->prepare("UPDATE productos SET likes_ocultos = NOT likes_ocultos WHERE id = ?")->execute([$pid]);
}

$productos_social = $pdo->query("SELECT p.*, l.nombre_fantasia FROM productos p JOIN locales_puestos l ON p.id_puesto = l.id WHERE p.likes > 0 ORDER BY p.likes DESC")->fetchAll();
include '../includes/header.php';
?>
<div class="container mt-4">
    <div class="glass-card p-4">
        <h4 class="fw-bold mb-4">Moderación de Interacción Social</h4>
        <table class="table">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Local</th>
                    <th>Likes</th>
                    <th>Estado Social</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($productos_social as $ps): ?>
                <tr>
                    <td><?= $ps['nombre'] ?></td>
                    <td><?= $ps['nombre_fantasia'] ?></td>
                    <td class="text-danger fw-bold"><i class="fas fa-heart"></i> <?= $ps['likes'] ?></td>
                    <td><?= $ps['likes_ocultos']?'<span class="text-danger">Bloqueado</span>':'<span class="text-success">Activo</span>' ?></td>
                    <td>
                        <a href="?action=reset&id=<?= $ps['id'] ?>" class="btn btn-sm btn-outline-warning">Reset Likes</a>
                        <a href="?action=toggle&id=<?= $ps['id'] ?>" class="btn btn-sm btn-dark"><?= $ps['likes_ocultos']?'Desbloquear FB':'Bloquear FB' ?></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>