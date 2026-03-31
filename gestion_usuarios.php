<?php
require_once '../auth_check.php';
permitirSolo(['admin']);

$users = $pdo->query("SELECT * FROM usuarios WHERE rol != 'admin' ORDER BY fecha_registro DESC")->fetchAll();

include '../includes/header.php';
?>
<div class="container mt-4">
    <div class="glass-card p-4">
        <h4 class="fw-bold mb-4">Gestión de la Comunidad</h4>
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Rol</th>
                    <th>Puntos</th>
                    <th>Registro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="../uploads/avatars/<?= $u['avatar'] ?>" class="rounded-circle me-2" width="35">
                            <div>
                                <span class="fw-bold d-block"><?= $u['nombre'] ?></span>
                                <small class="text-muted"><?= $u['telefono'] ?></small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-<?= $u['rol']=='local'?'info':'light text-dark border' ?>"><?= strtoupper($u['rol']) ?></span></td>
                    <td><span class="text-primary fw-bold"><?= $u['puntos_acumulados'] ?> pts</span></td>
                    <td><?= date('d/m/y', strtotime($u['fecha_registro'])) ?></td>
                    <td>
                        <div class="btn-group">
                            <a href="inbox_detalle.php?user_id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-comment"></i></a>
                            <a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-dark"><i class="fas fa-edit"></i></a>
                            <button onclick="suspender(<?= $u['id'] ?>)" class="btn btn-sm btn-outline-danger"><i class="fas fa-ban"></i></button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>