<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_newspaper_post($id) : null;

$pageTitle = $item ? 'Editar artículo' : 'Nuevo artículo de periódico';

if (is_post()) {
    $uploadedImage = upload_file('image_file', 'assets/uploads/periodico');

    save_newspaper_post([
        'id' => $_POST['id'] ?? 0,
        'title' => $_POST['title'] ?? '',
        'slug' => $_POST['slug'] ?? '',
        'category' => $_POST['category'] ?? '',
        'summary' => $_POST['summary'] ?? '',
        'body' => $_POST['body'] ?? '',
        'author_name' => $_POST['author_name'] ?? '',
        'featured' => $_POST['featured'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
        'published_at' => $_POST['published_at'] ?? '',
    ], $uploadedImage);

    flash('success', $id ? 'Artículo actualizado correctamente.' : 'Artículo creado correctamente.');
    redirect_to('/feflas_system_final/admin/periodico.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar artículo del periódico' : 'Nuevo artículo del periódico' ?></h1>
            <p>Redacción premium para el Periódico FEFLAS.</p>
        </div>

        <div class="card" style="padding:24px; max-width:1000px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Título
                        <input class="input" type="text" name="title" value="<?= e($item['title'] ?? '') ?>" required>
                    </label>

                    <label>Slug
                        <input class="input" type="text" name="slug" value="<?= e($item['slug'] ?? '') ?>" placeholder="Se genera automáticamente si lo dejas vacío">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Categoría
                        <input class="input" type="text" name="category" value="<?= e($item['category'] ?? '') ?>" placeholder="Ej. Editorial, UASD, Opinión, Cultura">
                    </label>

                    <label>Autor
                        <input class="input" type="text" name="author_name" value="<?= e($item['author_name'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Orden
                        <input class="input" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
                    </label>

                    <label>Fecha de publicación
                        <input class="input" type="datetime-local" name="published_at"
                               value="<?= !empty($item['published_at']) ? e(date('Y-m-d\TH:i', strtotime($item['published_at']))) : '' ?>">
                    </label>
                </div>

                <label>Resumen
                    <textarea class="input" name="summary" rows="4"><?= e($item['summary'] ?? '') ?></textarea>
                </label>

                <label>Contenido completo
                    <textarea class="input" name="body" rows="14" required><?= e($item['body'] ?? '') ?></textarea>
                </label>

                <label>Imagen de portada
                    <input class="input" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </label>

                <?php if (!empty($item['image_path'])): ?>
                    <div style="margin-top:12px;">
                        <strong>Portada actual</strong><br>
                        <img src="/feflas_system_final/<?= e($item['image_path']) ?>" alt="<?= e($item['title'] ?? '') ?>" style="margin-top:10px;max-width:240px;border-radius:16px;">
                    </div>
                <?php endif; ?>

                <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:16px;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="featured" value="1" <?= !empty($item['featured']) ? 'checked' : '' ?>>
                        <span>Artículo destacado</span>
                    </label>

                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="is_active" value="1" <?= !isset($item['is_active']) || !empty($item['is_active']) ? 'checked' : '' ?>>
                        <span>Activo</span>
                    </label>
                </div>

                <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar artículo' : 'Guardar artículo' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/periodico.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>