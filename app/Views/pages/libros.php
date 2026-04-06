<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Libros FEFLAS';

$featured = featured_book();
$allBooks = public_all_books();

$modes = [
    'Venta',
    'Intercambio',
    'Gratis'
];

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Catálogo FEFLAS</span>
            <h1>Libros para vender, intercambiar y compartir conocimiento</h1>
            <p>
                Un espacio dinámico para impulsar la circulación de libros, el acceso al conocimiento y la colaboración estudiantil.
            </p>
            <div class="news-hero-actions">
                <a href="#libros-tabs" class="btn btn-yellow">Explorar catálogo</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Biblioteca viva</h3>
            <p>
                Venta, intercambio y acceso gratuito desde una experiencia institucional moderna, visual y útil para el estudiantado.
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
                <span class="news-chip light"><?= e($featured['mode'] ?: 'Libro') ?></span>
                <h2><?= e($featured['title']) ?></h2>
                <p class="featured-news-date"><?= e($featured['author'] ?? 'Autor no especificado') ?></p>
                <p><?= e($featured['description'] ?: 'Disponible en el catálogo FEFLAS.') ?></p>

                <button class="news-open-btn" type="button" data-open="book-<?= (int)$featured['id'] ?>">
                    Ver detalle
                </button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="libros-tabs">
    <div class="container">
        <div class="section-title">
            <h2>Catálogo por modalidad</h2>
            <p>Navega por venta, intercambio o descarga gratuita.</p>
        </div>

        <div class="news-tabs-shell">
            <div class="news-tabs-nav">
                <button class="news-tab-btn active" type="button" data-tab="todos">Todos</button>
                <?php foreach ($modes as $mode): ?>
                    <button class="news-tab-btn" type="button" data-tab="<?= e(slugify($mode)) ?>">
                        <?= e($mode) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="news-tab-panel active" id="tab-todos">
                <div class="news-grid">
                    <?php foreach ($allBooks as $item): ?>
                        <article class="news-card">
                            <div class="news-card-media">
                                <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
                            </div>

                            <div class="news-card-body">
                                <div class="news-card-meta">
                                    <span class="news-badge"><?= e($item['mode']) ?></span>
                                    <span><?= e($item['author'] ?? 'Sin autor') ?></span>
                                </div>

                                <h3><?= e($item['title']) ?></h3>
                                <p><?= e(mb_strimwidth(strip_tags($item['description'] ?? ''), 0, 140, '...')) ?></p>

                                <button class="news-open-btn" type="button" data-open="book-<?= (int)$item['id'] ?>">
                                    Ver más
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php foreach ($modes as $mode): ?>
                <div class="news-tab-panel" id="tab-<?= e(slugify($mode)) ?>">
                    <div class="news-grid">
                        <?php foreach (public_books_by_mode($mode) as $item): ?>
                            <article class="news-card">
                                <div class="news-card-media">
                                    <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
                                </div>

                                <div class="news-card-body">
                                    <div class="news-card-meta">
                                        <span class="news-badge"><?= e($item['mode']) ?></span>
                                        <span><?= e($item['author'] ?? 'Sin autor') ?></span>
                                    </div>

                                    <h3><?= e($item['title']) ?></h3>
                                    <p><?= e(mb_strimwidth(strip_tags($item['description'] ?? ''), 0, 140, '...')) ?></p>

                                    <button class="news-open-btn" type="button" data-open="book-<?= (int)$item['id'] ?>">
                                        Ver más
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

<?php foreach ($allBooks as $item): ?>
<div class="news-modal" id="book-<?= (int)$item['id'] ?>">
    <div class="news-modal-backdrop" data-close="book-<?= (int)$item['id'] ?>"></div>

    <div class="news-modal-dialog">
        <button class="news-modal-close" type="button" data-close="book-<?= (int)$item['id'] ?>">&times;</button>

        <div class="news-modal-grid">
            <div class="news-modal-media">
                <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
            </div>

            <div class="news-modal-content">
                <span class="news-chip light"><?= e($item['mode']) ?></span>
                <h2><?= e($item['title']) ?></h2>
                <p class="featured-news-date">
                    <?= e($item['author'] ?? 'Autor no especificado') ?>
                    <?php if ((float)$item['price'] > 0): ?>
                        · RD$ <?= number_format((float)$item['price'], 2) ?>
                    <?php endif; ?>
                </p>

                <div class="news-modal-text">
                    <?= nl2br(e($item['description'] ?? 'Sin descripción disponible.')) ?>
                </div>

                <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px;">
                    <?php if (!empty($item['download_url'])): ?>
                        <a class="btn btn-primary" href="<?= e($item['download_url']) ?>" target="_blank">Descargar</a>
                    <?php endif; ?>

                    <?php if (!empty($item['contact_url'])): ?>
                        <a class="btn btn-outline" href="<?= e($item['contact_url']) ?>" target="_blank">Contactar</a>
                    <?php endif; ?>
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