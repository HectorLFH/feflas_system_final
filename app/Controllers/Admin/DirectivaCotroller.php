<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar directiva';
$members = function_exists('admin_all_board_members') ? admin_all_board_members() : q_all("SELECT * FROM board_members ORDER BY is_active DESC, category ASC, national DESC, sort_order ASC, id DESC");

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Administrar directiva</h1>
                <p>Gestiona los miembros, cargos, categorías, fotos y perfiles institucionales.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/directiva-form.php">Nuevo miembro</a>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="card" style="padding:14px 18px; margin-bottom:18px; border-left:4px solid #22c55e;">
                <?= e($msg) ?>
            </div>
        <?php endif; ?>

        <div class="card" style="padding:0; overflow:hidden;">
            <div style="overflow:auto;">
                <table class="table" style="width:100%; border-collapse:collapse;">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th style="padding:14px; text-align:left;">Foto</th>
                            <th style="padding:14px; text-align:left;">Nombre</th>
                            <th style="padding:14px; text-align:left;">Cargo</th>
                            <th style="padding:14px; text-align:left;">Categoría</th>
                            <th style="padding:14px; text-align:left;">Teléfono</th>
                            <th style="padding:14px; text-align:left;">Orden</th>
                            <th style="padding:14px; text-align:left;">Estado</th>
                            <th style="padding:14px; text-align:left;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($members): ?>
                            <?php foreach ($members as $member): ?>
                                <tr style="border-top:1px solid #e5e7eb;">
                                    <td style="padding:14px;">
                                        <img
                                            src="/feflas_system_final/<?= e($member['photo_path'] ?: 'assets/img/default-user.jpg') ?>"
                                            alt="<?= e($member['name']) ?>"
                                            style="width:58px;height:58px;border-radius:14px;object-fit:cover;">
                                    </td>
                                    <td style="padding:14px;">
                                        <strong><?= e($member['name']) ?></strong>
                                        <?php if (!empty($member['email'])): ?><br><small><?= e($member['email']) ?></small><?php endif; ?>
                                    </td>
                                    <td style="padding:14px;"><?= e($member['role']) ?></td>
                                    <td style="padding:14px;"><?= e($member['category'] ?: 'Sin categoría') ?></td>
                                    <td style="padding:14px;"><?= e($member['phone'] ?? '') ?></td>
                                    <td style="padding:14px;"><?= (int)($member['sort_order'] ?? 0) ?></td>
                                    <td style="padding:14px;">
                                        <?php if (!isset($member['is_active']) || !empty($member['is_active'])): ?>
                                            <span style="display:inline-block;padding:6px 10px;border-radius:999px;background:#dcfce7;color:#166534;font-weight:700;">Activo</span>
                                        <?php else: ?>
                                            <span style="display:inline-block;padding:6px 10px;border-radius:999px;background:#fee2e2;color:#991b1b;font-weight:700;">Inactivo</span>
                                        <?php endif; ?>
                                        <?php if (!empty($member['national'])): ?>
                                            <br><small style="color:#1d4f91;font-weight:700;">Nacional</small>
                                        <?php endif; ?>
                                    </td>
                                    <td style="padding:14px;">
                                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                            <a class="btn btn-outline small" href="/feflas_system_final/admin/directiva-form.php?id=<?= (int)$member['id'] ?>">Editar</a>
                                            <a class="btn btn-yellow small"
                                               href="/feflas_system_final/admin/directiva-delete.php?id=<?= (int)$member['id'] ?>"
                                               data-confirm="¿Seguro que deseas eliminar este miembro?">
                                               Eliminar
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="padding:18px;">No hay miembros registrados todavía.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>
