<?php
require_once '../auth_check.php';
permitirSolo(['admin']);

if(isset($_POST['add_cat'])){
    $n = limpiar($_POST['nombre']);
    $i = limpiar($_POST['icono']); // Ej: fas fa-apple-alt
    $pdo->prepare("INSERT INTO categorias (nombre, icono) VALUES (?,?)")->execute([$n, $i]);
}

if(isset($_GET['del_cat'])){
    $pdo->prepare("DELETE FROM categorias WHERE id = ?")->execute([$_GET['del_cat']]);
}

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre ASC")->fetchAll();
include '../includes/header.php';
?>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-4">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3">Nueva Categoría</h5>
                <form method="POST">
                    <input type="text" name="nombre" class="form-control mb-2" placeholder="Nombre (Ej: Panadería)" required>
                    <input type="text" name="icono" class="form-control mb-3" placeholder="Icono FontAwesome (Ej: fas fa-bread-slice)">
                    <button type="submit" name="add_cat" class="btn btn-primary w-100 rounded-pill">Agregar</button>
                </form>
                <div class="mt-3 small text-muted">
                    <i class="fas fa-info-circle"></i> Usa códigos de <a href="https://fontawesome.com/icons" target="_blank">FontAwesome</a>.
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="glass-card p-4">
                <h5 class="fw-bold mb-3">Categorías Activas</h5>
                <div class="row">
                    <?php foreach($categorias as $c): ?>
                    <div class="col-md-4 mb-3">
                        <div class="p-3 border rounded-4 d-flex justify-content-between align-items-center">
                            <span><i class="<?= $c['icono'] ?> text-primary me-2"></i> <?= $c['nombre'] ?></span>
                            <a href="?del_cat=<?= $c['id'] ?>" class="text-danger"><i class="fas fa-times"></i></a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>