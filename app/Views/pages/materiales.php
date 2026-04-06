<?php /* materiales.php - portal premium de reservas FEFLAS */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Reservas de materiales FEFLAS';
$materials = public_all_materials_catalog();

if (is_post()) {
    $result = save_material_reservation([
        'material_id' => $_POST['material_id'] ?? 0,
        'requester_name' => $_POST['requester_name'] ?? '',
        'requester_email' => $_POST['requester_email'] ?? '',
        'requester_phone' => $_POST['requester_phone'] ?? '',
        'purpose' => $_POST['purpose'] ?? '',
        'reservation_date' => $_POST['reservation_date'] ?? '',
        'start_time' => $_POST['start_time'] ?? '',
        'end_time' => $_POST['end_time'] ?? '',
        'quantity' => $_POST['quantity'] ?? 1,
        'status' => 'Pendiente',
        'notes' => '',
    ]);

    if ($result === 'conflict') {
        flash('error', 'Ese horario ya está ocupado para el material seleccionado.');
    } else {
        flash('success', 'Solicitud enviada correctamente. Será validada por el equipo.');
    }

    redirect_to('/feflas_system_final/materiales.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Reservas FEFLAS</span>
            <h1>Solicita materiales y equipos con control de disponibilidad en tiempo real</h1>
            <p>
                Reserva proyectores, laptops, batas de laboratorio y otros recursos con una experiencia moderna, clara y profesional.
            </p>
            <div class="news-hero-actions">
                <a href="#catalogo-materiales" class="btn btn-yellow">Explorar materiales</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Agenda inteligente</h3>
            <p>
                Consulta días ocupados, horarios apartados y realiza tu solicitud de forma organizada.
            </p>
        </div>
    </div>
</section>

<section class="section" id="catalogo-materiales">
    <div class="container">
        <div class="section-title">
            <h2>Catálogo de materiales</h2>
            <p>Haz clic en un material para reservarlo y consultar horarios apartados.</p>
        </div>

        <?php if ($msg = flash('success')): ?>
            <div class="alert success"><?= e($msg) ?></div>
        <?php endif; ?>

        <?php if ($msg = flash('error')): ?>
            <div class="alert error"><?= e($msg) ?></div>
        <?php endif; ?>

        <div class="news-grid">
            <?php foreach ($materials as $item): ?>
                <?php $slots = material_unavailable_slots($item['id']); ?>
                <article class="news-card">
                    <div class="news-card-media">
                        <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['name']) ?>">
                    </div>

                    <div class="news-card-body">
                        <div class="news-card-meta">
                            <span class="news-badge"><?= e($item['category'] ?: 'Material') ?></span>
                            <span><?= (int)$item['quantity_available'] ?> disponibles</span>
                        </div>

                        <h3><?= e($item['name']) ?></h3>
                        <p><?= e(mb_strimwidth(strip_tags($item['description'] ?? ''), 0, 150, '...')) ?></p>

                        <button class="news-open-btn" type="button" data-open="material-<?= (int)$item['id'] ?>">
                            Reservar ahora
                        </button>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php foreach ($materials as $item): ?>
    <?php $slots = material_unavailable_slots($item['id']); ?>
    <div class="news-modal" id="material-<?= (int)$item['id'] ?>">
        <div class="news-modal-backdrop" data-close="material-<?= (int)$item['id'] ?>"></div>

        <div class="news-modal-dialog">
            <button class="news-modal-close" type="button" data-close="material-<?= (int)$item['id'] ?>">&times;</button>

            <div class="news-modal-grid">
                <div class="news-modal-media" style="padding:18px;background:#fff;">
                    <img src="/feflas_system_final/<?= e($item['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="<?= e($item['name']) ?>" style="border-radius:18px;">
                    <div style="margin-top:18px;">
                        <h3 style="margin:0 0 10px;color:#0f172a;"><?= e($item['name']) ?></h3>
                        <p style="margin:0;color:#475569;"><?= e($item['description'] ?? '') ?></p>

                        <div style="margin-top:16px;">
                            <strong>Días y horas apartadas</strong>
                            <?php if ($slots): ?>
                                <div style="display:grid;gap:10px;margin-top:12px;">
                                    <?php foreach ($slots as $slot): ?>
                                        <div class="card" style="padding:12px;">
                                            <strong><?= e($slot['date']) ?></strong><br>
                                            <span class="small-text"><?= e($slot['start']) ?> - <?= e($slot['end']) ?> · <?= e($slot['status']) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <p style="margin-top:10px;color:#16a34a;">No hay horarios apartados todavía.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="news-modal-content">
                    <span class="news-chip light"><?= e($item['category'] ?: 'Material') ?></span>
                    <h2>Solicitar material</h2>

                    <form method="POST">
                        <input type="hidden" name="material_id" value="<?= (int)$item['id'] ?>">

                        <label>Nombre completo
                            <input class="input" type="text" name="requester_name" required>
                        </label>

                        <div class="form-grid">
                            <label>Correo
                                <input class="input" type="email" name="requester_email">
                            </label>

                            <label>Teléfono
                                <input class="input" type="text" name="requester_phone" required>
                            </label>
                        </div>

                        <div class="form-grid">
                            <label>Fecha
                                <input class="input" type="date" name="reservation_date" required>
                            </label>

                            <label>Cantidad
                                <input class="input" type="number" name="quantity" min="1" max="<?= (int)$item['quantity_available'] ?>" value="1">
                            </label>
                        </div>

                        <div class="form-grid">
                            <label>Hora de retiro
                                <input class="input" type="time" name="start_time" required>
                            </label>

                            <label>Hora de devolución
                                <input class="input" type="time" name="end_time" required>
                            </label>
                        </div>

                        <label>¿Para qué lo necesitas?
                            <textarea class="input" name="purpose" rows="5" placeholder="Describe la actividad, clase, práctica o evento"></textarea>
                        </label>

                        <div style="margin-top:20px;display:flex;gap:12px;flex-wrap:wrap;">
                            <button class="btn btn-primary" type="submit">Enviar solicitud</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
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