<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Denuncias';

$trackingResult = null;

if (is_post()) {
    $formType = $_POST['form_type'] ?? 'complaint';

    if ($formType === 'complaint') {
        $category = trim($_POST['category'] ?? 'General');
        $priority = trim($_POST['priority'] ?? 'Media');
        $is_anonymous = !empty($_POST['is_anonymous']) ? 1 : 0;

        $full_name = $is_anonymous ? '' : trim($_POST['full_name'] ?? '');
        $email = $is_anonymous ? '' : trim($_POST['email'] ?? '');
        $phone = $is_anonymous ? '' : trim($_POST['phone'] ?? '');

        $subject = trim($_POST['subject'] ?? '');
        $incident_date = trim($_POST['incident_date'] ?? '');
        $faculty = trim($_POST['faculty'] ?? '');
        $complaint_type = trim($_POST['complaint_type'] ?? '');
        $description = trim($_POST['description'] ?? '');

        $evidence = null;
        if (function_exists('upload_document_file')) {
            $evidence = upload_document_file('evidence_file', 'docs/denuncias');
        } else {
            $evidence = upload_file('evidence_file', 'assets/uploads/denuncias');
        }

        $complaint_code = function_exists('generate_complaint_code')
            ? generate_complaint_code()
            : 'DEN-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 8));

        $status = 'Pendiente';

        $stmt = $conn->prepare("
            INSERT INTO complaints
            (
                complaint_code,
                category,
                priority,
                is_anonymous,
                full_name,
                email,
                phone,
                subject,
                incident_date,
                faculty,
                complaint_type,
                description,
                evidence_path,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if ($stmt) {
            $stmt->bind_param(
                'sssissssssssss',
                $complaint_code,
                $category,
                $priority,
                $is_anonymous,
                $full_name,
                $email,
                $phone,
                $subject,
                $incident_date,
                $faculty,
                $complaint_type,
                $description,
                $evidence,
                $status
            );

            if ($stmt->execute()) {
                flash('success', 'Tu denuncia fue enviada correctamente. Código de seguimiento: ' . $complaint_code);
            } else {
                flash('error', 'No fue posible registrar la denuncia.');
            }

            $stmt->close();
        } else {
            flash('error', 'No fue posible preparar la denuncia.');
        }

        redirect_to('/feflas_system_final/denuncias.php');
    }

    if ($formType === 'tracking') {
        $complaint_code = trim($_POST['complaint_code'] ?? '');

        if ($complaint_code !== '') {
            $stmt = $conn->prepare("SELECT * FROM complaints WHERE complaint_code = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param('s', $complaint_code);
                $stmt->execute();
                $result = $stmt->get_result();
                $trackingResult = $result ? $result->fetch_assoc() : null;
                $stmt->close();

                if (!$trackingResult) {
                    flash('error', 'No se encontró una denuncia con ese código.');
                }
            }
        }
    }
}

$complaints = q_all("
    SELECT *
    FROM complaints
    ORDER BY created_at DESC
    LIMIT 12
");

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Canal Seguro FEFLAS</span>
            <h1>Denuncias y reportes estudiantiles con seguimiento institucional</h1>
            <p>
                Reporta irregularidades, abusos o situaciones que afecten a tu facultad y al estudiantado desde un canal organizado, moderno y seguro.
            </p>
            <div class="news-hero-actions">
                <a href="#form-denuncia" class="btn btn-yellow">Realizar denuncia</a>
                <a href="#seguimiento" class="btn btn-outline">Consultar seguimiento</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Confidencialidad y trazabilidad</h3>
            <p>
                Puedes reportar de forma anónima o identificada, adjuntar evidencia y dar seguimiento con tu código único.
            </p>
        </div>
    </div>
</section>

<section class="section">
    <div class="container content-grid">
        <div>
            <?php if ($m = flash('success')): ?>
                <div class="alert success"><?= e($m) ?></div>
            <?php endif; ?>

            <?php if ($m = flash('error')): ?>
                <div class="alert error"><?= e($m) ?></div>
            <?php endif; ?>

            <div class="card" style="margin-bottom:20px; padding:20px;">
                <div class="section-title">
                    <h2 style="color:#0f172a;">Seguimiento de denuncia</h2>
                </div>

                <form method="POST" id="seguimiento">
                    <input type="hidden" name="form_type" value="tracking">

                    <div class="form-grid">
                        <label>Código de seguimiento
                            <input class="input" type="text" name="complaint_code" placeholder="Ej. DEN-20260404-AB12CD34" required>
                        </label>
                    </div>

                    <div style="margin-top:12px;">
                        <button class="btn btn-outline" type="submit">Consultar estado</button>
                    </div>
                </form>

                <?php if ($trackingResult): ?>
                    <div class="card" style="margin-top:20px; padding:18px; background:#f8fafc;">
                        <h3 style="margin-top:0; color:#0f172a;"><?= e($trackingResult['subject']) ?></h3>
                        <p><strong>Código:</strong> <?= e($trackingResult['complaint_code']) ?></p>
                        <p><strong>Estado:</strong>
                            <span class="badge <?= ($trackingResult['status'] === 'Resuelta' ? 'green' : ($trackingResult['status'] === 'Archivada' ? 'red' : 'blue')) ?>">
                                <?= e($trackingResult['status']) ?>
                            </span>
                        </p>
                        <p><strong>Categoría:</strong> <?= e($trackingResult['category']) ?></p>
                        <p><strong>Prioridad:</strong> <?= e($trackingResult['priority']) ?></p>
                        <p><strong>Facultad:</strong> <?= e($trackingResult['faculty']) ?></p>
                        <p><strong>Tipo de denuncia:</strong> <?= e($trackingResult['complaint_type']) ?></p>
                        <p><strong>Fecha:</strong> <?= e($trackingResult['created_at']) ?></p>

                        <?php if (!empty($trackingResult['admin_notes'])): ?>
                            <div class="note" style="margin-top:14px;">
                                <strong>Observaciones administrativas:</strong><br>
                                <?= nl2br(e($trackingResult['admin_notes'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card" style="margin-bottom:20px; padding:20px;">
                <div class="section-title">
                    <h2 style="color:#0f172a;">Denuncias recientes</h2>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Solicitante</th>
                                <th>Facultad</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($complaints): ?>
                            <?php foreach ($complaints as $c): ?>
                                <tr>
                                    <td><?= e(!empty($c['is_anonymous']) ? 'Anónimo' : $c['full_name']) ?></td>
                                    <td><?= e($c['faculty']) ?></td>
                                    <td><?= e($c['complaint_type']) ?></td>
                                    <td>
                                        <span class="badge <?= $c['status'] === 'Resuelta' ? 'green' : ($c['status'] === 'Archivada' ? 'red' : 'yellow') ?>">
                                            <?= e($c['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">No hay denuncias registradas todavía.</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <aside>
            <div class="card sidebar-card" id="form-denuncia">
                <h3>Nueva denuncia</h3>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="form_type" value="complaint">

                    <div class="form-grid">
                        <label>Categoría
                            <select name="category">
                                <option value="Académica">Académica</option>
                                <option value="Administrativa">Administrativa</option>
                                <option value="Disciplinaria">Disciplinaria</option>
                                <option value="Infraestructura">Infraestructura</option>
                                <option value="Servicios">Servicios</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </label>

                        <label>Prioridad
                            <select name="priority">
                                <option value="Baja">Baja</option>
                                <option value="Media" selected>Media</option>
                                <option value="Alta">Alta</option>
                                <option value="Urgente">Urgente</option>
                            </select>
                        </label>
                    </div>

                    <label style="display:flex;align-items:center;gap:10px;">
                        <input type="checkbox" name="is_anonymous" value="1" id="is_anonymous">
                        <span>Enviar de forma anónima</span>
                    </label>

                    <div id="identity-fields">
                        <div class="form-grid">
                            <label>Nombre completo
                                <input class="input" type="text" name="full_name">
                            </label>

                            <label>Correo electrónico
                                <input class="input" type="email" name="email">
                            </label>
                        </div>

                        <label>Teléfono
                            <input class="input" type="text" name="phone">
                        </label>
                    </div>

                    <div class="form-grid">
                        <label>Asunto
                            <input class="input" type="text" name="subject" required>
                        </label>

                        <label>Fecha del incidente
                            <input class="input" type="date" name="incident_date">
                        </label>
                    </div>

                    <div class="form-grid">
                        <label>Facultad / área
                            <input class="input" type="text" name="faculty" placeholder="Ej. Medicina, Ingeniería, Ciclo Básico">
                        </label>

                        <label>Tipo de denuncia
                            <input class="input" type="text" name="complaint_type" placeholder="Ej. Maltrato, cobro irregular, problema académico">
                        </label>
                    </div>

                    <label>Describe los hechos
                        <textarea class="input" name="description" rows="8" required></textarea>
                    </label>

                    <label>Adjuntar evidencia
                        <input class="input" type="file" name="evidence_file">
                    </label>

                    <div style="margin-top:18px;">
                        <button class="btn btn-primary" type="submit">Enviar denuncia</button>
                    </div>
                </form>
            </div>
        </aside>
    </div>
</section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const checkbox = document.getElementById('is_anonymous');
    const identityFields = document.getElementById('identity-fields');

    function toggleIdentity() {
        if (!checkbox || !identityFields) return;
        identityFields.style.display = checkbox.checked ? 'none' : 'block';
    }

    if (checkbox) {
        checkbox.addEventListener('change', toggleIdentity);
        toggleIdentity();
    }
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>