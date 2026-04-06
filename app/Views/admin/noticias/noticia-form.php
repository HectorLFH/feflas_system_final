<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_news_item($id) : null;

$pageTitle = $item ? 'Editar noticia' : 'Nueva noticia';

if (is_post()) {
    $uploadedImage = upload_file('image_file', 'assets/uploads/news');

    save_news_item([
        'id' => $_POST['id'] ?? 0,
        'title' => $_POST['title'] ?? '',
        'slug' => $_POST['slug'] ?? '',
        'category' => $_POST['category'] ?? '',
        'excerpt' => $_POST['excerpt'] ?? '',
        'body' => $_POST['body'] ?? '',
        'featured' => $_POST['featured'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
    ], $uploadedImage);

    flash('success', $id ? 'Noticia actualizada correctamente.' : 'Noticia creada correctamente.');
    redirect_to('/feflas_system_final/admin/noticias.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar noticia' : 'Nueva noticia' ?></h1>
            <p>Completa la información editorial de la noticia.</p>
        </div>

        <div class="card" style="padding:24px; max-width:980px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                    <div>
                        <label><strong>Título</strong></label>
                        <input class="input" type="text" name="title" value="<?= e($item['title'] ?? '') ?>" required>
                    </div>

                    <div>
                        <label><strong>Slug</strong></label>
                        <input class="input" type="text" name="slug" value="<?= e($item['slug'] ?? '') ?>" placeholder="Se genera automáticamente si lo dejas vacío">
                    </div>

                    <div>
                        <label><strong>Categoría</strong></label>
                        <input class="input" type="text" name="category" value="<?= e($item['category'] ?? '') ?>" required>
                    </div>

                    <div>
                        <label><strong>Orden</strong></label>
                        <input class="input" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
                    </div>
                </div>

                <div style="margin-top:18px;">
                    <label><strong>Extracto</strong></label>
                    <textarea class="input" name="excerpt" rows="4"><?= e($item['excerpt'] ?? '') ?></textarea>
                </div>

                <div style="margin-top:18px;">
                    <label><strong>Contenido completo</strong></label>
                    <textarea class="input" name="body" rows="10" required><?= e($item['body'] ?? '') ?></textarea>
                </div>

                <div style="margin-top:18px;">
                    <label><strong>Subir imagen</strong></label>
                    <input class="input" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </div>

                <?php if (!empty($item['image_path'])): ?>
                    <div style="margin-top:18px;">
                        <strong>Imagen actual</strong><br>
                        <img src="/feflas_system_final/<?= e($item['image_path']) ?>" alt="<?= e($item['title'] ?? '') ?>" style="margin-top:10px;max-width:240px;border-radius:16px;">
                    </div>
                <?php endif; ?>

                <div style="margin-top:18px; display:flex; gap:20px; flex-wrap:wrap;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="featured" value="1" <?= !empty($item['featured']) ? 'checked' : '' ?>>
                        <span>Marcar como destacada</span>
                    </label>

                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="is_active" value="1" <?= !isset($item['is_active']) || !empty($item['is_active']) ? 'checked' : '' ?>>
                        <span>Activa</span>
                    </label>
                </div>

                <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary"><?= $item ? 'Actualizar noticia' : 'Guardar noticia' ?></button>
                    <a href="/feflas_system_final/admin/noticias.php" class="btn btn-outline">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>