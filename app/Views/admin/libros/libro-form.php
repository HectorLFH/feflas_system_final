<?php /* admin/libro-form.php - formulario premium de libros */ ?><?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_book_item($id) : null;

$pageTitle = $item ? 'Editar libro' : 'Nuevo libro';

if (is_post()) {
    $uploadedImage = upload_file('image_file', 'assets/uploads/books');

    save_book_item([
        'id' => $_POST['id'] ?? 0,
        'title' => $_POST['title'] ?? '',
        'author' => $_POST['author'] ?? '',
        'category' => $_POST['category'] ?? '',
        'price' => $_POST['price'] ?? 0,
        'mode' => $_POST['mode'] ?? 'Venta',
        'description' => $_POST['description'] ?? '',
        'download_url' => $_POST['download_url'] ?? '',
        'contact_url' => $_POST['contact_url'] ?? '',
        'featured' => $_POST['featured'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
    ], $uploadedImage);

    flash('success', $id ? 'Libro actualizado correctamente.' : 'Libro creado correctamente.');
    redirect_to('/feflas_system_final/admin/libros.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar libro' : 'Nuevo libro' ?></h1>
            <p>Gestiona portadas, descripciones, enlaces y disponibilidad del catálogo.</p>
        </div>

        <div class="card" style="padding:24px; max-width:1000px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Título
                        <input class="input" type="text" name="title" value="<?= e($item['title'] ?? '') ?>" required>
                    </label>

                    <label>Autor
                        <input class="input" type="text" name="author" value="<?= e($item['author'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Categoría
                        <input class="input" type="text" name="category" value="<?= e($item['category'] ?? '') ?>" placeholder="Ej. Medicina, Derecho, Historia">
                    </label>

                    <label>Modo
                        <select name="mode">
                            <option value="Venta" <?= (($item['mode'] ?? '') === 'Venta') ? 'selected' : '' ?>>Venta</option>
                            <option value="Intercambio" <?= (($item['mode'] ?? '') === 'Intercambio') ? 'selected' : '' ?>>Intercambio</option>
                            <option value="Gratis" <?= (($item['mode'] ?? '') === 'Gratis') ? 'selected' : '' ?>>Gratis</option>
                        </select>
                    </label>
                </div>

                <div class="form-grid">
                    <label>Precio
                        <input class="input" type="number" step="0.01" name="price" value="<?= e($item['price'] ?? '0') ?>">
                    </label>

                    <label>Orden
                        <input class="input" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
                    </label>
                </div>

                <label>Descripción
                    <textarea class="input" name="description" rows="8"><?= e($item['description'] ?? '') ?></textarea>
                </label>

                <div class="form-grid">
                    <label>URL de descarga
                        <input class="input" type="url" name="download_url" value="<?= e($item['download_url'] ?? '') ?>">
                    </label>

                    <label>URL de contacto
                        <input class="input" type="url" name="contact_url" value="<?= e($item['contact_url'] ?? '') ?>" placeholder="Ej. WhatsApp, formulario o enlace">
                    </label>
                </div>

                <label>Portada del libro
                    <input class="input" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </label>

                <?php if (!empty($item['image_path'])): ?>
                    <div style="margin-top:12px;">
                        <strong>Portada actual</strong><br>
                        <img src="/feflas_system_final/<?= e($item['image_path']) ?>" alt="<?= e($item['title'] ?? '') ?>" style="margin-top:10px;max-width:180px;border-radius:16px;">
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

                <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar libro' : 'Guardar libro' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/libros.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>