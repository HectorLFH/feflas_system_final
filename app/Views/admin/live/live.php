<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Panel de transmisión en vivo';

if (is_post()) {
    $live = live_settings();
    $coverImage = $live['cover_image'] ?? 'assets/img/1.jpeg';

    $uploadedImage = upload_file('cover_image_file', 'assets/uploads/live');
    if ($uploadedImage) {
        $coverImage = $uploadedImage;
    } elseif (!empty($_POST['cover_image'])) {
        $coverImage = trim($_POST['cover_image']);
    }

    update_live_settings([
        'title' => $_POST['title'] ?? '',
        'platform' => $_POST['platform'] ?? 'youtube',
        'stream_id' => $_POST['stream_id'] ?? '',
        'is_live' => $_POST['is_live'] ?? 0,
        'description' => $_POST['description'] ?? '',
        'next_live_text' => $_POST['next_live_text'] ?? '',
        'scheduled_at' => $_POST['scheduled_at'] ?? '',
        'cover_image' => $coverImage,
    ]);

    flash('success', 'Configuración de transmisión actualizada correctamente.');
    redirect_to('/feflas_system_final/admin/live.php');
}

$live = live_settings();
$history = live_history_all(10);

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Panel de transmisión en vivo</h1>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="card" style="padding:14px 18px; margin-bottom:18px; border-left:4px solid #22c55e;">
                <?= e($msg) ?>
            </div>
        <?php endif; ?>

        <div class="card" style="padding:24px; max-width:950px; margin-bottom:24px;">
            <form method="POST" enctype="multipart/form-data">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                    <div>
                        <label><strong>Título de la transmisión</strong></label>
                        <input type="text" name="title" value="<?= e($live['title'] ?? '') ?>" class="input">
                    </div>

                    <div>
                        <label><strong>Plataforma</strong></label>
                        <select name="platform" class="input">
                            <option value="youtube" <?= (($live['platform'] ?? '') === 'youtube') ? 'selected' : '' ?>>YouTube</option>
                            <option value="facebook" <?= (($live['platform'] ?? '') === 'facebook') ? 'selected' : '' ?>>Facebook</option>
                        </select>
                    </div>

                    <div>
                        <label><strong>ID del video / live</strong></label>
                        <input type="text" name="stream_id" value="<?= e($live['stream_id'] ?? '') ?>" class="input">
                    </div>

                    <div>
                        <label><strong>Programado para</strong></label>
                        <input type="datetime-local" name="scheduled_at"
                               value="<?= !empty($live['scheduled_at']) ? e(date('Y-m-d\TH:i', strtotime($live['scheduled_at']))) : '' ?>"
                               class="input">
                    </div>
                </div>

                <div style="margin-top:18px;">
                    <label><strong>Descripción</strong></label>
                    <textarea name="description" rows="4" class="input"><?= e($live['description'] ?? '') ?></textarea>
                </div>

                <div style="margin-top:18px;">
                    <label><strong>Próximo en vivo</strong></label>
                    <input type="text" name="next_live_text" value="<?= e($live['next_live_text'] ?? '') ?>" class="input">
                </div>

                <div style="margin-top:18px;">
                    <label><strong>Ruta manual de portada</strong></label>
                    <input type="text" name="cover_image" value="<?= e($live['cover_image'] ?? 'assets/img/1.jpeg') ?>" class="input">
                </div>

                <div style="margin-top:18px;">
                    <label><strong>Subir miniatura</strong></label>
                    <input type="file" name="cover_image_file" class="input" accept=".jpg,.jpeg,.png,.webp,.gif">
                </div>

                <?php if (!empty($live['cover_image'])): ?>
                    <div style="margin-top:18px;">
                        <strong>Miniatura actual</strong><br>
                        <img src="/feflas_system_final/<?= e($live['cover_image']) ?>" alt="Miniatura actual" style="margin-top:10px;max-width:260px;border-radius:14px;">
                    </div>
                <?php endif; ?>

                <div style="margin-top:18px; display:flex; align-items:center; gap:10px;">
                    <input type="checkbox" id="is_live" name="is_live" value="1" <?= !empty($live['is_live']) ? 'checked' : '' ?>>
                    <label for="is_live"><strong>Transmitiendo ahora</strong></label>
                </div>

                <div style="margin-top:18px;">
                    <strong>Vistas acumuladas:</strong> <?= (int)($live['views_count'] ?? 0) ?>
                </div>

                <div style="margin-top:24px; display:flex; gap:12px; flex-wrap:wrap;">
                    <button type="submit" class="btn btn-primary">Guardar configuración</button>
                    <a href="/feflas_system_final/transmision.php" target="_blank" class="btn btn-outline">Ver página pública</a>
                </div>
            </form>
        </div>

        <div class="card" style="padding:24px;">
            <h2 style="margin-bottom:16px;">Historial de transmisiones</h2>

            <?php if ($history): ?>
                <div style="display:grid; gap:16px;">
                    <?php foreach ($history as $item): ?>
                        <div style="display:grid; grid-template-columns:120px 1fr; gap:16px; align-items:center; border:1px solid #e5e7eb; border-radius:16px; padding:14px;">
                            <img src="/feflas_system_final/<?= e($item['cover_image'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>" style="width:120px;height:78px;object-fit:cover;border-radius:12px;">
                            <div>
                                <h3 style="margin:0 0 8px 0;"><?= e($item['title']) ?></h3>
                                <p style="margin:0 0 6px 0;"><strong>Plataforma:</strong> <?= e(ucfirst($item['platform'])) ?></p>
                                <p style="margin:0 0 6px 0;"><strong>Finalizó:</strong> <?= e($item['ended_at'] ?? $item['created_at']) ?></p>
                                <p style="margin:0; color:#4b5563;"><?= e($item['description'] ?? '') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No hay transmisiones guardadas en el historial todavía.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>