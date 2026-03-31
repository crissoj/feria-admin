<?php
require_once '../auth_check.php';
permitirSolo(['admin']);

$user_id = intval($_GET['user_id']);
$user_info = $pdo->prepare("SELECT nombre, rol FROM usuarios WHERE id = ?");
$user_info->execute([$user_id]);
$u = $user_info->fetch();

if(isset($_POST['reply'])){
    $msg = limpiar($_POST['mensaje']);
    $pdo->prepare("INSERT INTO mensajes (remitente_id, destinatario_id, asunto, mensaje, tipo_destino) 
                   VALUES (0, ?, 'Respuesta de Administración', ?, 'individual')")
        ->execute([$user_id, $msg]);
}

$chats = $pdo->prepare("SELECT * FROM mensajes WHERE (destinatario_id = ? AND remitente_id = 0) 
                        OR (destinatario_id = 0 AND remitente_id = ?) ORDER BY fecha ASC");
$chats->execute([$user_id, $user_id]);

include '../includes/header.php';
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="glass-card shadow">
                <div class="p-3 border-bottom d-flex justify-content-between align-items-center bg-light rounded-top-4">
                    <h6 class="mb-0 fw-bold">Chat con: <?= $u['nombre'] ?> (<?= strtoupper($u['rol']) ?>)</h6>
                    <a href="gestion_usuarios.php" class="btn-close"></a>
                </div>
                <div class="chat-container p-3" style="height: 400px; overflow-y: auto; background: #f8f9fa;">
                    <?php while($m = $chats->fetch()): ?>
                        <div class="mb-3 <?= $m['remitente_id'] == 0 ? 'text-end' : '' ?>">
                            <div class="d-inline-block p-2 rounded-4 shadow-sm <?= $m['remitente_id'] == 0 ? 'bg-primary text-white' : 'bg-white text-dark' ?>" style="max-width: 80%;">
                                <p class="mb-0 small"><?= $m['mensaje'] ?></p>
                                <small class="x-small opacity-75"><?= date('H:i', strtotime($m['fecha'])) ?></small>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
                <div class="p-3 border-top">
                    <form method="POST" class="d-flex gap-2">
                        <input type="text" name="mensaje" class="form-control rounded-pill" placeholder="Escribe una respuesta..." required>
                        <button type="submit" name="reply" class="btn btn-primary rounded-circle"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>