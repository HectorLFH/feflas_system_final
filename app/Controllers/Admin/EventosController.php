<?php /* admin/eventos.php - CRUD premium de eventos */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar eventos';
$items = admin_all_events();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Administrar Eventos FEFLAS</h1>
                <p>Gestiona actividades, conferencias, debates, jornadas y encuentros institucionales.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/evento-form.php">Nuevo evento</a>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="card" style="padding:0; overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Orden</th>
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
                                    <td><?= e($item['type']) ?></td>
                                    <td><?= e($item['start_date']) ?></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge green"><?= e($item['status']) ?></span>
                                        <?php else: ?>
                                            <span class="badge red">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= (int)($item['sort_order'] ?? 0) ?></td>
                                    <td class="actions">
                                        <a class="btn btn-outline small" href="/feflas_system_final/admin/evento-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                        <a class="btn btn-yellow small"
                                           href="/feflas_system_final/admin/evento-delete.php?id=<?= (int)$item['id'] ?>"
                                           data-confirm="¿Eliminar este evento?">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">No hay eventos registrados todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
