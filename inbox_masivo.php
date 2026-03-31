<?php
require_once '../auth_check.php';
permitirSolo(['admin']);

if(isset($_POST['send_msg'])){
    $segmento = $_POST['segmento'];
    $asunto = limpiar($_POST['asunto']);
    $mensaje = $_POST['mensaje'];

    $pdo->prepare("INSERT INTO mensajes (remitente_id, tipo_destino, asunto, mensaje) VALUES (0, ?, ?, ?)")
        ->execute([$segmento, $asunto, $mensaje]);
    $success = "Comunicado enviado a $segmento correctamente.";
}
include '../includes/header.php';
?>
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="glass-card p-4">
                <h4 class="fw-bold mb-4"><i class="fas fa-bullhorn text-primary"></i> Centro de Difusión</h4>
                <?php if(isset($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
                <form method="POST">
                    <label class="small fw-bold">Enviar a:</label>
                    <select name="segmento" class="form-select mb-3 rounded-pill">
                        <option value="todos">Todos los Usuarios (Feria Completa)</option>
                        <option value="locales">Solo Dueños de Puestos (Locales)</option>
                        <option value="clientes">Solo Clientes Finales</option>
                    </select>

                    <input type="text" name="asunto" class="form-control mb-3 rounded-pill" placeholder="Asunto del mensaje" required>
                    <textarea name="mensaje" class="form-control mb-4 rounded-4" rows="6" placeholder="Escribe el comunicado aquí..."></textarea>
                    
                    <button type="submit" name="send_msg" class="btn btn-primary w-100 rounded-pill py-3 fw-bold">DIFUNDIR AHORA</button>
                </form>
            </div>
        </div>
    </div>
</div>