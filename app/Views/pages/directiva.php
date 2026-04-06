<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Directiva FEFLAS';
$categories = board_categories();

include __DIR__ . '/includes/header.php';
?>

<section class="leadership-hero">
    <div class="container leadership-hero-grid">
        <div>
            <span class="leadership-chip">FEFLAS · Liderazgo</span>
            <h1>Directiva institucional</h1>
            <p>
                Conoce la estructura de liderazgo del Frente Estudiantil Flavio Suero.
                Un equipo comprometido con la representación, la organización y la defensa de los estudiantes.
            </p>
        </div>

        <div class="leadership-highlight-card">
            <h3>Gestión con visión</h3>
            <p>
                Nuestra directiva combina compromiso, disciplina, organización y cercanía con la comunidad universitaria.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Estructura directiva</h2>
            <p>Explora cada categoría y conoce a sus integrantes.</p>
        </div>

        <div class="leadership-tabs-shell">
            <div class="leadership-tabs-nav">
                <?php $first = true; foreach ($categories as $cat): ?>
                    <button class="leadership-tab-btn <?= $first ? 'active' : '' ?>" type="button" data-tab="<?= e($cat['category']) ?>">
                        <?= e($cat['category']) ?>
                    </button>
                <?php $first = false; endforeach; ?>
            </div>

            <div class="leadership-tabs-content">
                <?php $first = true; foreach ($categories as $cat): ?>
                    <?php $members = board_members_by_category($cat['category']); ?>
                    <div class="leadership-tab-panel <?= $first ? 'active' : '' ?>" id="tab-<?= e($cat['category']) ?>">
                        <div class="leadership-grid">
                            <?php foreach ($members as $member): ?>
                                <article class="leader-card">
                                    <div class="leader-photo-wrap">
                                        <img src="/feflas_system_final/<?= e($member['photo_path'] ?? 'assets/img/default-user.jpg') ?>" alt="<?= e($member['name']) ?>" class="leader-photo">
                                    </div>

                                    <div class="leader-card-body">
                                        <h3><?= e($member['name']) ?></h3>
                                        <p class="leader-role"><?= e($member['role']) ?></p>

                                        <?php if (!empty($member['bio'])): ?>
                                            <p class="leader-bio-preview">
                                                <?= e(mb_strimwidth(strip_tags($member['bio']), 0, 140, '...')) ?>
                                            </p>
                                        <?php endif; ?>

                                        <button
                                            class="leader-open-btn"
                                            type="button"
                                            data-open="leader-<?= (int)$member['id'] ?>">
                                            Ver perfil
                                        </button>
                                    </div>
                                </article>

                                <div class="leader-modal" id="leader-<?= (int)$member['id'] ?>">
                                    <div class="leader-modal-backdrop" data-close="leader-<?= (int)$member['id'] ?>"></div>

                                    <div class="leader-modal-dialog">
                                        <button class="leader-modal-close" type="button" data-close="leader-<?= (int)$member['id'] ?>">&times;</button>

                                        <div class="leader-modal-grid">
                                            <div class="leader-modal-media">
                                                <img src="/feflas_system_final/<?= e($member['photo_path'] ?? 'assets/img/default-user.jpg') ?>" alt="<?= e($member['name']) ?>">
                                            </div>

                                            <div class="leader-modal-content">
                                                <span class="leadership-chip light"><?= e($cat['category']) ?></span>
                                                <h2><?= e($member['name']) ?></h2>
                                                <p class="leader-role large"><?= e($member['role']) ?></p>

                                                <?php if (!empty($member['bio'])): ?>
                                                    <div class="leader-modal-text">
                                                        <?= nl2br(e($member['bio'])) ?>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="leader-socials">
                                                    <?php if (!empty($member['facebook_url'])): ?>
                                                        <a href="<?= e($member['facebook_url']) ?>" target="_blank">Facebook</a>
                                                    <?php endif; ?>

                                                    <?php if (!empty($member['instagram_url'])): ?>
                                                        <a href="<?= e($member['instagram_url']) ?>" target="_blank">Instagram</a>
                                                    <?php endif; ?>

                                                    <?php if (!empty($member['whatsapp'])): ?>
                                                        <a href="https://wa.me/<?= e(preg_replace('/\D+/', '', $member['whatsapp'])) ?>" target="_blank">WhatsApp</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php $first = false; endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.leadership-tab-btn');
    const tabPanels = document.querySelectorAll('.leadership-tab-panel');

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
            document.querySelectorAll('.leader-modal.active').forEach(function (modal) {
                modal.classList.remove('active');
            });
            document.body.classList.remove('modal-open');
        }
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>