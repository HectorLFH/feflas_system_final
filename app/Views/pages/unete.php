<?php /* unete.php - afiliacion premium FEFLAS */ ?>
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Únete a FEFLAS';

if (is_post()) {
    $uploadedPhoto = upload_document_file('photo_file', 'assets/uploads/unete');

    $ok = save_join_request([
        'full_name' => $_POST['full_name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'identity_number' => $_POST['identity_number'] ?? '',
        'faculty' => $_POST['faculty'] ?? '',
        'degree_program' => $_POST['degree_program'] ?? '',
        'category' => $_POST['category'] ?? 'Militante',
        'motivation' => $_POST['motivation'] ?? '',
    ], $uploadedPhoto);

    if ($ok) {
        flash('success', 'Tu solicitud fue enviada correctamente. Muy pronto será revisada por el equipo FEFLAS.');
    } else {
        flash('error', 'No fue posible registrar tu solicitud.');
    }

    redirect_to('/feflas_system_final/unete.php');
}

include __DIR__ . '/includes/header.php';
?>

<div class="news-page-premium">
<section class="news-premium-hero">
    <div class="container news-premium-grid">
        <div>
            <span class="news-chip">Únete a FEFLAS</span>
            <h1>Forma parte del Frente Estudiantil Flavio Suero</h1>
            <p>
                Completa tu solicitud de afiliación, elige tu categoría y sube tu foto para el proceso de validación y carnetización.
            </p>
            <div class="news-hero-actions">
                <a href="#form-unete" class="btn btn-yellow">Completar solicitud</a>
            </div>
        </div>

        <div class="news-highlight-card">
            <h3>Participa y representa</h3>
            <p>
                Da el paso para integrarte al movimiento estudiantil con una solicitud moderna, clara y profesional.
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

            <div class="card" style="padding:24px;" id="form-unete">
                <div class="section-title">
                    <h2 style="color:#0f172a;">Solicitud de afiliación</h2>
                    <p>Completa tu información para iniciar el proceso.</p>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <div class="form-grid">
                        <label>Nombre completo
                            <input class="input" type="text" name="full_name" required>
                        </label>

                        <label>Categoría
                            <select name="category" required>
                                <option value="Militante">Militante</option>
                                <option value="Directiva">Directiva</option>
                            </select>
                        </label>
                    </div>

                    <div class="form-grid">
                        <label>Correo electrónico
                            <input class="input" type="email" name="email">
                        </label>

                        <label>Teléfono
                            <input class="input" type="text" name="phone" required>
                        </label>
                    </div>

                    <div class="form-grid">
                        <label>Cédula / documento
                            <input class="input" type="text" name="identity_number">
                        </label>

                        <label>Facultad
                            <input class="input" type="text" name="faculty" placeholder="Ej. Ciencias de la Salud">
                        </label>
                    </div>

                    <label>Carrera
                        <input class="input" type="text" name="degree_program" placeholder="Ej. Medicina, Informática, Derecho">
                    </label>

                    <label>Motivación / mensaje
                        <textarea class="input" name="motivation" rows="7" placeholder="Cuéntanos por qué deseas formar parte de FEFLAS"></textarea>
                    </label>

                    <label>Foto para carnet
                        <input class="input" type="file" name="photo_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                    </label>

                    <div style="margin-top:18px;">
                        <button class="btn btn-primary" type="submit">Enviar solicitud</button>
                    </div>
                </form>
            </div>
        </div>

        <aside>
            <div class="card sidebar-card">
                <h3>¿Qué ocurre después?</h3>
                <p>Tu solicitud será revisada por el equipo FEFLAS.</p>
                <p>Si es aprobada, podrás pasar al proceso de carnetización y registro institucional.</p>
            </div>

            <div class="card sidebar-card" style="margin-top:16px;">
                <h3>Categorías disponibles</h3>
                <p><strong>Militante:</strong> Participación activa en actividades, jornadas y apoyo organizativo.</p>
                <p><strong>Directiva:</strong> Integración en funciones organizativas y de representación interna.</p>
            </div>
        </aside>
    </div>
</section>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>