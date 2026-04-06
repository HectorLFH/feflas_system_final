<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Transmisión en vivo FEFLAS';
$live = live_settings();

$viewKey = 'live_view_counted_' . md5(($live['stream_id'] ?? '') . '|' . ($live['updated_at'] ?? ''));
if (!isset($_SESSION[$viewKey])) {
    increment_live_views();
    $_SESSION[$viewKey] = true;
}

$title = $live['title'] ?? 'Transmisión FEFLAS';
$platform = $live['platform'] ?? 'youtube';
$streamId = $live['stream_id'] ?? '';
$isLive = !empty($live['is_live']);
$description = $live['description'] ?? 'Cobertura de asambleas, debates, rendiciones de cuentas y actividades institucionales.';
$nextLiveText = $live['next_live_text'] ?? 'Próximamente anunciaremos una nueva transmisión.';
$coverImage = $live['cover_image'] ?? 'assets/img/1.jpeg';
$scheduledAt = $live['scheduled_at'] ?? null;
$viewsCount = (int)($live['views_count'] ?? 0);

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Transmisión en vivo FEFLAS</h1>
    <p><?= e($description) ?></p>
  </div>
</section>

<section class="section">
  <div class="container content-grid">
    <div class="card" style="padding:20px">
      <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
        <h2><?= e($title) ?></h2>
        <?php if ($isLive): ?>
          <span class="badge red">LIVE</span>
        <?php else: ?>
          <span class="badge">OFFLINE</span>
        <?php endif; ?>
      </div>

      <?php if ($isLive && $platform === 'youtube' && $streamId !== ''): ?>
        <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:16px;margin-bottom:16px;">
          <iframe
            src="https://www.youtube.com/embed/<?= e($streamId) ?>?autoplay=1&rel=0"
            title="Transmisión en vivo FEFLAS"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen
            style="position:absolute;top:0;left:0;width:100%;height:100%;border-radius:16px;">
          </iframe>
        </div>

        <div class="card" style="padding:0; overflow:hidden; margin-top:14px;">
          <iframe
            src="https://www.youtube.com/live_chat?v=<?= e($streamId) ?>&embed_domain=localhost"
            title="Chat en vivo"
            width="100%"
            height="420"
            frameborder="0">
          </iframe>
        </div>

      <?php elseif ($isLive && $platform === 'facebook' && $streamId !== ''): ?>
        <div style="position:relative;padding-bottom:56.25%;height:0;overflow:hidden;border-radius:16px;">
          <iframe
            src="https://www.facebook.com/plugins/video.php?href=<?= urlencode($streamId) ?>&show_text=false"
            style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;overflow:hidden;border-radius:16px;"
            scrolling="no"
            frameborder="0"
            allowfullscreen="true"
            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
          </iframe>
        </div>
      <?php else: ?>
        <img src="/feflas_system_final/<?= e($coverImage) ?>" alt="Portada transmisión" style="height:420px;object-fit:cover;border-radius:16px;width:100%">
        <p style="margin-top:12px;"><strong>No hay transmisión activa en este momento.</strong></p>
      <?php endif; ?>

      <p style="margin-top:12px"><strong>Estado:</strong> <?= $isLive ? 'Transmitiendo ahora' : 'Sin transmisión activa' ?></p>
      <p><strong>Vistas:</strong> <?= $viewsCount ?></p>

      <?php if (!$isLive && !empty($scheduledAt)): ?>
        <p><strong>Programado para:</strong> <?= e($scheduledAt) ?></p>
      <?php endif; ?>

      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-yellow" href="/feflas_system_final/donaciones.php">Donar</a>
      </div>
    </div>

    <aside class="card sidebar-card">
      <h3>Próximo en vivo</h3>
      <p><?= e($nextLiveText) ?></p>
    </aside>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
