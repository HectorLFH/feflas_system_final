<?php /* admin/curso-materiales.php - gestion de materiales descargables */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$courseId = isset($_GET['course_id']) ? (int)$_GET['course_id'] : 0;
$course = get_online_course($courseId);

if (!$course) {
    redirect_to('/feflas_system_final/admin/cursos-online.php');
}

if (is_post()) {
    if (($_POST['action'] ?? '') === 'delete' && !empty($_POST['id'])) {
        delete_course_material((int)$_POST['id']);
        flash('success', 'Material eliminado.');
        redirect_to('/feflas_system_final/admin/curso-materiales.php?course_id=' . $courseId);
    }

    $uploadedFile = upload_document_file('material_file', 'docs/cursos');

    save_course_material([
        'id' => $_POST['id'] ?? 0,
        'course_id' => $courseId,
        'title' => $_POST['title'] ?? '',
        'material_type' => $_POST['material_type'] ?? 'pdf',
        'external_url' => $_POST['external_url'] ?? '',
        'description' => $_POST['description'] ?? '',
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
    ], $uploadedFile);

    flash('success', 'Material guardado correctamente.');
    redirect_to('/feflas_system_final/admin/curso-materiales.php?course_id=' . $courseId);
}

$pageTitle = 'Materiales del curso';
$materials = admin_course_materials($courseId);

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
      <div>
        <h1>Materiales · <?= e($course['title']) ?></h1>
        <p>Gestiona PDFs, guías, presentaciones y recursos externos.</p>
      </div>
      <a class="btn btn-outline" href="/feflas_system_final/admin/cursos-online.php">Volver a cursos</a>
    </div>

    <?php if ($msg = flash('success')): ?>
      <div class="alert success"><?= e($msg) ?></div>
    <?php endif; ?>

    <div class="card" style="padding:24px; margin-bottom:20px;">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="0">

        <div class="form-grid">
          <label>Título
            <input class="input" type="text" name="title" required>
          </label>

          <label>Tipo
            <select name="material_type">
              <option value="pdf">PDF</option>
              <option value="guia">Guía</option>
              <option value="presentacion">Presentación</option>
              <option value="enlace">Enlace</option>
            </select>
          </label>
        </div>

        <label>Descripción
          <textarea class="input" name="description" rows="4"></textarea>
        </label>

        <div class="form-grid">
          <label>Subir archivo
            <input class="input" type="file" name="material_file">
          </label>

          <label>URL externa
            <input class="input" type="url" name="external_url">
          </label>
        </div>

        <div class="form-grid">
          <label>Orden
            <input class="input" type="number" name="sort_order" value="0">
          </label>

          <div style="display:flex;align-items:center;padding-top:28px;">
            <label style="display:flex;align-items:center;gap:8px;">
              <input type="checkbox" name="is_active" value="1" checked>
              <span>Activo</span>
            </label>
          </div>
        </div>

        <div style="margin-top:18px;">
          <button class="btn btn-primary" type="submit">Guardar material</button>
        </div>
      </form>
    </div>

    <div class="card" style="padding:0; overflow:hidden;">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Título</th>
              <th>Tipo</th>
              <th>Archivo/URL</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($materials): ?>
              <?php foreach ($materials as $material): ?>
                <tr>
                  <td><?= e($material['title']) ?></td>
                  <td><?= e($material['material_type']) ?></td>
                  <td><?= e($material['file_path'] ?: $material['external_url']) ?></td>
                  <td class="actions">
                    <form method="POST">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int)$material['id'] ?>">
                      <button class="btn btn-yellow small">Eliminar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4">No hay materiales todavía.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>