<?php /* admin/carnet-form.php - formulario premium carnet */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_card_item($id) : null;

$pageTitle = $item ? 'Editar carnet' : 'Nuevo carnet';

if (is_post()) {
    $uploadedPhoto = upload_file('photo_file', 'assets/uploads/carnets');

    save_card_item([
        'id' => $_POST['id'] ?? 0,
        'full_name' => $_POST['full_name'] ?? '',
        'role_name' => $_POST['role_name'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'email' => $_POST['email'] ?? '',
        'qr_text' => $_POST['qr_text'] ?? '',
        'member_type' => $_POST['member_type'] ?? '',
        'card_code' => $_POST['card_code'] ?? '',
        'issue_date' => $_POST['issue_date'] ?? '',
        'expires_at' => $_POST['expires_at'] ?? '',
        'is_active' => $_POST['is_active'] ?? 0,
    ], $uploadedPhoto);

    flash('success', $id ? 'Carnet actualizado correctamente.' : 'Carnet creado correctamente.');
    redirect_to('/feflas_system_final/admin/carnets.php');
}

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar carnet' : 'Nuevo carnet' ?></h1>
            <p>Diseño institucional premium para miembros FEFLAS.</p>
        </div>

        <div class="card" style="padding:24px;max-width:980px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Nombre completo
                        <input class="input" type="text" name="full_name" value="<?= e($item['full_name'] ?? '') ?>" required>
                    </label>

                    <label>Cargo
                        <input class="input" type="text" name="role_name" value="<?= e($item['role_name'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Teléfono
                        <input class="input" type="text" name="phone" value="<?= e($item['phone'] ?? '') ?>">
                    </label>

                    <label>Correo
                        <input class="input" type="email" name="email" value="<?= e($item['email'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Tipo de miembro
                        <input class="input" type="text" name="member_type" value="<?= e($item['member_type'] ?? '') ?>" placeholder="Ej. Coordinador, Directiva, Miembro">
                    </label>

                    <label>Código de carnet
                        <input class="input" type="text" name="card_code" value="<?= e($item['card_code'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Fecha de emisión
                        <input class="input" type="date" name="issue_date" value="<?= e($item['issue_date'] ?? '') ?>">
                    </label>

                    <label>Fecha de vencimiento
                        <input class="input" type="date" name="expires_at" value="<?= e($item['expires_at'] ?? '') ?>">
                    </label>
                </div>

                <label>Texto para QR
                    <textarea class="input" name="qr_text" rows="4"><?= e($item['qr_text'] ?? '') ?></textarea>
                </label>

                <label>Foto
                    <input class="input" type="file" name="photo_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </label>

                <?php if (!empty($item['photo_path'])): ?>
                    <div style="margin-top:12px;">
                        <strong>Foto actual</strong><br>
                        <img src="/feflas_system_final/<?= e($item['photo_path']) ?>" alt="<?= e($item['full_name'] ?? '') ?>" style="margin-top:10px;max-width:180px;border-radius:16px;">
                    </div>
                <?php endif; ?>

                <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:16px;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="is_active" value="1" <?= !isset($item['is_active']) || !empty($item['is_active']) ? 'checked' : '' ?>>
                        <span>Activo</span>
                    </label>
                </div>

                <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;">
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar carnet' : 'Guardar carnet' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/carnets.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1><?= $item ? 'Editar carnet' : 'Nuevo carnet' ?></h1>
            <p>Diseño institucional premium para miembros FEFLAS.</p>
        </div>

        <div class="card" style="padding:24px;max-width:980px;">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= (int)($item['id'] ?? 0) ?>">

                <div class="form-grid">
                    <label>Nombre completo
                        <input class="input" type="text" name="full_name" value="<?= e($item['full_name'] ?? '') ?>" required>
                    </label>

                    <label>Cargo
                        <input class="input" type="text" name="role_name" value="<?= e($item['role_name'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Teléfono
                        <input class="input" type="text" name="phone" value="<?= e($item['phone'] ?? '') ?>">
                    </label>

                    <label>Correo
                        <input class="input" type="email" name="email" value="<?= e($item['email'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Tipo de miembro
                        <input class="input" type="text" name="member_type" value="<?= e($item['member_type'] ?? '') ?>" placeholder="Ej. Coordinador, Directiva, Miembro">
                    </label>

                    <label>Código de carnet
                        <input class="input" type="text" name="card_code" value="<?= e($item['card_code'] ?? '') ?>">
                    </label>
                </div>

                <div class="form-grid">
                    <label>Fecha de emisión
                        <input class="input" type="date" name="issue_date" value="<?= e($item['issue_date'] ?? '') ?>">
                    </label>

                    <label>Fecha de vencimiento
                        <input class="input" type="date" name="expires_at" value="<?= e($item['expires_at'] ?? '') ?>">
                    </label>
                </div>

                <label>Texto para QR
                    <textarea class="input" name="qr_text" rows="4"><?= e($item['qr_text'] ?? '') ?></textarea>
                </label>

                <label>Foto
                    <input class="input" type="file" name="photo_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                </label>

                <?php if (!empty($item['photo_path'])): ?>
                    <div style="margin-top:12px;">
                        <strong>Foto actual</strong><br>
                        <img src="/feflas_system_final/<?= e($item['photo_path']) ?>" alt="<?= e($item['full_name'] ?? '') ?>" style="margin-top:10px;max-width:180px;border-radius:16px;">
                    </div>
                <?php endif; ?>

                <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:16px;">
                    <label style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" name="is_active" value="1" <?= !isset($item['is_active']) || !empty($item['is_active']) ? 'checked' : '' ?>>
                        <span>Activo</span>
                    </label>
                </div>

                <div style="margin-top:24px;display:flex;gap:12px;flex-wrap:wrap;">
                    <button class="btn btn-primary" type="submit"><?= $item ? 'Actualizar carnet' : 'Guardar carnet' ?></button>
                    <a class="btn btn-outline" href="/feflas_system_final/admin/carnets.php">Volver</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>