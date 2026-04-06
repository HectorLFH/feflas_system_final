<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Periódico FEFLAS';

$featured = featured_newspaper_post();
$categories = all_newspaper_categories();
$allPosts = public_all_newspaper_posts();

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Periódico FEFLAS</span>
            <h1>Una plataforma informativa crítica, institucional y estudiantil</h1>
            <p>
                Editoriales, reportajes, comunicados, análisis y cobertura de la vida universitaria y del movimiento estudiantil.
            </p>
            <div class="news-hero-actions">
                <a href="#periodico-tabs" class="btn btn-yellow">Explorar periódico</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Estilo editorial institucional</h3>
            <p>
                Un espacio moderno, visual e interactivo para informar a la comunidad universitaria con identidad FEFLAS.
            </p>
        </div>
    </div>
</section>

<?php if ($featured): ?>
<section class="section">
    <div class="container">
        <div class="featured-news-card">
            <div class="featured-news-media">
                <img src="/feflas_system_final/<?= e($featured['image_path'] ?: 'assets/img/banner.jpg') ?>" alt="<?= e($featured['title']) ?>">
            </div>

            <div class="featured-news-content">
                <span class="news-chip light"><?= e($featured['category'] ?: 'General') ?></span>
                <h2><?= e($featured['title']) ?></h2>
                <p class="featured-news-date">
                    <?= !empty($featured['published_at']) ? e(date('d/m/Y H:i', strtotime($featured['published_at']))) : e(date('d/m/Y', strtotime($featured['created_at']))) ?>
                </p>
                <p><?= e($featured['summary'] ?: mb_strimwidth(strip_tags($featured['body']), 0, 220, '...')) ?></p>
                <button class="news-open-btn" type="button" data-open="periodico-<?= (int)$featured['id'] ?>">
                    Leer artículo
                </button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="periodico-tabs">
    <div class="container">
        <div class="section-title">
            <h2>Ediciones por categoría</h2>
            <p>Un periódico digital interactivo, visual y organizado.</p>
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
                    <?php foreach ($allPosts as $item): ?>
                        <article class="news-card">
                            <div class="news-card-media">
                                <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/banner.jpg') ?>" alt="<?= e($item['title']) ?>">
                            </div>

                            <div class="news-card-body">
                                <div class="news-card-meta">
                                    <span class="news-badge"><?= e($item['category'] ?: 'General') ?></span>
                                    <span><?= (int)($item['views_count'] ?? 0) ?> vistas</span>
                                </div>

                                <h3><?= e($item['title']) ?></h3>
                                <p><?= e($item['summary'] ?: mb_strimwidth(strip_tags($item['body']), 0, 160, '...')) ?></p>

                                <button class="news-open-btn" type="button" data-open="periodico-<?= (int)$item['id'] ?>">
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
                        <?php foreach (public_newspaper_posts_by_category($cat['category']) as $item): ?>
                            <article class="news-card">
                                <div class="news-card-media">
                                    <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/banner.jpg') ?>" alt="<?= e($item['title']) ?>">
                                </div>

                                <div class="news-card-body">
                                    <div class="news-card-meta">
                                        <span class="news-badge"><?= e($item['category'] ?: 'General') ?></span>
                                        <span><?= (int)($item['views_count'] ?? 0) ?> vistas</span>
                                    </div>

                                    <h3><?= e($item['title']) ?></h3>
                                    <p><?= e($item['summary'] ?: mb_strimwidth(strip_tags($item['body']), 0, 160, '...')) ?></p>

                                    <button class="news-open-btn" type="button" data-open="periodico-<?= (int)$item['id'] ?>">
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

<?php foreach ($allPosts as $item): ?>
<div class="news-modal" id="periodico-<?= (int)$item['id'] ?>">
    <div class="news-modal-backdrop" data-close="periodico-<?= (int)$item['id'] ?>"></div>

    <div class="news-modal-dialog">
        <button class="news-modal-close" type="button" data-close="periodico-<?= (int)$item['id'] ?>">&times;</button>

        <div class="news-modal-grid">
            <div class="news-modal-media">
                <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/banner.jpg') ?>" alt="<?= e($item['title']) ?>">
            </div>

            <div class="news-modal-content">
                <span class="news-chip light"><?= e($item['category'] ?: 'General') ?></span>
                <h2><?= e($item['title']) ?></h2>
                <p class="featured-news-date">
                    <?= !empty($item['author_name']) ? 'Por ' . e($item['author_name']) . ' · ' : '' ?>
                    <?= !empty($item['published_at']) ? e(date('d/m/Y H:i', strtotime($item['published_at']))) : e(date('d/m/Y', strtotime($item['created_at']))) ?>
                </p>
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
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>