<?php /* orientaciones.php - centro premium de orientacion estudiantil */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Orientaciones UASD Santiago';

$featured = featured_orientation();
$categories = orientation_categories();
$allItems = public_all_orientations();

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Centro de Orientación UASD Santiago</span>
            <h1>Documentos, guías y recursos esenciales para la vida estudiantil</h1>
            <p>
                Accede de forma rápida a pensum, procesos académicos, contactos, mapas, manuales y documentos clave para nuevos ingresos y estudiantes regulares.
            </p>
            <div class="news-hero-actions">
                <a href="#orientaciones-tabs" class="btn btn-yellow">Explorar recursos</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Apoyo real al estudiante</h3>
            <p>
                Un centro digital moderno, institucional y accesible para orientar, simplificar procesos y facilitar descargas.
            </p>
        </div>
    </div>
</section>

<?php if ($featured): ?>
<section class="section">
    <div class="container">
        <div class="featured-news-card">
            <div class="featured-news-content" style="grid-column:1 / -1;">
                <span class="news-chip light"><?= e($featured['category'] ?: 'Orientación') ?></span>
                <h2><?= e($featured['title']) ?></h2>
                <p class="featured-news-date"><?= e($featured['audience'] ?? 'General') ?></p>
                <p><?= e($featured['description'] ?: 'Recurso destacado para la comunidad estudiantil.') ?></p>

                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    <?php if (!empty($featured['file_path'])): ?>
                        <a class="btn btn-primary" href="/feflas_system_final/<?= e($featured['file_path']) ?>" target="_blank">Descargar recurso</a>
                    <?php endif; ?>

                    <?php if (!empty($featured['external_url'])): ?>
                        <a class="btn btn-outline" href="<?= e($featured['external_url']) ?>" target="_blank">Abrir enlace</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="orientaciones-tabs">
    <div class="container">
        <div class="section-title">
            <h2>Recursos por categoría</h2>
            <p>Navega por temas y descarga lo que necesitas.</p>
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
                    <?php foreach ($allItems as $item): ?>
                        <article class="news-card">
                            <div class="news-card-body">
                                <div class="news-card-meta">
                                    <span class="news-badge"><?= e($item['category']) ?></span>
                                    <span><?= e($item['audience'] ?? 'General') ?></span>
                                </div>

                                <h3><?= e($item['title']) ?></h3>
                                <p><?= e($item['description'] ?: 'Recurso de orientación estudiantil.') ?></p>

                                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                    <?php if (!empty($item['file_path'])): ?>
                                        <a class="btn btn-primary small" href="/feflas_system_final/<?= e($item['file_path']) ?>" target="_blank">Descargar</a>
                                    <?php endif; ?>

                                    <?php if (!empty($item['external_url'])): ?>
                                        <a class="btn btn-outline small" href="<?= e($item['external_url']) ?>" target="_blank">Abrir</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php foreach ($categories as $cat): ?>
                <?php $slug = slugify($cat['category']); ?>
                <div class="news-tab-panel" id="tab-<?= e($slug) ?>">
                    <div class="news-grid">
                        <?php foreach (orientations_by_category($cat['category']) as $item): ?>
                            <article class="news-card">
                                <div class="news-card-body">
                                    <div class="news-card-meta">
                                        <span class="news-badge"><?= e($item['category']) ?></span>
                                        <span><?= e($item['audience'] ?? 'General') ?></span>
                                    </div>

                                    <h3><?= e($item['title']) ?></h3>
                                    <p><?= e($item['description'] ?: 'Recurso de orientación estudiantil.') ?></p>

                                    <div style="display:flex;gap:10px;flex-wrap:wrap;">
                                        <?php if (!empty($item['file_path'])): ?>
                                            <a class="btn btn-primary small" href="/feflas_system_final/<?= e($item['file_path']) ?>" target="_blank">Descargar</a>
                                        <?php endif; ?>

                                        <?php if (!empty($item['external_url'])): ?>
                                            <a class="btn btn-outline small" href="<?= e($item['external_url']) ?>" target="_blank">Abrir</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
</div>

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
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>