<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';

require_admin();

$res = $conn->query("SELECT * FROM donation_reports ORDER BY id DESC");

include __DIR__ . '/../includes/header.php';
?>

<section class="section">
<div class="container">

<h1>Donaciones recibidas</h1>

<table class="table">
<tr>
<th>Nombre</th>
<th>Banco</th>
<th>Monto</th>
<th>Comprobante</th>
<th>Estado</th>
</tr>

<?php while($row = $res->fetch_assoc()): ?>
<tr>
<td><?= e($row['donor_name']) ?></td>
<td><?= e($row['bank_name']) ?></td>
<td>RD$ <?= number_format($row['amount'],2) ?></td>
<td>
<?php if($row['receipt_file']): ?>
<a href="/feflas_system_final/<?= e($row['receipt_file']) ?>" target="_blank">Ver</a>
<?php endif; ?>
</td>
<td><?= e($row['status']) ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>
</section>

<?php include __DIR__ . '/../includes/footer.php'; ?> 