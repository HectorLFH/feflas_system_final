<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$member = $id ? get_board_member($id) : null;

$pageTitle = $member ? 'Editar miembro de directiva' : 'Nuevo miembro de directiva';

if (is_post()) {
    $uploadedPhoto = upload_file('photo_file', 'assets/uploads/directiva');

    save_board_member([
        'id' => $_POST['id'] ?? 0,
        'name' => $_POST['name'] ?? '',
        'role' => $_POST['role'] ?? '',
        'faculty' => $_POST['faculty'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'email' => $_POST['email'] ?? '',
        'category' => $_POST['category'] ?? '',
        'bio' => $_POST['bio'] ?? '',
        'facebook_url' => $_POST['facebook_url'] ?? '',
        'instagram_url' => $_POST['instagram_url'] ?? '',
        'whatsapp' => $_POST['whatsapp'] ?? '',
        'sort_order' => $_POST['sort_order'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'national' => $_POST['national'] ?? 0,
    ], $uploadedPhoto);

    flash('success', $id ? 'Miembro actualizado correctamente.' : 'Miembro creado correctamente.');
    redirect_to('/feflas_system_final/admin/directiva.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $member ? 'Editar miembro' : 'Nuevo miembro de directiva' ?></h1>
            <p>Completa la información institucional del miembro.</p>
        </div>

        <div class="card" style="padding:24px; max-width:980px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($member['id'] ?? 0) ?>">

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                    <div>
                        <label><strong>Nombre</strong></label>
                        <input class="input" type="text" name="name" value="<?= e($member['name'] ?? '') ?>" required>
                    </div>

                    <div>
                        <label><strong>Cargo</strong></label>
                        <input class="input" type="text" name="role" value="<?= e($member['role'] ?? '') ?>" required>
                    </div>

                    <div>
                        <label><strong>Categoría</strong></label>
                        <input class="input" type="text" name="category" value="<?= e($member['category'] ?? '') ?>" placeholder="Ej. Directiva Nacional">
                    </div>

                    <div>
                        <label><strong>Orden</strong></label>
                        <input class="input" type="number" name="sort_order" value="<?= (int)($member['sort_order'] ?? 0) ?>">
                    </div>

                    <div>
                        <label><strong>Facultad</strong></label>
                        <input class="input" type="text" name="faculty" value="<?= e($member['faculty'] ?? '') ?>">
                    </div>

                    <div>
                        <label><strong>Teléfono</strong></label>
                        <input class="input" type="text" name="phone" value="<?= e($member['phone'] ?? '') ?>">
                    </div>

                    <div>
                        <label><strong>Correo</strong></label>
                        <input class="input" type="email" name="email" value="<?= e($member['email'] ?? '') ?>">
                    </div>

                    <div>
                        <label><strong>WhatsApp</strong></label>
                        <input class="input" type="text" name="whatsapp" value="<?= e($member['whatsapp'] ?? '') ?>" placeholder="Ej. 18299999999">
                    </div>

                    <div>
                        <label><strong>Facebook</strong></label>
                        <input class="input" type="url" name="facebook_url" value="<?= e($member['facebook_url'] ?? '') ?>">
                    </div>

                    <div>
                        <label><strong>Instagram</strong></label>
                        <input class="input" type="url" name="instagram_url" value="<?= e($member['instagram_url'] ?? '') ?>">
                    </div>

                    <div style="grid-column:1 / -1;">
                        <label><strong>Subir foto</strong></label>
                        <input class="input" type="file" name="photo_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                    </div>
                </div>

                <div style="margin-top:18px;">
                    <label><strong>Biografía / descripción</strong></label>
                    <textarea class="input" name="bio" rows="6"><?= e($member['bio'] ?? '') ?></textarea>
                </div>

                <?php if (!empty($member['photo_path'])): ?>
                    <div style="margin-top:18px;">
                        <strong>Foto actual</strong><br>
                        <img src="/feflas_system_final/<?= e($member['photo_path']) ?>" alt="<?= e($member['name'] ?? '') ?>" style="margin-top:10px;max-width:220px;border-radius:16px;">
                    </div>
                <?php endif; ?>

                <div style="margin-top:18px; display:flex; gap:20px; flex-wrap:wrap;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="is_active" value="1" <?= !isset($member['is_active']) || !empty($member['is_active']) ? 'checked' : '' ?>>
                        <span>Activo</span>
                    </label>

                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="national" value="1" <?= !empty($member['national']) ? 'checked' : '' ?>>
                        <span>Directiva nacional</span>
                    </label>
                </div>

                <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary"><?= $member ? 'Actualizar miembro' : 'Guardar miembro' ?></button>
                    <a href="/feflas_system_final/admin/directiva.php" class="btn btn-outline">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
