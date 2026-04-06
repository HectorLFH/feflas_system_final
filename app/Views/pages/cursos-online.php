<?php /* cursos-online.php - plataforma academica premium FEFLAS */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Cursos Online FEFLAS';

$featured = featured_online_course();
$categories = online_course_categories();
$allCourses = public_all_online_courses();

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Academia FEFLAS</span>
            <h1>Una plataforma moderna para aprender en vivo, a tu ritmo y con materiales descargables</h1>
            <p>
                Cursos online con clases grabadas, sesiones en vivo, recursos PDF y experiencias académicas pensadas para estudiantes y comunidad.
            </p>
            <div class="news-hero-actions">
                <a href="#cursos-tabs" class="btn btn-yellow">Explorar cursos</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Aprendizaje flexible</h3>
            <p>
                Conecta transmisión en vivo, videos pregrabados, materiales descargables y estructura modular en una sola plataforma.
            </p>
        </div>
    </div>
</section>

<?php if ($featured): ?>
<section class="section">
    <div class="container">
        <div class="featured-news-card">
            <div class="featured-news-media">
                <img src="/feflas_system_final/<?= e($featured['cover_image'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($featured['title']) ?>">
            </div>

            <div class="featured-news-content">
                <span class="news-chip light"><?= e($featured['category'] ?: 'Curso') ?></span>
                <h2><?= e($featured['title']) ?></h2>
                <p class="featured-news-date">
                    <?= e($featured['instructor_name'] ?: 'Instructor FEFLAS') ?>
                    <?php if (!empty($featured['duration_text'])): ?> · <?= e($featured['duration_text']) ?><?php endif; ?>
                </p>
                <p><?= e($featured['short_description'] ?: 'Curso destacado de la plataforma FEFLAS.') ?></p>
                <button class="news-open-btn" type="button" data-open="curso-<?= (int)$featured['id'] ?>">
                    Ver curso
                </button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="cursos-tabs">
    <div class="container">
        <div class="section-title">
            <h2>Catálogo por categoría</h2>
            <p>Explora la oferta académica y elige la experiencia que mejor se adapte a ti.</p>
        </div>

        <div class="news-tabs-shell">
            <div class="news-tabs-nav">
                <button class="news-tab-btn active" type="button" data-tab="todos">Todos</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="news-tab-btn" type="button" data-tab="<?= e(slugify($cat['category'])) ?>">
                        <?= e($cat['category']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="news-tab-panel active" id="tab-todos">
                <div class="news-grid">
                    <?php foreach ($allCourses as $item): ?>
                        <article class="news-card">
                            <div class="news-card-media">
                                <img src="/feflas_system_final/<?= e($item['cover_image'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
                            </div>

                            <div class="news-card-body">
                                <div class="news-card-meta">
                                    <span class="news-badge"><?= e($item['category'] ?: 'Curso') ?></span>
                                    <span><?= e($item['level'] ?: 'General') ?></span>
                                </div>

                                <h3><?= e($item['title']) ?></h3>
                                <p><?= e($item['short_description'] ?: mb_strimwidth(strip_tags($item['full_description']), 0, 150, '...')) ?></p>

                                <button class="news-open-btn" type="button" data-open="curso-<?= (int)$item['id'] ?>">
                                    Explorar
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php foreach ($categories as $cat): ?>
                <?php $slug = slugify($cat['category']); ?>
                <div class="news-tab-panel" id="tab-<?= e($slug) ?>">
                    <div class="news-grid">
                        <?php foreach (online_courses_by_category($cat['category']) as $item): ?>
                            <article class="news-card">
                                <div class="news-card-media">
                                    <img src="/feflas_system_final/<?= e($item['cover_image'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
                                </div>

                                <div class="news-card-body">
                                    <div class="news-card-meta">
                                        <span class="news-badge"><?= e($item['category'] ?: 'Curso') ?></span>
                                        <span><?= e($item['level'] ?: 'General') ?></span>
                                    </div>

                                    <h3><?= e($item['title']) ?></h3>
                                    <p><?= e($item['short_description'] ?: mb_strimwidth(strip_tags($item['full_description']), 0, 150, '...')) ?></p>

                                    <button class="news-open-btn" type="button" data-open="curso-<?= (int)$item['id'] ?>">
                                        Explorar
                                    </button>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php foreach ($allCourses as $course): ?>
    <?php $lessons = course_lessons($course['id']); ?>
    <?php $materials = course_materials($course['id']); ?>
    <div class="news-modal" id="curso-<?= (int)$course['id'] ?>">
        <div class="news-modal-backdrop" data-close="curso-<?= (int)$course['id'] ?>"></div>

        <div class="news-modal-dialog">
            <button class="news-modal-close" type="button" data-close="curso-<?= (int)$course['id'] ?>">&times;</button>

            <div class="news-modal-grid">
                <div class="news-modal-media" style="padding:18px;background:#fff;">
                    <img src="/feflas_system_final/<?= e($course['cover_image'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($course['title']) ?>" style="border-radius:18px;">
                </div>

                <div class="news-modal-content">
                    <span class="news-chip light"><?= e($course['category'] ?: 'Curso') ?></span>
                    <h2><?= e($course['title']) ?></h2>
                    <p class="featured-news-date">
                        <?= e($course['instructor_name'] ?: 'Instructor FEFLAS') ?>
                        <?php if (!empty($course['duration_text'])): ?> · <?= e($course['duration_text']) ?><?php endif; ?>
                        <?php if (!empty($course['status'])): ?> · <?= e($course['status']) ?><?php endif; ?>
                    </p>

                    <div class="news-modal-text">
                        <?= nl2br(e($course['full_description'] ?: $course['short_description'])) ?>
                    </div>

                    <?php if ($lessons): ?>
                        <div style="margin-top:20px;">
                            <h3 style="margin-bottom:10px;color:#0f172a;">Lecciones / Sesiones</h3>
                            <div style="display:grid;gap:10px;">
                                <?php foreach ($lessons as $lesson): ?>
                                    <div class="card" style="padding:14px;">
                                        <strong><?= e($lesson['title']) ?></strong><br>
                                        <span class="small-text">
                                            <?= e($lesson['lesson_type']) ?>
                                            <?php if (!empty($lesson['duration_text'])): ?> · <?= e($lesson['duration_text']) ?><?php endif; ?>
                                            <?php if (!empty($lesson['scheduled_at'])): ?> · <?= e($lesson['scheduled_at']) ?><?php endif; ?>
                                        </span>
                                        <div style="margin-top:10px;display:flex;gap:10px;flex-wrap:wrap;">
                                            <?php if (!empty($lesson['video_url'])): ?>
                                                <a class="btn btn-outline small" href="<?= e($lesson['video_url']) ?>" target="_blank">Ver video</a>
                                            <?php endif; ?>
                                            <?php if (!empty($lesson['live_url'])): ?>
                                                <a class="btn btn-primary small" href="<?= e($lesson['live_url']) ?>" target="_blank">Entrar en vivo</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($materials): ?>
                        <div style="margin-top:20px;">
                            <h3 style="margin-bottom:10px;color:#0f172a;">Materiales descargables</h3>
                            <div style="display:grid;gap:10px;">
                                <?php foreach ($materials as $material): ?>
                                    <div class="card" style="padding:14px;">
                                        <strong><?= e($material['title']) ?></strong><br>
                                        <span class="small-text"><?= e($material['material_type']) ?></span>
                                        <div style="margin-top:10px;display:flex;gap:10px;flex-wrap:wrap;">
                                            <?php if (!empty($material['file_path'])): ?>
                                                <a class="btn btn-primary small" href="/feflas_system_final/<?= e($material['file_path']) ?>" target="_blank">Descargar</a>
                                            <?php endif; ?>
                                            <?php if (!empty($material['external_url'])): ?>
                                                <a class="btn btn-outline small" href="<?= e($material['external_url']) ?>" target="_blank">Abrir enlace</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.news-tab-btn');
    const tabPanels = document.querySelectorAll('.news-tab-panel');

    tabButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const target = button.getAttribute('data-tab');

            tabButtons.forEach(btn => btn.classList.remove('active'));
            tabPanels.forEach(panel => panel.classList.remove('active'));

            button.classList.add('active');

            const panel = document.getElementById('tab-' + target);
            if (panel) panel.classList.add('active');
        });
    });

    document.querySelectorAll('[data-open]').forEach(function (button) {
        button.addEventListener('click', function () {
            const id = button.getAttribute('data-open');
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('active');
                document.body.classList.add('modal-open');
            }
        });
    });

    document.querySelectorAll('[data-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            const id = button.getAttribute('data-close');
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('active');
                document.body.classList.remove('modal-open');
            }
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.news-modal.active').forEach(function (modal) {
                modal.classList.remove('active');
            });
            document.body.classList.remove('modal-open');
        }
    });
});
</script>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>