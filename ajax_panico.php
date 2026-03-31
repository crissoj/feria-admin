<?php
require_once '../auth_check.php';
permitirSolo(['admin']);

// Cerramos todos los locales y enviamos un feed social de alerta
$pdo->query("UPDATE locales_puestos SET abierto = 0");
$pdo->query("INSERT INTO social_feed (tipo_accion, texto_personalizado, referencia_id) 
            VALUES ('anuncio_admin', 'EMERGENCIA: La feria ha cerrado todas sus operaciones momentáneamente.', 0)");

echo json_encode(['status' => 'panic_activated']);