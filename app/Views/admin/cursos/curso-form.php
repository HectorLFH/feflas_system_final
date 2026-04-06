<?php /* admin/curso-form.php - formulario premium de cursos */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_online_course($id) : null;

$pageTitle = $item ? 'Editar curso' : 'Nuevo curso';

if (is_post()) {
    $uploadedImage = upload_file('cover_file', 'assets/uploads/courses');

    save_online_course([
        'id' => $_POST['id'] ?? 0,
        'title' => $_POST['title'] ?? '',
        'slug' => $_POST['slug'] ?? '',
        'category' => $_POST['category'] ?? '',
        'level' => $_POST['level'] ?? '',
        'instructor_name' => $_POST['instructor_name'] ?? '',
        'short_description' => $_POST['short_description'] ?? '',
        'full_description' => $_POST['full_description'] ?? '',
        'duration_text' => $_POST['duration_text'] ?? '',
        'status' => $_POST['status'] ?? 'Activo',
        'is_live' => $_POST['is_live'] ?? 0,
        'featured' => $_POST['featured'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
    ], $uploadedImage);

    flash('success', $id ? 'Curso actualizado correctamente.' : 'Curso creado correctamente.');
    redirect_to('/feflas_system_final/admin/cursos-online.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar curso online' : 'Nuevo curso online' ?></h1>
            <p>Crea una experiencia académica moderna con clases, materiales y transmisiones.</p>
        </div>

        <div class="card" style="padding:24px; max-width:1000px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Título
                        <input class="input" type="text" name="title" value="<?= e($item['title'] ?? '') ?>" required>
                    </label>

                    <label>Slug
                        <input class="input" type="text" name="slug" value="<?= e($item['slug'] ?? '') ?>" placeholder="Se genera automático si lo dejas vacío">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Categoría
                        <input class="input" type="text" name="category" value="<?= e($item['category'] ?? '') ?>" placeholder="Ej. Contabilidad, Tecnología, Liderazgo">
                    </label>

                    <label>Nivel
                        <input class="input" type="text" name="level" value="<?= e($item['level'] ?? '') ?>" placeholder="Ej. Básico, Intermedio, Avanzado">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Instructor
                        <input class="input" type="text" name="instructor_name" value="<?= e($item['instructor_name'] ?? '') ?>">
                    </label>

                    <label>Duración
                        <input class="input" type="text" name="duration_text" value="<?= e($item['duration_text'] ?? '') ?>" placeholder="Ej. 6 semanas, 12 horas">
                    </label>
                </div>

                <label>Descripción corta
                    <textarea class="input" name="short_description" rows="4"><?= e($item['short_description'] ?? '') ?></textarea>
                </label>

                <label>Descripción completa
                    <textarea class="input" name="full_description" rows="10"><?= e($item['full_description'] ?? '') ?></textarea>
                </label>

                <div class="form-grid">
                    <label>Estado
                        <select name="status">
                            <option value="Activo" <?= (($item['status'] ?? '') === 'Activo') ? 'selected' : '' ?>>Activo</option>
                            <option value="Próximamente" <?= (($item['status'] ?? '') === 'Próximamente') ? 'selected' : '' ?>>Próximamente</option>
                            <option value="Cerrado" <?= (($item['status'] ?? '') === 'Cerrado') ? 'selected' : '' ?>>Cerrado</option>
                        </select>
                    </label>

                    <label>Orden
                        <input class="input" type="number" name="sort_order" value="<?= (int)($item['sort_order'] ?? 0) ?>">
                    </label>
                </div>

                <label>Portada del curso
                    <input class="input" type="file" name="cover_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </label>

                <?php if (!empty($item['cover_image'])): ?>
                    <div style="margin-top:12px;">
                        <strong>Portada actual</strong><br>
                        <img src="/feflas_system_final/<?= e($item['cover_image']) ?>" alt="<?= e($item['title'] ?? '') ?>" style="margin-top:10px;max-width:240px;border-radius:16px;">
                    </div>
                <?php endif; ?>

                <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:16px;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="is_live" value="1" <?= !empty($item['is_live']) ? 'checked' : '' ?>>
                        <span>Curso con sesiones en vivo</span>
                    </label>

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
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar curso' : 'Guardar curso' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/cursos-online.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>