<?php /* admin/curso-lecciones.php - gestion de clases y sesiones */ ?>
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
        delete_course_lesson((int)$_POST['id']);
        flash('success', 'Lección eliminada.');
        redirect_to('/feflas_system_final/admin/curso-lecciones.php?course_id=' . $courseId);
    }

    save_course_lesson([
        'id' => $_POST['id'] ?? 0,
        'course_id' => $courseId,
        'title' => $_POST['title'] ?? '',
        'lesson_type' => $_POST['lesson_type'] ?? 'grabada',
        'video_url' => $_POST['video_url'] ?? '',
        'live_url' => $_POST['live_url'] ?? '',
        'scheduled_at' => $_POST['scheduled_at'] ?? '',
        'duration_text' => $_POST['duration_text'] ?? '',
        'description' => $_POST['description'] ?? '',
        'is_preview' => $_POST['is_preview'] ?? 0,
        'is_active' => $_POST['is_active'] ?? 0,
        'sort_order' => $_POST['sort_order'] ?? 0,
    ]);

    flash('success', 'Lección guardada correctamente.');
    redirect_to('/feflas_system_final/admin/curso-lecciones.php?course_id=' . $courseId);
}

$pageTitle = 'Lecciones del curso';
$lessons = admin_course_lessons($courseId);

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
      <div>
        <h1>Lecciones · <?= e($course['title']) ?></h1>
        <p>Gestiona clases grabadas y sesiones en vivo.</p>
      </div>
      <a class="btn btn-outline" href="/feflas_system_final/admin/cursos-online.php">Volver a cursos</a>
    </div>

    <?php if ($msg = flash('success')): ?>
      <div class="alert success"><?= e($msg) ?></div>
    <?php endif; ?>

    <div class="card" style="padding:24px; margin-bottom:20px;">
      <form method="POST">
        <input type="hidden" name="id" value="0">

        <div class="form-grid">
          <label>Título
            <input class="input" type="text" name="title" required>
          </label>

          <label>Tipo de lección
            <select name="lesson_type">
              <option value="grabada">Grabada</option>
              <option value="en_vivo">En vivo</option>
            </select>
          </label>
        </div>

        <div class="form-grid">
          <label>URL de video grabado
            <input class="input" type="url" name="video_url">
          </label>

          <label>URL en vivo
            <input class="input" type="url" name="live_url">
          </label>
        </div>

        <div class="form-grid">
          <label>Programado para
            <input class="input" type="datetime-local" name="scheduled_at">
          </label>

          <label>Duración
            <input class="input" type="text" name="duration_text" placeholder="Ej. 1h 30m">
          </label>
        </div>

        <label>Descripción
          <textarea class="input" name="description" rows="4"></textarea>
        </label>

        <div class="form-grid">
          <label>Orden
            <input class="input" type="number" name="sort_order" value="0">
          </label>

          <div style="display:flex;gap:18px;flex-wrap:wrap;align-items:center;padding-top:28px;">
            <label style="display:flex;align-items:center;gap:8px;">
              <input type="checkbox" name="is_preview" value="1">
              <span>Vista previa</span>
            </label>

            <label style="display:flex;align-items:center;gap:8px;">
              <input type="checkbox" name="is_active" value="1" checked>
              <span>Activa</span>
            </label>
          </div>
        </div>

        <div style="margin-top:18px;">
          <button class="btn btn-primary" type="submit">Guardar lección</button>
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
              <th>Duración</th>
              <th>Programación</th>
              <th>Acción</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($lessons): ?>
              <?php foreach ($lessons as $lesson): ?>
                <tr>
                  <td><?= e($lesson['title']) ?></td>
                  <td><?= e($lesson['lesson_type']) ?></td>
                  <td><?= e($lesson['duration_text']) ?></td>
                  <td><?= e($lesson['scheduled_at']) ?></td>
                  <td class="actions">
                    <form method="POST">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= (int)$lesson['id'] ?>">
                      <button class="btn btn-yellow small">Eliminar</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5">No hay lecciones todavía.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>