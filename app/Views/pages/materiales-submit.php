<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
if (is_post()) {
    $stmt = $conn->prepare("INSERT INTO material_requests(full_name,student_id,phone,email,pickup_date,return_date,requested_items,description) VALUES(?,?,?,?,?,?,?,?)");
    $stmt->bind_param('ssssssss', $_POST['full_name'], $_POST['student_id'], $_POST['phone'], $_POST['email'], $_POST['pickup_date'], $_POST['return_date'], $_POST['requested_items'], $_POST['description']);
    if ($stmt->execute()) flash('success','Solicitud de materiales registrada.');
}
redirect_to('/feflas_system_final/materiales.php');
