<?php /* developer.php - perfil premium limpio */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$dev = get_developer_profile();
$pageTitle = 'Desarrollador';

include __DIR__ . '/includes/header.php';
?>

<section class="developer-hero">
  <div class="container developer-hero-grid">
    <div class="developer-hero-copy">
      <span class="developer-chip">H&A FullStack Developer</span>
      <h1><?= e($dev['full_name'] ?? 'H&A FullStack Developer') ?></h1>
      <p class="developer-role"><?= e($dev['title'] ?? 'Full Stack Developer | Software Engineer | Systems Architect') ?></p>
      <p class="developer-summary">
        <?= nl2br(e($dev['bio'] ?? 'Desarrollador Full Stack con enfoque en plataformas digitales escalables, seguras y visualmente premium.')) ?>
      </p>

      <div class="developer-cta">
        <?php if (!empty($dev['linkedin'])): ?>
          <a class="btn btn-primary" href="<?= e($dev['linkedin']) ?>" target="_blank">LinkedIn</a>
        <?php endif; ?>

        <?php if (!empty($dev['github'])): ?>
          <a class="btn btn-outline" href="<?= e($dev['github']) ?>" target="_blank">GitHub</a>
        <?php endif; ?>

        <?php if (!empty($dev['website'])): ?>
          <a class="btn btn-yellow" href="<?= e($dev['website']) ?>" target="_blank">Portafolio</a>
        <?php endif; ?>
      </div>

      <div class="developer-meta">
        <?php if (!empty($dev['email'])): ?>
          <div><strong>Email:</strong> <?= e($dev['email']) ?></div>
        <?php endif; ?>
        <?php if (!empty($dev['phone'])): ?>
          <div><strong>Teléfono:</strong> <?= e($dev['phone']) ?></div>
        <?php endif; ?>
        <?php if (!empty($dev['location'])): ?>
          <div><strong>Ubicación:</strong> <?= e($dev['location']) ?></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="developer-hero-visual">
      <div class="developer-photo-shell">
        <img
          src="/feflas_system_final/<?= e($dev['photo_path'] ?? 'assets/img/default-user.jpg') ?>"
          alt="<?= e($dev['full_name'] ?? 'Desarrollador') ?>"
          class="developer-photo"
        >
      </div>
    </div>
  </div>
</section>

<section class="developer-main">
  <div class="container developer-stack">

    <div class="developer-card developer-card-wide">
      <div class="developer-section-head">
        <span class="developer-mini-chip">Perfil profesional</span>
        <h2>Visión y propuesta de valor</h2>
      </div>
      <p>
        Desarrollo soluciones digitales con enfoque en rendimiento, identidad visual, experiencia de usuario, estructura escalable y administración intuitiva. Mi enfoque combina diseño premium, arquitectura limpia y funcionalidad real.
      </p>
    </div>

    <div class="developer-card">
      <div class="developer-section-head">
        <span class="developer-mini-chip">Skills</span>
        <h2>Habilidades</h2>
      </div>
      <div class="developer-richtext"><?= nl2br(e($dev['skills'] ?? '')) ?></div>
    </div>

    <div class="developer-card">
      <div class="developer-section-head">
        <span class="developer-mini-chip">Experience</span>
        <h2>Experiencia</h2>
      </div>
      <div class="developer-richtext"><?= nl2br(e($dev['experience'] ?? '')) ?></div>
    </div>

    <div class="developer-card developer-card-wide">
      <div class="developer-section-head">
        <span class="developer-mini-chip">Projects</span>
        <h2>Proyectos y enfoque</h2>
      </div>
      <div class="developer-richtext"><?= nl2br(e($dev['projects'] ?? '')) ?></div>
    </div>

    <div class="developer-card developer-highlight">
      <div class="developer-section-head">
        <span class="developer-mini-chip">Contacto</span>
        <h2>Construyamos algo serio</h2>
      </div>
      <p>Soluciones premium para instituciones, sistemas administrativos y plataformas escalables.</p>
      <div class="developer-cta">
        <?php if (!empty($dev['email'])): ?>
          <a class="btn btn-primary" href="mailto:<?= e($dev['email']) ?>">Escribir</a>
        <?php endif; ?>
        <?php if (!empty($dev['website'])): ?>
          <a class="btn btn-outline" href="<?= e($dev['website']) ?>" target="_blank">Ver sitio</a>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>