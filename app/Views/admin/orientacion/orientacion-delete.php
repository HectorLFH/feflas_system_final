<?php /* admin/orientacion-delete.php - eliminar recurso */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    delete_orientation_item($id);
    flash('success', 'Recurso eliminado correctamente.');
}

redirect_to('/feflas_system_final/admin/orientaciones.php');