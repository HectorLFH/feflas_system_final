<?php /* red-social.php - muro social institucional FEFLAS */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Red Social FEFLAS';
$posts = public_all_social_posts();

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Comunidad FEFLAS</span>
            <h1>Muro institucional, redes sociales y comunidad digital</h1>
            <p>Publicaciones, transmisiones, campañas, videos y contenido social conectado con la comunidad estudiantil.</p>
        </div>

        <div class="news-highlight-card">
            <h3>Conecta, informa y participa</h3>
            <p>Un espacio moderno para amplificar la voz estudiantil y centralizar la presencia digital de FEFLAS.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="news-grid">
            <?php foreach ($posts as $item): ?>
                <article class="news-card">
                    <?php if (!empty($item['image_path'])): ?>
                        <div class="news-card-media">
                            <img src="/feflas_system_final/<?= e($item['image_path']) ?>" alt="<?= e($item['title']) ?>">
                        </div>
                    <?php endif; ?>

                    <div class="news-card-body">
                        <div class="news-card-meta">
                            <span class="news-badge"><?= e($item['category']) ?></span>
                            <span><?= e($item['social_platform'] ?: 'FEFLAS') ?></span>
                        </div>

                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['content']) ?></p>

                        <div style="display:flex;gap:10px;flex-wrap:wrap;">
                            <?php if (!empty($item['video_url'])): ?>
                                <a class="btn btn-primary small" href="<?= e($item['video_url']) ?>" target="_blank">Ver video</a>
                            <?php endif; ?>

                            <?php if (!empty($item['external_url'])): ?>
                                <a class="btn btn-outline small" href="<?= e($item['external_url']) ?>" target="_blank">Abrir red</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
