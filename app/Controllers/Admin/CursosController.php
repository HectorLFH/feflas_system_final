<?php /* admin/cursos-online.php - CRUD premium de cursos online */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$pageTitle = 'Administrar cursos online';
$items = admin_all_online_courses();

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <div>
                <h1>Plataforma de Cursos Online FEFLAS</h1>
                <p>Gestiona cursos en vivo, grabados, materiales descargables y estructura académica.</p>
            </div>
            <a class="btn btn-primary" href="/feflas_system_final/admin/curso-form.php">Nuevo curso</a>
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
                            <th>Curso</th>
                            <th>Categoría</th>
                            <th>Instructor</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($items): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="/feflas_system_final/<?= e($item['cover_image'] ?: 'assets/img/1.jpeg') ?>"
                                             alt="<?= e($item['title']) ?>"
                                             style="width:90px;height:60px;object-fit:cover;border-radius:12px;">
                                    </td>
                                    <td>
                                        <strong><?= e($item['title']) ?></strong>
                                        <?php if (!empty($item['featured'])): ?>
                                            <div style="margin-top:6px;"><span class="badge yellow">Destacado</span></div>
                                        <?php endif; ?>
                                        <?php if (!empty($item['is_live'])): ?>
                                            <div style="margin-top:6px;"><span class="badge red">EN VIVO</span></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($item['category']) ?></td>
                                    <td><?= e($item['instructor_name']) ?></td>
                                    <td>
                                        <?php if (!empty($item['is_active'])): ?>
                                            <span class="badge green"><?= e($item['status']) ?></span>
                                        <?php else: ?>
                                            <span class="badge red">Inactivo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="actions">
                                        <a class="btn btn-outline small" href="/feflas_system_final/admin/curso-form.php?id=<?= (int)$item['id'] ?>">Editar</a>
                                        <a class="btn btn-primary small" href="/feflas_system_final/admin/curso-lecciones.php?course_id=<?= (int)$item['id'] ?>">Lecciones</a>
                                        <a class="btn btn-green small" href="/feflas_system_final/admin/curso-materiales.php?course_id=<?= (int)$item['id'] ?>">Materiales</a>
                                        <a class="btn btn-yellow small" href="/feflas_system_final/admin/curso-delete.php?id=<?= (int)$item['id'] ?>" data-confirm="¿Eliminar curso?">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No hay cursos registrados todavía.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>