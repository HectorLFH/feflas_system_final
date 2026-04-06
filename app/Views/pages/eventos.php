<<?php /* eventos.php - portal premium de eventos FEFLAS */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Eventos FEFLAS';

$featured = featured_event();
$allEvents = public_all_events();
$types = event_types_list();

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Agenda FEFLAS</span>
            <h1>Eventos, actividades y encuentros que mueven la vida estudiantil</h1>
            <p>
                Asambleas, charlas, debates, jornadas y encuentros institucionales organizados por FEFLAS para fortalecer la comunidad universitaria.
            </p>
            <div class="news-hero-actions">
                <a href="#eventos-tabs" class="btn btn-yellow">Explorar agenda</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Participación real</h3>
            <p>
                Una agenda digital premium, organizada por categorías y diseñada para informar e impulsar la participación estudiantil.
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
                <span class="news-chip light"><?= e($featured['type'] ?: 'Evento') ?></span>
                <h2><?= e($featured['title']) ?></h2>
                <p class="featured-news-date"><?= e($featured['start_date'] ?? '') ?> · <?= e($featured['location'] ?? '') ?></p>
                <p><?= e($featured['excerpt'] ?: mb_strimwidth(strip_tags($featured['description']), 0, 220, '...')) ?></p>
                <button class="news-open-btn" type="button" data-open="evento-<?= (int)$featured['id'] ?>">
                    Ver detalle
                </button>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section" id="eventos-tabs">
    <div class="container">
        <div class="section-title">
            <h2>Agenda por categoría</h2>
            <p>Navega por tipo de actividad y accede a la información completa.</p>
        </div>

        <div class="news-tabs-shell">
            <div class="news-tabs-nav">
                <button class="news-tab-btn active" type="button" data-tab="todos">Todos</button>
                <?php foreach ($types as $type): ?>
                    <button class="news-tab-btn" type="button" data-tab="<?= e(slugify($type['type'])) ?>">
                        <?= e($type['type']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="news-tab-panel active" id="tab-todos">
                <div class="news-grid">
                    <?php foreach ($allEvents as $item): ?>
                        <article class="news-card">
                            <div class="news-card-media">
                                <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
                            </div>

                            <div class="news-card-body">
                                <div class="news-card-meta">
                                    <span class="news-badge"><?= e($item['type']) ?></span>
                                    <span><?= e($item['start_date']) ?></span>
                                </div>

                                <h3><?= e($item['title']) ?></h3>
                                <p><?= e($item['excerpt'] ?: mb_strimwidth(strip_tags($item['description']), 0, 150, '...')) ?></p>

                                <button class="news-open-btn" type="button" data-open="evento-<?= (int)$item['id'] ?>">
                                    Ver más
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php foreach ($types as $type): ?>
                <?php $slug = slugify($type['type']); ?>
                <div class="news-tab-panel" id="tab-<?= e($slug) ?>">
                    <div class="news-grid">
                        <?php foreach (public_events_by_type($type['type']) as $item): ?>
                            <article class="news-card">
                                <div class="news-card-media">
                                    <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
                                </div>

                                <div class="news-card-body">
                                    <div class="news-card-meta">
                                        <span class="news-badge"><?= e($item['type']) ?></span>
                                        <span><?= e($item['start_date']) ?></span>
                                    </div>

                                    <h3><?= e($item['title']) ?></h3>
                                    <p><?= e($item['excerpt'] ?: mb_strimwidth(strip_tags($item['description']), 0, 150, '...')) ?></p>

                                    <button class="news-open-btn" type="button" data-open="evento-<?= (int)$item['id'] ?>">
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

<?php foreach ($allEvents as $item): ?>
<div class="news-modal" id="evento-<?= (int)$item['id'] ?>">
    <div class="news-modal-backdrop" data-close="evento-<?= (int)$item['id'] ?>"></div>

    <div class="news-modal-dialog">
        <button class="news-modal-close" type="button" data-close="evento-<?= (int)$item['id'] ?>">&times;</button>

        <div class="news-modal-grid">
            <div class="news-modal-media">
                <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['title']) ?>">
            </div>

            <div class="news-modal-content">
                <span class="news-chip light"><?= e($item['type'] ?: 'Evento') ?></span>
                <h2><?= e($item['title']) ?></h2>
                <p class="featured-news-date">
                    <?= e($item['start_date'] ?? '') ?>
                    <?php if (!empty($item['location'])): ?> · <?= e($item['location']) ?><?php endif; ?>
                    <?php if (!empty($item['speaker'])): ?> · <?= e($item['speaker']) ?><?php endif; ?>
                </p>

                <div class="news-modal-text">
                    <?= nl2br(e($item['description'] ?? 'Sin descripción disponible.')) ?>
                </div>

                <?php if (!empty($item['registration_url'])): ?>
                    <div style="margin-top:20px;">
                        <a class="btn btn-primary" href="<?= e($item['registration_url']) ?>" target="_blank">Inscribirme</a>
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