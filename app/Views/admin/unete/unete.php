<?php /* admin/unete.php - gestion premium de afiliaciones */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

if (is_post()) {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        update_join_request_status(
            $id,
            $_POST['status'] ?? 'Pendiente',
            $_POST['admin_notes'] ?? ''
        );

        flash('success', 'Solicitud actualizada correctamente.');
        redirect_to('/feflas_system_final/admin/unete.php');
    }
}

$pageTitle = 'Solicitudes de afiliación';
$items = admin_all_join_requests();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Solicitudes de afiliación</h1>
            <p>Gestiona nuevas incorporaciones a FEFLAS.</p>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="card" style="padding:0; overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Facultad</th>
                            <th>Estado</th>
                            <th>Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($item['photo_path'])): ?>
                                            <img src="/feflas_system_final/<?= e($item['photo_path']) ?>" alt="<?= e($item['full_name']) ?>" style="width:70px;height:70px;object-fit:cover;border-radius:12px;">
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($item['full_name']) ?></td>
                                    <td><?= e($item['category']) ?></td>
                                    <td><?= e($item['faculty']) ?></td>
                                    <td><span class="badge blue"><?= e($item['status']) ?></span></td>
                                    <td>
                                        <details>
                                            <summary style="cursor:pointer;font-weight:700;">Abrir</summary>

                                            <div style="margin-top:14px;display:grid;gap:10px;">
                                                <div><strong>Correo:</strong> <?= e($item['email']) ?></div>
                                                <div><strong>Teléfono:</strong> <?= e($item['phone']) ?></div>
                                                <div><strong>Documento:</strong> <?= e($item['identity_number']) ?></div>
                                                <div><strong>Carrera:</strong> <?= e($item['degree_program']) ?></div>
                                                <div><strong>Motivación:</strong><br><?= nl2br(e($item['motivation'])) ?></div>

                                                <form method="POST" class="card" style="padding:16px;">
                                                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">

                                                    <div class="form-grid">
                                                        <label>Estado
                                                            <select name="status">
                                                                <option value="Pendiente" <?= $item['status']==='Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                                                <option value="Aprobada" <?= $item['status']==='Aprobada' ? 'selected' : '' ?>>Aprobada</option>
                                                                <option value="Rechazada" <?= $item['status']==='Rechazada' ? 'selected' : '' ?>>Rechazada</option>
                                                                <option value="En revisión" <?= $item['status']==='En revisión' ? 'selected' : '' ?>>En revisión</option>
                                                            </select>
                                                        </label>
                                                    </div>

                                                    <label>Notas administrativas
                                                        <textarea class="input" name="admin_notes" rows="5"><?= e($item['admin_notes']) ?></textarea>
                                                    </label>

                                                    <div style="margin-top:14px;">
                                                        <button class="btn btn-primary" type="submit">Guardar seguimiento</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </details>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No hay solicitudes registradas todavía.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>