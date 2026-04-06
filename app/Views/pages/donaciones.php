<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';

$pageTitle = 'Donaciones FEFLAS';

if (is_post()) {

    $file = upload_file('receipt', 'assets/uploads/comprobantes');

    global $conn;

    $name = $conn->real_escape_string($_POST['name']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $bank = $conn->real_escape_string($_POST['bank']);
    $amount = (float)$_POST['amount'];
    $ref = $conn->real_escape_string($_POST['reference']);

    $conn->query("
        INSERT INTO donation_reports (donor_name, donor_phone, bank_name, amount, reference_number, receipt_file)
        VALUES ('$name','$phone','$bank',$amount,'$ref','$file')
    ");

    flash('success','Comprobante enviado. Será validado por el equipo.');
    redirect_to('/feflas_system_final/donaciones.php');
}

include __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <h1>Apoya a FEFLAS</h1>
    <p>Tu aporte fortalece el movimiento estudiantil.</p>
  </div>
</section>

<section class="section" >
<div class="container content-grid">

<!-- PAYPAL -->
<div class="card"  style="padding:20px">
  <img src="/feflas_system_final/assets/img/cuentas.png" alt="cuentas">
  <h1>Donar con PayPal</h1>
  <form action="https://www.paypal.com/donate" method="post" target="_blank">
    <input type="hidden" name="hosted_button_id" value="2G9LA59NSAHLC" />
    <button class="btn btn-yellow"><h2>Donar ahora</h2></button>
    
  </form>
</div>

<!-- TRANSFERENCIAS -->
<div class="card" style="padding:20px">
  <img src="/feflas_system_final/assets/img/transferencia.png" alt="cuentas">
  <h3>Transferencias bancarias</h3>

  <p><strong>Banreservas</strong><br>
  Cuenta: 9601750229<br>
  Titular: Hector Luis Francisco Gutierrez</p>

  <p><strong>BHD</strong><br>
  Cuenta: 32766300017<br>
  Titular: Hector Francisco</p>

  <p><strong>Banco Popular</strong><br>
  Cuenta: 799323027<br>
  Para validar, enviar cédula al WhatsApp:<br>
  <a href="https://wa.me/18299720858" target="_blank">829-972-0858</a></p>
</div>

<!-- FORMULARIO -->
<div class="card" style="padding:20px">
  <h3>Reportar transferencia</h3>

  <?php if ($msg = flash('success')): ?>
    <p style="color:green"><?= e($msg) ?></p>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <input class="input" type="text" name="name" placeholder="Nombre completo" required>
    <input class="input" type="text" name="phone" placeholder="Teléfono" required>

    <select class="input" name="bank">
      <option>Banreservas</option>
      <option>BHD</option>
      <option>Popular</option>
    </select>

    <input class="input" type="number" name="amount" placeholder="Monto" required>
    <input class="input" type="text" name="reference" placeholder="Número de referencia">

    <label>Subir comprobante</label>
    <input type="file" name="receipt" required>

    <button class="btn btn-primary">Enviar comprobante</button>
  </form>
</div>

</div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
