<?php /* admin/carnets.php - CRUD premium carnets */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar carnets';
$items = admin_all_cards();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Carnets Digitales FEFLAS</h1>
                <p>Gestiona carnets institucionales, QR, datos de miembros y diseño visual.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/carnet-form.php">Nuevo carnet</a>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="card" style="padding:0;overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nombre</th>
                            <th>Cargo</th>
                            <th>Código</th>
                            <th>Tipo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="/feflas_system_final/<?= e($item['photo_path'] ?: 'assets/img/default-user.jpg') ?>" alt="<?= e($item['full_name']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:12px;">
                                    </td>
                                    <td><?= e($item['full_name']) ?></td>
                                    <td><?= e($item['role_name']) ?></td>
                                    <td><?= e($item['card_code']) ?></td>
                                    <td><?= e($item['member_type']) ?></td>
                                    <td class="actions">
                                        <a class="btn btn-primary small" href="/feflas_system_final/carnet.php?id=<?= (int)$item['id'] ?>" target="_blank">Ver</a>
                                        <a class="btn btn-outline small" href="/feflas_system_final/admin/carnet-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                        <a class="btn btn-yellow small" href="/feflas_system_final/admin/carnet-delete.php?id=<?= (int)$item['id'] ?>" data-confirm="¿Eliminar carnet?">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No hay carnets registrados todavía.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>