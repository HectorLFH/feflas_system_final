<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Noticias FEFLAS';

$categories = q_all("
    SELECT DISTINCT category
    FROM news
    WHERE category IS NOT NULL
      AND category <> ''
      AND (is_active = 1 OR is_active IS NULL)
    ORDER BY category ASC
");

$featured = q_one("
    SELECT *
    FROM news
    WHERE (is_active = 1 OR is_active IS NULL)
    ORDER BY featured DESC, sort_order ASC, created_at DESC
    LIMIT 1
");

include __DIR__ . '/includes/header.php';
?>

<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Portal informativo FEFLAS</span>
            <h1>Noticias, actividades y comunicados institucionales</h1>
            <p>
                Mantente al día con las iniciativas, decisiones, actividades y acontecimientos más relevantes del Frente Estudiantil Flavio Suero.
            </p>
            <div class="news-hero-actions">
                <a href="#news-tabs" class="btn btn-yellow">Explorar noticias</a>
                <a href="/feflas_system_final/eventos.php" class="btn btn-outline">Ver eventos</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Información con impacto</h3>
            <p>
                Un espacio para informar, conectar y fortalecer la participación estudiantil desde una comunicación moderna, institucional y cercana.
            </p>
        </div>
    </div>
</section>

<?php if ($featured): ?>
<section class="section">
    <div class="container">
        <div class="featured-news-card">
            <div class="featured-news-media">
                <img src="/feflas_system_final/<?= e($featured['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($featured['title']) ?>">
            </div>

            <div class="featured-news-content">
                <span class="news-chip light"><?= e($featured['category'] ?: 'General') ?></span>
                <h2><?= e($featured['title']) ?></h2>
                <p class="featured-news-date"><?= e(date('d/m/Y', strtotime($featured['created_at']))) ?></p>
                <p><?= e($featured['excerpt'] ?: mb_strimwidth(strip_tags($featured['body']), 0, 220, '...')) ?></p>
                <button class="news-open-btn" type="button" data-open="news-<?= (int)$featured['id'] ?>">
                    Leer noticia completa
                </button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="news-tabs">
    <div class="container">
        <div class="section-title">
            <h2>Explora por categoría</h2>
            <p>Navega las noticias de forma visual, organizada e interactiva.</p>
        </div>

        <div class="news-tabs-shell">
            <div class="news-tabs-nav">
                <button class="news-tab-btn active" type="button" data-tab="todas">Todas</button>
                <?php foreach ($categories as $cat): ?>
                    <button class="news-tab-btn" type="button" data-tab="<?= e(slugify($cat['category'])) ?>">
                        <?= e($cat['category']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="news-tab-panel active" id="tab-todas">
                <div class="news-grid">
                    <?php foreach (q_all("SELECT * FROM news WHERE (is_active = 1 OR is_active IS NULL) ORDER BY featured DESC, sort_order ASC, created_at DESC") as $item): ?>
                        <article class="news-card">
                            <div class="news-card-media">
                                <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
                            </div>

                            <div class="news-card-body">
                                <div class="news-card-meta">
                                    <span class="news-badge"><?= e($item['category'] ?: 'General') ?></span>
                                    <span><?= e(date('d/m/Y', strtotime($item['created_at']))) ?></span>
                                </div>

                                <h3><?= e($item['title']) ?></h3>
                                <p><?= e($item['excerpt'] ?: mb_strimwidth(strip_tags($item['body']), 0, 160, '...')) ?></p>

                                <button class="news-open-btn" type="button" data-open="news-<?= (int)$item['id'] ?>">
                                    Leer más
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
                        <?php foreach (q_all("SELECT * FROM news WHERE (is_active = 1 OR is_active IS NULL) AND category = '" . addslashes($cat['category']) . "' ORDER BY featured DESC, sort_order ASC, created_at DESC") as $item): ?>
                            <article class="news-card">
                                <div class="news-card-media">
                                    <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
                                </div>

                                <div class="news-card-body">
                                    <div class="news-card-meta">
                                        <span class="news-badge"><?= e($item['category'] ?: 'General') ?></span>
                                        <span><?= e(date('d/m/Y', strtotime($item['created_at']))) ?></span>
                                    </div>

                                    <h3><?= e($item['title']) ?></h3>
                                    <p><?= e($item['excerpt'] ?: mb_strimwidth(strip_tags($item['body']), 0, 160, '...')) ?></p>

                                    <button class="news-open-btn" type="button" data-open="news-<?= (int)$item['id'] ?>">
                                        Leer más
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

<?php foreach (q_all("SELECT * FROM news WHERE (is_active = 1 OR is_active IS NULL) ORDER BY created_at DESC") as $item): ?>
<div class="news-modal" id="news-<?= (int)$item['id'] ?>">
    <div class="news-modal-backdrop" data-close="news-<?= (int)$item['id'] ?>"></div>

    <div class="news-modal-dialog">
        <button class="news-modal-close" type="button" data-close="news-<?= (int)$item['id'] ?>">&times;</button>

        <div class="news-modal-grid">
            <div class="news-modal-media">
                <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
            </div>

            <div class="news-modal-content">
                <span class="news-chip light"><?= e($item['category'] ?: 'General') ?></span>
                <h2><?= e($item['title']) ?></h2>
                <p class="featured-news-date"><?= e(date('d/m/Y', strtotime($item['created_at']))) ?></p>
                <div class="news-modal-text">
                    <?= nl2br(e($item['body'])) ?>
                </div>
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

<?php include __DIR__ . '/includes/footer.php'; ?>