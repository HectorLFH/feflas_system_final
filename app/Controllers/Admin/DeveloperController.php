<?php /* admin/developer.php - editor premium perfil desarrollador */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

if (is_post()) {
    $photo = upload_file('photo', 'assets/uploads/dev');

    save_developer_profile([
        'full_name'  => $_POST['full_name'] ?? '',
        'title'      => $_POST['title'] ?? '',
        'bio'        => $_POST['bio'] ?? '',
        'email'      => $_POST['email'] ?? '',
        'phone'      => $_POST['phone'] ?? '',
        'location'   => $_POST['location'] ?? '',
        'linkedin'   => $_POST['linkedin'] ?? '',
        'github'     => $_POST['github'] ?? '',
        'website'    => $_POST['website'] ?? '',
        'skills'     => $_POST['skills'] ?? '',
        'experience' => $_POST['experience'] ?? '',
        'projects'   => $_POST['projects'] ?? '',
    ], $photo);

    flash('success', 'Perfil del desarrollador actualizado correctamente.');
    redirect_to('/feflas_system_final/admin/developer.php');
}

$dev = get_developer_profile();
$pageTitle = 'Perfil del desarrollador';

$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-title">
      <h1>Perfil del desarrollador</h1>
      <p>Edita el perfil profesional mostrado en el footer y en la página premium del creador del sistema.</p>
    </div>

    <?php if ($msg = flash('success')): ?>
      <div class="alert success"><?= e($msg) ?></div>
    <?php endif; ?>

    <div class="card" style="padding:24px;max-width:1100px;">
      <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">
          <label>Nombre completo
            <input class="input" type="text" name="full_name" value="<?= e($dev['full_name'] ?? '') ?>">
          </label>

          <label>Título profesional
            <input class="input" type="text" name="title" value="<?= e($dev['title'] ?? '') ?>">
          </label>
        </div>

        <label>Biografía / propuesta de valor
          <textarea class="input" name="bio" rows="6"><?= e($dev['bio'] ?? '') ?></textarea>
        </label>

        <div class="form-grid">
          <label>Email
            <input class="input" type="email" name="email" value="<?= e($dev['email'] ?? '') ?>">
          </label>

          <label>Teléfono
            <input class="input" type="text" name="phone" value="<?= e($dev['phone'] ?? '') ?>">
          </label>
        </div>

        <label>Ubicación
          <input class="input" type="text" name="location" value="<?= e($dev['location'] ?? '') ?>">
        </label>

        <div class="form-grid">
          <label>LinkedIn
            <input class="input" type="url" name="linkedin" value="<?= e($dev['linkedin'] ?? '') ?>">
          </label>

          <label>GitHub
            <input class="input" type="url" name="github" value="<?= e($dev['github'] ?? '') ?>">
          </label>
        </div>

        <label>Website / Portafolio
          <input class="input" type="url" name="website" value="<?= e($dev['website'] ?? '') ?>">
        </label>

        <label>Habilidades
          <textarea class="input" name="skills" rows="6"><?= e($dev['skills'] ?? '') ?></textarea>
        </label>

        <label>Experiencia
          <textarea class="input" name="experience" rows="6"><?= e($dev['experience'] ?? '') ?></textarea>
        </label>

        <label>Proyectos
          <textarea class="input" name="projects" rows="6"><?= e($dev['projects'] ?? '') ?></textarea>
        </label>

        <label>Foto de perfil
          <input class="input" type="file" name="photo" accept=".jpg,.jpeg,.png,.webp,.gif">
        </label>

        <?php if (!empty($dev['photo_path'])): ?>
          <div style="margin-top:12px;">
            <strong>Foto actual</strong><br>
            <img src="/feflas_system_final/<?= e($dev['photo_path']) ?>" alt="Foto desarrollador" style="margin-top:10px;max-width:180px;border-radius:20px;">
          </div>
        <?php endif; ?>

        <div style="margin-top:24px;">
          <button class="btn btn-primary" type="submit">Guardar perfil</button>
        </div>
      </form>
    </div>
  </div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?>