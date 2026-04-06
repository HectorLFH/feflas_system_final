<?php /* admin/denuncias.php - gestion premium de denuncias */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

if (is_post()) {
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        update_complaint_admin($id, [
            'category' => $_POST['category'] ?? '',
            'priority' => $_POST['priority'] ?? '',
            'status' => $_POST['status'] ?? '',
            'admin_notes' => $_POST['admin_notes'] ?? '',
        ]);

        flash('success', 'Denuncia actualizada correctamente.');
        redirect_to('/feflas_system_final/admin/denuncias.php');
    }
}

$pageTitle = 'Administrar denuncias';
$items = admin_all_complaints();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Gestión de denuncias</h1>
            <p>Control, seguimiento y administración institucional de reportes estudiantiles.</p>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="card" style="padding:0;overflow:hidden;">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Asunto</th>
                            <th>Categoría</th>
                            <th>Prioridad</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= e($item['complaint_code']) ?></td>
                                    <td><?= e($item['subject']) ?></td>
                                    <td><?= e($item['category']) ?></td>
                                    <td><?= e($item['priority']) ?></td>
                                    <td><span class="badge blue"><?= e($item['status']) ?></span></td>
                                    <td><?= e($item['created_at']) ?></td>
                                    <td>
                                        <details>
                                            <summary style="cursor:pointer;font-weight:700;">Abrir</summary>
                                            <div style="margin-top:14px;display:grid;gap:10px;">
                                                <div><strong>Nombre:</strong> <?= e($item['is_anonymous'] ? 'Anónimo' : $item['full_name']) ?></div>
                                                <div><strong>Correo:</strong> <?= e($item['email']) ?></div>
                                                <div><strong>Teléfono:</strong> <?= e($item['phone']) ?></div>
                                                <div><strong>Mensaje:</strong><br><?= nl2br(e($item['description'])) ?></div>

                                                <?php if (!empty($item['evidence_path'])): ?>
                                                    <div>
                                                        <a class="btn btn-outline small" href="/feflas_system_final/<?= e($item['evidence_path']) ?>" target="_blank">Ver evidencia</a>
                                                    </div>
                                                <?php endif; ?>

                                                <form method="POST" class="card" style="padding:16px;">
                                                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">

                                                    <div class="form-grid">
                                                        <label>Categoría
                                                            <input class="input" type="text" name="category" value="<?= e($item['category']) ?>">
                                                        </label>

                                                        <label>Prioridad
                                                            <select name="priority">
                                                                <option value="Baja" <?= $item['priority']==='Baja' ? 'selected' : '' ?>>Baja</option>
                                                                <option value="Media" <?= $item['priority']==='Media' ? 'selected' : '' ?>>Media</option>
                                                                <option value="Alta" <?= $item['priority']==='Alta' ? 'selected' : '' ?>>Alta</option>
                                                                <option value="Urgente" <?= $item['priority']==='Urgente' ? 'selected' : '' ?>>Urgente</option>
                                                            </select>
                                                        </label>
                                                    </div>

                                                    <div class="form-grid">
                                                        <label>Estado
                                                            <select name="status">
                                                                <option value="Pendiente" <?= $item['status']==='Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                                                <option value="En revisión" <?= $item['status']==='En revisión' ? 'selected' : '' ?>>En revisión</option>
                                                                <option value="Escalada" <?= $item['status']==='Escalada' ? 'selected' : '' ?>>Escalada</option>
                                                                <option value="Resuelta" <?= $item['status']==='Resuelta' ? 'selected' : '' ?>>Resuelta</option>
                                                                <option value="Archivada" <?= $item['status']==='Archivada' ? 'selected' : '' ?>>Archivada</option>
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
                            <tr><td colspan="7">No hay denuncias registradas todavía.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>