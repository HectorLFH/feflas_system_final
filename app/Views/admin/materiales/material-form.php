<?php /* admin/material-form.php - formulario premium materiales */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_material_item($id) : null;

$pageTitle = $item ? 'Editar material' : 'Nuevo material';

if (is_post()) {
    $uploadedImage = upload_file('image_file', 'assets/uploads/materials');

    save_material_item([
        'id' => $_POST['id'] ?? 0,
        'name' => $_POST['name'] ?? '',
        'category' => $_POST['category'] ?? '',
        'description' => $_POST['description'] ?? '',
        'quantity_total' => $_POST['quantity_total'] ?? 1,
        'quantity_available' => $_POST['quantity_available'] ?? 1,
        'requires_approval' => $_POST['requires_approval'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
    ], $uploadedImage);

    flash('success', $id ? 'Material actualizado correctamente.' : 'Material creado correctamente.');
    redirect_to('/feflas_system_final/admin/materiales.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar material' : 'Nuevo material' ?></h1>
            <p>Gestiona disponibilidad, imagen y configuración de reserva.</p>
        </div>

        <div class="card" style="padding:24px; max-width:980px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Nombre
                        <input class="input" type="text" name="name" value="<?= e($item['name'] ?? '') ?>" required>
                    </label>

                    <label>Categoría
                        <input class="input" type="text" name="category" value="<?= e($item['category'] ?? '') ?>" placeholder="Ej. Proyectores, Laptops, Laboratorio">
                    </label>
                </div>

                <label>Descripción
                    <textarea class="input" name="description" rows="6"><?= e($item['description'] ?? '') ?></textarea>
                </label>

                <div class="form-grid">
                    <label>Cantidad total
                        <input class="input" type="number" name="quantity_total" value="<?= (int)($item['quantity_total'] ?? 1) ?>">
                    </label>

                    <label>Cantidad disponible
                        <input class="input" type="number" name="quantity_available" value="<?= (int)($item['quantity_available'] ?? 1) ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Orden
                        <input class="input" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
                    </label>

                    <label>Imagen
                        <input class="input" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                    </label>
                </div>

                <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:16px;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="requires_approval" value="1" <?= !isset($item['requires_approval']) || !empty($item['requires_approval']) ? 'checked' : '' ?>>
                        <span>Requiere aprobación</span>
                    </label>

                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="is_active" value="1" <?= !isset($item['is_active']) || !empty($item['is_active']) ? 'checked' : '' ?>>
                        <span>Activo</span>
                    </label>
                </div>

                <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar material' : 'Guardar material' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/materiales.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>