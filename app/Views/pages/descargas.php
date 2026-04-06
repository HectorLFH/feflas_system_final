<?php /* descarga.php - centro premium de descargas */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Centro de Descargas FEFLAS';
$items = public_all_downloads();

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
    
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Centro de Descargas</span>
            <h1>Documentos, formularios y recursos listos para descargar</h1>
            <p>Accede a recursos institucionales, formularios, manuales y documentos útiles desde una experiencia moderna y ordenada.</p>
        </div>
        

        <div class="news-highlight-card">
            <h3>Recursos esenciales</h3>
            <p>Todo organizado para que el estudiante descargue rápido y sin complicaciones.</p>
        </div>
        
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="news-grid">
            <?php foreach ($items as $item): ?>
                <article class="news-card">
                    <div class="news-card-body">
                        <div class="news-card-meta">
                            <span class="news-badge"><?= e($item['category']) ?></span>
                            <?php if (!empty($item['featured'])): ?><span>Destacado</span><?php endif; ?>
                        </div>

                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['description']) ?></p>

                        <div style="display:flex;gap:10px;flex-wrap:wrap;">
                            <?php if (!empty($item['file_path'])): ?>
                                <a class="btn btn-primary small" href="/feflas_system_final/download-go.php?id=<?= (int)$item['id'] ?>">Descargar</a>
                            <?php endif; ?>

                            <?php if (!empty($item['external_url'])): ?>
                                <a class="btn btn-outline small" href="<?= e($item['external_url']) ?>" target="_blank">Abrir enlace</a>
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
