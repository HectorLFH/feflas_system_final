<?php /* admin/reservas-materiales.php - gestion premium de reservas */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

if (is_post()) {
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    if ($action === 'status' && $id > 0) {
        update_material_reservation_status($id, $_POST['status'] ?? 'Pendiente');
        flash('success', 'Estado actualizado.');
        redirect_to('/feflas_system_final/admin/reservas-materiales.php');
    }

    if ($action === 'delete' && $id > 0) {
        delete_material_reservation($id);
        flash('success', 'Reserva eliminada.');
        redirect_to('/feflas_system_final/admin/reservas-materiales.php');
    }
}

$pageTitle = 'Reservas de materiales';
$reservations = admin_all_material_reservations();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Reservas de materiales</h1>
            <p>Control de solicitudes, horarios y disponibilidad.</p>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="card" style="padding:0; overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Material</th>
                            <th>Solicitante</th>
                            <th>Fecha</th>
                            <th>Horario</th>
                            <th>Cantidad</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($reservations): ?>
                            <?php foreach ($reservations as $r): ?>
                                <tr>
                                    <td><?= e($r['material_name']) ?></td>
                                    <td><?= e($r['requester_name']) ?><br><span class="small-text"><?= e($r['requester_phone']) ?></span></td>
                                    <td><?= e($r['reservation_date']) ?></td>
                                    <td><?= e($r['start_time']) ?> - <?= e($r['end_time']) ?></td>
                                    <td><?= (int)$r['quantity'] ?></td>
                                    <td><span class="badge blue"><?= e($r['status']) ?></span></td>
                                    <td class="actions">
                                        <form method="post">
                                            <input type="hidden" name="action" value="status">
                                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                            <input type="hidden" name="status" value="Aprobada">
                                            <button class="btn btn-green small">Aprobar</button>
                                        </form>

                                        <form method="post">
                                            <input type="hidden" name="action" value="status">
                                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                            <input type="hidden" name="status" value="Entregado">
                                            <button class="btn btn-primary small">Entregado</button>
                                        </form>

                                        <form method="post">
                                            <input type="hidden" name="action" value="status">
                                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                            <input type="hidden" name="status" value="Devuelto">
                                            <button class="btn btn-outline small">Devuelto</button>
                                        </form>

                                        <form method="post">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                            <button class="btn btn-yellow small">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7">No hay reservas registradas todavía.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>