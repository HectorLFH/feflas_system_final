<?php /* admin/red-social-form.php - formulario premium red social */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_social_post($id) : null;

$pageTitle = $item ? 'Editar publicación' : 'Nueva publicación';

if (is_post()) {
    $uploadedImage = upload_file('image_file', 'assets/uploads/social');

    save_social_post([
        'id' => $_POST['id'] ?? 0,
        'title' => $_POST['title'] ?? '',
        'category' => $_POST['category'] ?? '',
        'content' => $_POST['content'] ?? '',
        'video_url' => $_POST['video_url'] ?? '',
        'external_url' => $_POST['external_url'] ?? '',
        'social_platform' => $_POST['social_platform'] ?? '',
        'featured' => $_POST['featured'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
    ], $uploadedImage);

    flash('success', $id ? 'Publicación actualizada correctamente.' : 'Publicación creada correctamente.');
    redirect_to('/feflas_system_final/admin/red-social.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar publicación' : 'Nueva publicación' ?></h1>
            <p>Gestiona el contenido social e institucional de FEFLAS.</p>
        </div>

        <div class="card" style="padding:24px;max-width:980px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Título
                        <input class="input" type="text" name="title" value="<?= e($item['title'] ?? '') ?>" required>
                    </label>

                    <label>Categoría
                        <input class="input" type="text" name="category" value="<?= e($item['category'] ?? '') ?>" placeholder="Ej. Campaña, Comunicado, Live">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Plataforma
                        <input class="input" type="text" name="social_platform" value="<?= e($item['social_platform'] ?? '') ?>" placeholder="Ej. Facebook, Instagram, YouTube">
                    </label>

                    <label>Orden
                        <input class="input" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
                    </label>
                </div>

                <label>Contenido
                    <textarea class="input" name="content" rows="8"><?= e($item['content'] ?? '') ?></textarea>
                </label>

                <div class="form-grid">
                    <label>URL de video
                        <input class="input" type="url" name="video_url" value="<?= e($item['video_url'] ?? '') ?>">
                    </label>

                    <label>URL externa
                        <input class="input" type="url" name="external_url" value="<?= e($item['external_url'] ?? '') ?>">
                    </label>
                </div>

                <label>Imagen
                    <input class="input" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </label>

                <?php if (!empty($item['image_path'])): ?>
                    <div style="margin-top:12px;">
                        <strong>Imagen actual</strong><br>
                        <img src="/feflas_system_final/<?= e($item['image_path']) ?>" alt="<?= e($item['title'] ?? '') ?>" style="margin-top:10px;max-width:220px;border-radius:16px;">
                    </div>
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
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar publicación' : 'Guardar publicación' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/red-social.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>