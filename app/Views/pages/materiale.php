<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Solicitud de materiales didácticos';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <h1>Solicitud de materiales didácticos</h1>
    <p>Proyectores, batas de laboratorio, libros y otros materiales para actividades académicas.</p>
  </div>
</section>

<section class="section"><div class="container two-col">
  <div class="card" style="padding:20px">
    <div class="section-title"><h2>Solicitar materiales</h2></div>
    <form method="post" action="/feflas_system_final/materiales-submit.php">
      <div class="form-grid">
        <label>Nombre completo<input class="input" name="full_name" required></label>
        <label>Carnet estudiantil<input class="input" name="student_id" required></label>
      </div>
      <div class="form-grid">
        <label>Celular<input class="input" name="phone" required></label>
        <label>Correo<input class="input" type="email" name="email" required></label>
      </div>
      <div class="form-grid">
        <label>Fecha de recogida<input class="input" type="date" name="pickup_date"></label>
        <label>Fecha de devolución<input class="input" type="date" name="return_date"></label>
      </div>
      <label>Materiales solicitados
        <select name="requested_items">
          <option>Proyector</option><option>Batas de laboratorio</option><option>Libros</option><option>Equipos de oficina</option><option>Material gastable</option>
        </select>
      </label>
      <label>Descripción<textarea name="description"></textarea></label>
      <button class="btn btn-primary">Enviar solicitud</button>
    </form>
  </div>
  <aside class="card sidebar-card">
    <h3>Normas de uso</h3>
    <ul>
      <li>El préstamo es por tiempo limitado y sujeto a disponibilidad.</li>
      <li>Todo material debe usarse con fines académicos.</li>
      <li>En caso de daño o pérdida, el solicitante responde por la reposición.</li>
    </ul>
  </aside>
</div></section>

<?php include __DIR__ . '/includes/footer.php'; ?>
