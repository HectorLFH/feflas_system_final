<?php /* admin/evento-form.php - formulario premium de eventos */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_event_item($id) : null;

$pageTitle = $item ? 'Editar evento' : 'Nuevo evento';

if (is_post()) {
    $uploadedImage = upload_file('image_file', 'assets/uploads/events');

    save_event_item([
        'id' => $_POST['id'] ?? 0,
        'title' => $_POST['title'] ?? '',
        'type' => $_POST['type'] ?? '',
        'location' => $_POST['location'] ?? '',
        'start_date' => $_POST['start_date'] ?? '',
        'end_date' => $_POST['end_date'] ?? '',
        'excerpt' => $_POST['excerpt'] ?? '',
        'description' => $_POST['description'] ?? '',
        'status' => $_POST['status'] ?? 'Próximo',
        'featured' => $_POST['featured'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
        'registration_url' => $_POST['registration_url'] ?? '',
        'speaker' => $_POST['speaker'] ?? '',
    ], $uploadedImage);

    flash('success', $id ? 'Evento actualizado correctamente.' : 'Evento creado correctamente.');
    redirect_to('/feflas_system_final/admin/eventos.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar evento' : 'Nuevo evento' ?></h1>
            <p>Gestión premium de actividades FEFLAS.</p>
        </div>

        <div class="card" style="padding:24px; max-width:1000px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Título
                        <input class="input" type="text" name="title" value="<?= e($item['title'] ?? '') ?>" required>
                    </label>

                    <label>Tipo
                        <input class="input" type="text" name="type" value="<?= e($item['type'] ?? '') ?>" placeholder="Ej. Asamblea, Conferencia, Debate">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Ubicación
                        <input class="input" type="text" name="location" value="<?= e($item['location'] ?? '') ?>">
                    </label>

                    <label>Expositor / Responsable
                        <input class="input" type="text" name="speaker" value="<?= e($item['speaker'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Fecha de inicio
                        <input class="input" type="date" name="start_date" value="<?= e($item['start_date'] ?? '') ?>" required>
                    </label>

                    <label>Fecha de fin
                        <input class="input" type="date" name="end_date" value="<?= e($item['end_date'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Estado
                        <select name="status">
                            <option value="Próximo" <?= (($item['status'] ?? '') === 'Próximo') ? 'selected' : '' ?>>Próximo</option>
                            <option value="Confirmado" <?= (($item['status'] ?? '') === 'Confirmado') ? 'selected' : '' ?>>Confirmado</option>
                            <option value="Finalizado" <?= (($item['status'] ?? '') === 'Finalizado') ? 'selected' : '' ?>>Finalizado</option>
                        </select>
                    </label>

                    <label>Orden
                        <input class="input" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
                    </label>
                </div>

                <label>Extracto
                    <textarea class="input" name="excerpt" rows="4"><?= e($item['excerpt'] ?? '') ?></textarea>
                </label>

                <label>Descripción completa
                    <textarea class="input" name="description" rows="10"><?= e($item['description'] ?? '') ?></textarea>
                </label>

                <label>URL de inscripción
                    <input class="input" type="url" name="registration_url" value="<?= e($item['registration_url'] ?? '') ?>" placeholder="https://...">
                </label>

                <label>Imagen del evento
                    <input class="input" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </label>

                <?php if (!empty($item['image_path'])): ?>
                    <div style="margin-top:12px;">
                        <strong>Imagen actual</strong><br>
                        <img src="/feflas_system_final/<?= e($item['image_path']) ?>" alt="<?= e($item['title'] ?? '') ?>" style="margin-top:10px;max-width:240px;border-radius:16px;">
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
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar evento' : 'Guardar evento' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/eventos.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>