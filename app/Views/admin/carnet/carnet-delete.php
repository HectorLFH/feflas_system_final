<?php /* admin/carnet-delete.php - eliminar carnet */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    delete_card_item($id);
    flash('success', 'Carnet eliminado correctamente.');
}

redirect_to('/feflas_system_final/admin/carnets.php');