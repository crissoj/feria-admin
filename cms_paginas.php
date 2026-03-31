<?php
require_once '../auth_check.php';
permitirSolo(['admin']);

// Lógica de Guardado/Edición
if(isset($_POST['save_page'])){
    $titulo = limpiar($_POST['titulo']);
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $titulo)));
    $contenido = $_POST['contenido'];
    $en_menu = isset($_POST['en_menu']) ? 1 : 0;
    $orden = intval($_POST['orden']);

    $pdo->prepare("INSERT INTO paginas (titulo, slug, contenido, en_menu, orden) VALUES (?,?,?,?,?) 
                   ON DUPLICATE KEY UPDATE contenido=VALUES(contenido), en_menu=VALUES(en_menu), orden=VALUES(orden)")
        ->execute([$titulo, $slug, $contenido, $en_menu, $orden]);
}

$paginas = $pdo->query("SELECT * FROM paginas ORDER BY orden ASC")->fetchAll();
include '../includes/header.php';
?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3">Nueva Página / Menú</h5>
                <form method="POST">
                    <input type="text" name="titulo" class="form-control mb-3" placeholder="Título de la Página" required>
                    <textarea name="contenido" class="form-control mb-3" rows="10" placeholder="Contenido HTML o Texto"></textarea>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="en_menu" id="m">
                        <label class="form-check-label" for="m">Mostrar en Menú Principal</label>
                    </div>
                    <input type="number" name="orden" class="form-control mb-3" placeholder="Orden (0, 1, 2...)">
                    <button type="submit" name="save_page" class="btn btn-primary w-100">Publicar Página</button>
                </form>
            </div>
        </div>
        <div class="col-md-8">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3">Páginas Existentes</h5>
                <div class="list-group">
                    <?php foreach($paginas as $pg): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= $pg['titulo'] ?></strong> <br>
                            <small class="text-muted"><?= BASE_URL ?>p/<?= $pg['slug'] ?></small>
                        </div>
                        <div>
                            <span class="badge <?= $pg['en_menu']?'bg-success':'bg-secondary' ?>"><?= $pg['en_menu']?'En Menú':'Oculta' ?></span>
                            <button class="btn btn-sm btn-danger ms-2"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>
