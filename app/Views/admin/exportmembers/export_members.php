<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=miembros_feflas.csv');
$out = fopen('php://output', 'w');
fputcsv($out, ['Nombre','Facultad','Carrera','Email','Teléfono','Código']);
$res = $conn->query("SELECT * FROM members ORDER BY approved_at DESC");
while ($row = $res->fetch_assoc()) {
    fputcsv($out, [$row['full_name'],$row['faculty'],$row['career'],$row['email'],$row['phone'],$row['card_code']]);
}
fclose($out);
exit;
