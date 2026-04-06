<?php /* admin/red-social.php - CRUD premium red social */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar red social';
$items = admin_all_social_posts();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Red Social FEFLAS</h1>
                <p>Gestiona publicaciones, campañas, videos, enlaces y contenido institucional.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/red-social-form.php">Nueva publicación</a>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="card" style="padding:0;overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Título</th>
                            <th>Categoría</th>
                            <th>Plataforma</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($item['image_path'])): ?>
                                            <img src="/feflas_system_final/<?= e($item['image_path']) ?>" alt="<?= e($item['title']) ?>" style="width:80px;height:60px;object-fit:cover;border-radius:12px;">
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= e($item['title']) ?></strong>
                                        <?php if (!empty($item['featured'])): ?>
                                            <div style="margin-top:6px;"><span class="badge yellow">Destacado</span></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($item['category']) ?></td>
                                    <td><?= e($item['social_platform'] ?: 'FEFLAS') ?></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge green">Activo</span>
                                        <?php else: ?>
                                            <span class="badge red">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a class="btn btn-outline small" href="/feflas_system_final/admin/red-social-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                        <a class="btn btn-yellow small" href="/feflas_system_final/admin/red-social-delete.php?id=<?= (int)$item['id'] ?>" data-confirm="¿Eliminar publicación?">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No hay publicaciones todavía.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>