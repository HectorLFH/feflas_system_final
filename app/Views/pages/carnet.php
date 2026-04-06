<?php /* carnet.php - vista premium de carnet */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = $id ? get_card_item($id) : null;

$pageTitle = $item ? 'Carnet FEFLAS' : 'Carnet Digital';

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <?php if ($item): ?>
            <div class="card" style="max-width:780px;margin:0 auto;padding:28px;background:linear-gradient(180deg,#f8fbff,#ffffff);">
                <div style="text-align:center;margin-bottom:20px;">
                    <img src="/feflas_system_final/assets/img/banner.jpg" alt="FEFLAS" style="max-width:260px;margin:0 auto 16px;">
                </div>

                <div style="display:grid;grid-template-columns:280px 1fr;gap:24px;align-items:center;">
                    <div>
                        <img src="/feflas_system_final/<?= e($item['photo_path'] ?: 'assets/img/default-user.jpg') ?>" alt="<?= e($item['full_name']) ?>" style="width:100%;border-radius:24px;object-fit:cover;border:6px solid #2563eb;">
                    </div>

                    <div>
                        <h1 style="margin:0 0 10px;color:#2563eb;"><?= e($item['full_name']) ?></h1>
                        <p style="font-size:24px;font-weight:800;margin:0 0 8px;"><?= e($item['role_name']) ?></p>
                        <p style="margin:0 0 8px;"><?= e($item['phone']) ?></p>
                        <p style="margin:0 0 8px;"><?= e($item['email']) ?></p>
                        <p style="margin:0 0 8px;"><strong>Tipo:</strong> <?= e($item['member_type']) ?></p>
                        <p style="margin:0 0 8px;"><strong>Código:</strong> <?= e($item['card_code']) ?></p>
                        <p style="margin:0 0 8px;"><strong>Emisión:</strong> <?= e($item['issue_date']) ?></p>

                        <?php if (!empty($item['qr_text'])): ?>
                            <div style="margin-top:16px;">
                                <img src="<?= e(qr_svg_data($item['qr_text'])) ?>" alt="QR" style="width:120px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div style="margin-top:24px;text-align:center;">
                    <button class="btn btn-primary" onclick="window.print()">Imprimir carnet</button>
                </div>
            </div>
        <?php else: ?>
            <div class="alert error">No se encontró el carnet solicitado.</div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
