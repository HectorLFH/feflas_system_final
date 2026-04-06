<?php /* admin/libros.php - CRUD premium de libros */ ?><?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar libros';
$items = admin_all_books();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Administrar Libros FEFLAS</h1>
                <p>Gestiona el catálogo de libros para venta, intercambio y descarga gratuita.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/libro-form.php">Nuevo libro</a>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="card" style="padding:0; overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Portada</th>
                            <th>Título</th>
                            <th>Modo</th>
                            <th>Precio</th>
                            <th>Orden</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>"
                                             alt="<?= e($item['title']) ?>"
                                             style="width:70px;height:90px;object-fit:cover;border-radius:12px;">
                                    </td>
                                    <td>
                                        <strong><?= e($item['title']) ?></strong><br>
                                        <span class="small-text"><?= e($item['author'] ?? '') ?></span>
                                        <?php if (!empty($item['featured'])): ?>
                                            <div style="margin-top:6px;">
                                                <span class="badge yellow">Destacado</span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($item['mode']) ?></td>
                                    <td>
                                        <?php if ((float)$item['price'] > 0): ?>
                                            RD$ <?= number_format((float)$item['price'], 2) ?>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td><?= (int)($item['sort_order'] ?? 0) ?></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge green">Activo</span>
                                        <?php else: ?>
                                            <span class="badge red">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a class="btn btn-outline small" href="/feflas_system_final/admin/libro-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                        <a class="btn btn-yellow small"
                                           href="/feflas_system_final/admin/libro-delete.php?id=<?= (int)$item['id'] ?>"
                                           data-confirm="¿Eliminar este libro?">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">No hay libros registrados todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>