/<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar periódico';
$items = admin_all_newspaper_posts();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Administrar Periódico FEFLAS</h1>
                <p>Gestiona artículos, editoriales, comunicados y especiales del periódico institucional.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/periodico-form.php">Nuevo artículo</a>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="card" style="padding:14px 18px; margin-bottom:18px; border-left:4px solid #22c55e;">
                <?= e($msg) ?>
            </div>
        <?php endif; ?>

        <div class="card" style="padding:0; overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Título</th>
                            <th>Categoría</th>
                            <th>Autor</th>
                            <th>Vistas</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/banner.jpg') ?>"
                                             alt="<?= e($item['title']) ?>"
                                             style="width:78px;height:58px;object-fit:cover;border-radius:12px;">
                                    </td>
                                    <td>
                                        <strong><?= e($item['title']) ?></strong>
                                        <?php if (!empty($item['featured'])): ?>
                                            <div style="margin-top:6px;">
                                                <span class="badge yellow">Destacado</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($item['category'] ?? '') ?></td>
                                    <td><?= e($item['author_name'] ?? '') ?></td>
                                    <td><?= (int)($item['views_count'] ?? 0) ?></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge green">Activo</span>
                                        <?php else: ?>
                                            <span class="badge red">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a class="btn btn-outline small" href="/feflas_system_final/admin/periodico-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                        <a class="btn btn-yellow small"
                                           href="/feflas_system_final/admin/periodico-delete.php?id=<?= (int)$item['id'] ?>"
                                           data-confirm="¿Eliminar este artículo del periódico?">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">No hay artículos todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>