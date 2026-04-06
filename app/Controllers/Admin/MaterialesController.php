<?php /* admin/materiales.php - catalogo premium de materiales */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar materiales';
$items = admin_all_materials_catalog();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Catálogo de materiales</h1>
                <p>Gestiona proyectores, laptops, batas de laboratorio y otros recursos.</p>
            </div>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a class="btn btn-outline" href="/feflas_system_final/admin/reservas-materiales.php">Ver reservas</a>
                <a class="btn btn-primary" href="/feflas_system_final/admin/material-form.php">Nuevo material</a>
            </div>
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
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Total</th>
                            <th>Disponibles</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['name']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:12px;">
                                    </td>
                                    <td><?= e($item['name']) ?></td>
                                    <td><?= e($item['category']) ?></td>
                                    <td><?= (int)$item['quantity_total'] ?></td>
                                    <td><?= (int)$item['quantity_available'] ?></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge green">Activo</span>
                                        <?php else: ?>
                                            <span class="badge red">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a class="btn btn-outline small" href="/feflas_system_final/admin/material-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                        <a class="btn btn-yellow small" href="/feflas_system_final/admin/material-delete.php?id=<?= (int)$item['id'] ?>" data-confirm="¿Eliminar material?">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7">No hay materiales registrados todavía.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>