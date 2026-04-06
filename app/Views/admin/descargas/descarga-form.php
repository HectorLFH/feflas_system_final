<?php /* admin/descarga-form.php - formulario premium descargas */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_download_item($id) : null;

$pageTitle = $item ? 'Editar recurso' : 'Nuevo recurso';

if (is_post()) {
    $uploadedFile = upload_document_file('file_upload', 'docs/descargas');

    save_download_item([
        'id' => $_POST['id'] ?? 0,
        'title' => $_POST['title'] ?? '',
        'category' => $_POST['category'] ?? '',
        'description' => $_POST['description'] ?? '',
        'external_url' => $_POST['external_url'] ?? '',
        'featured' => $_POST['featured'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
    ], $uploadedFile);

    flash('success', $id ? 'Recurso actualizado correctamente.' : 'Recurso creado correctamente.');
    redirect_to('/feflas_system_final/admin/descargas.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar recurso' : 'Nuevo recurso' ?></h1>
            <p>Sube archivos y organiza el centro de descargas premium.</p>
        </div>

        <div class="card" style="padding:24px;max-width:980px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Título
                        <input class="input" type="text" name="title" value="<?= e($item['title'] ?? '') ?>" required>
                    </label>

                    <label>Categoría
                        <input class="input" type="text" name="category" value="<?= e($item['category'] ?? '') ?>">
                    </label>
                </div>

                <label>Descripción
                    <textarea class="input" name="description" rows="6"><?= e($item['description'] ?? '') ?></textarea>
                </label>

                <div class="form-grid">
                    <label>Subir archivo
                        <input class="input" type="file" name="file_upload">
                    </label>

                    <label>URL externa
                        <input class="input" type="url" name="external_url" value="<?= e($item['external_url'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Orden
                        <input class="input" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
                    </label>
                </div>

                <?php if (!empty($item['file_path'])): ?>
                    <p><strong>Archivo actual:</strong> <?= e($item['file_path']) ?></p>
                <?php endif; ?>

                <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:16px;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="featured" value="1" <?= !empty($item['featured']) ? 'checked' : '' ?>>
                        <span>Destacado</span>
                    </label>

                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="is_active" value="1" <?= !isset($item['is_active']) || !empty($item['is_active']) ? 'checked' : '' ?>>
                        <span>Activo</span>
                    </label>
                </div>

                <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;">
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar recurso' : 'Guardar recurso' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/descargas.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>