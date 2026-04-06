<?php /* admin/descargas.php - CRUD premium descargas */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar descargas';
$items = admin_all_downloads();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Centro de Descargas</h1>
                <p>Gestiona documentos, formularios, manuales y recursos institucionales.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/descarga-form.php">Nuevo recurso</a>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="card" style="padding:0;overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Título</th>
                            <th>Categoría</th>
                            <th>Archivo / URL</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($item['title']) ?></strong>
                                        <?php if (!empty($item['featured'])): ?>
                                            <div style="margin-top:6px;"><span class="badge yellow">Destacado</span></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($item['category']) ?></td>
                                    <td><?= e($item['file_path'] ?: $item['external_url']) ?></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge green">Activo</span>
                                        <?php else: ?>
                                            <span class="badge red">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a class="btn btn-outline small" href="/feflas_system_final/admin/descarga-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                        <a class="btn btn-yellow small" href="/feflas_system_final/admin/descarga-delete.php?id=<?= (int)$item['id'] ?>" data-confirm="¿Eliminar recurso?">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="5">No hay recursos todavía.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>