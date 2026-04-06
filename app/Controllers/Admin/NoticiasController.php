<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar noticias';
$items = admin_all_news();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Administrar noticias</h1>
                <p>Gestiona noticias, categorías, imágenes, estado y prioridad de publicación.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/noticia-form.php">Nueva noticia</a>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="card" style="padding:14px 18px; margin-bottom:18px; border-left:4px solid #22c55e;">
                <?= e($msg) ?>
            </div>
        <?php endif; ?>

        <div class="card" style="padding:0; overflow:hidden;">
            <div style="overflow:auto;">
                <table class="table" style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th style="padding:14px; text-align:left;">Imagen</th>
                            <th style="padding:14px; text-align:left;">Título</th>
                            <th style="padding:14px; text-align:left;">Categoría</th>
                            <th style="padding:14px; text-align:left;">Fecha</th>
                            <th style="padding:14px; text-align:left;">Orden</th>
                            <th style="padding:14px; text-align:left;">Estado</th>
                            <th style="padding:14px; text-align:left;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr style="border-top:1px solid #e5e7eb;">
                                    <td style="padding:14px;">
                                        <img
                                            src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>"
                                            alt="<?= e($item['title']) ?>"
                                            style="width:70px;height:54px;border-radius:12px;object-fit:cover;">
                                    </td>
                                    <td style="padding:14px;">
                                        <strong><?= e($item['title']) ?></strong>
                                        <?php if (!empty($item['featured'])): ?>
                                            <div style="margin-top:6px;">
                                                <span style="display:inline-block;padding:6px 10px;border-radius:999px;background:#fef3c7;color:#92400e;font-weight:700;font-size:12px;">Destacada</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding:14px;"><?= e($item['category']) ?></td>
                                    <td style="padding:14px;"><?= e($item['created_at']) ?></td>
                                    <td style="padding:14px;"><?= (int)$item['sort_order'] ?></td>
                                    <td style="padding:14px;">
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span style="display:inline-block;padding:6px 10px;border-radius:999px;background:#dcfce7;color:#166534;font-weight:700;">Activa</span>
                                        <?php else: ?>
                                            <span style="display:inline-block;padding:6px 10px;border-radius:999px;background:#fee2e2;color:#991b1b;font-weight:700;">Inactiva</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding:14px;">
                                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                            <a class="btn btn-outline small" href="/feflas_system_final/admin/noticia-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                            <a class="btn btn-yellow small"
                                               href="/feflas_system_final/admin/noticia-delete.php?id=<?= (int)$item['id'] ?>"
                                               data-confirm="¿Seguro que deseas eliminar esta noticia?">
                                               Eliminar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="padding:18px;">No hay noticias registradas todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>