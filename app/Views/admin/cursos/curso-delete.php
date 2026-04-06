<?php /* admin/curso-delete.php - eliminar curso */ ?>
<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/data.php';

require_admin();

$id = isset($_GET['id']) ? (int)$id = $_GET['id'] : 0;

if ($id > 0) {
    delete_online_course($id);
    flash('success', 'Curso eliminado correctamente.');
}

redirect_to('/feflas_system_final/admin/cursos-online.php');