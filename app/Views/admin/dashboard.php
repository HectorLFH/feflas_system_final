<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/data.php';

$module = $_GET['module'] ?? 'dashboard';
/* ===== DEFINIR ACTION GLOBAL ===== */
$action = isset($_POST['action']) 
    ? trim($_POST['action']) 
    : (isset($_GET['action']) ? trim($_GET['action']) : '');

function post($key) {
    return trim($_POST[$key] ?? '');
}

function go($module) {
    redirect_to('/feflas_system_final/admin/index.php?module=' . urlencode($module));
}

if (is_post()) {
    $action = $_POST['action'] ?? '';

    if ($action === 'create_news') {
        $title = post('title');
        $slug = slugify($title . '-' . time());
        $cat = post('category');
        $excerpt = post('excerpt');
        $body = post('body');
        $featured = isset($_POST['featured']) ? 1 : 0;
        $img = upload_file('image');

        $stmt = $conn->prepare("INSERT INTO news(title,slug,category,excerpt,body,image_path,featured) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param('ssssssi', $title, $slug, $cat, $excerpt, $body, $img, $featured);
        $stmt->execute();
        flash('success', 'Noticia creada.');
        go('news');
    }

    if ($action === 'create_event') {
        $title = post('title');
        $type = post('type');
        $loc = post('location');
        $sd = post('start_date');
        $ed = post('end_date');
        $excerpt = post('excerpt');
        $desc = post('description');
        $status = post('status');
        $img = upload_file('image');

        $stmt = $conn->prepare("INSERT INTO events(title,type,location,start_date,end_date,excerpt,description,image_path,status) VALUES(?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param('sssssssss', $title, $type, $loc, $sd, $ed, $excerpt, $desc, $img, $status);
        $stmt->execute();
        flash('success', 'Evento creado.');
        go('events');
    }

    if ($action === 'create_board') {
        $name = post('name');
        $role = post('role');
        $faculty = post('faculty');
        $phone = post('phone');
        $email = post('email');
        $national = isset($_POST['national']) ? 1 : 0;
        $photo = upload_file('photo');

        $stmt = $conn->prepare("INSERT INTO board_members(name,role,faculty,phone,email,photo_path,national) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param('ssssssi', $name, $role, $faculty, $phone, $email, $photo, $national);
        $stmt->execute();
        flash('success', 'Miembro de directiva agregado.');
        go('board');
    }

    if ($action === 'create_branch') {
        $city = post('city');
        $address = post('address');
        $phone = post('phone');
        $email = post('email');
        $members = (int)($_POST['members_count'] ?? 0);
        $notes = post('notes');

        $stmt = $conn->prepare("INSERT INTO branches(city,address,phone,email,members_count,notes) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param('ssssis', $city, $address, $phone, $email, $members, $notes);
        $stmt->execute();
        flash('success', 'Sucursal agregada.');
        go('branches');
    }

    if ($action === 'create_book') {
        $title = post('title');
        $author = post('author');
        $price = (float)($_POST['price'] ?? 0);
        $mode = post('mode');
        $description = post('description');
        $download = post('download_url');
        $image = upload_file('image');

        $stmt = $conn->prepare("INSERT INTO books(title,author,price,mode,description,image_path,download_url) VALUES(?,?,?,?,?,?,?)");
        $stmt->bind_param('ssdssss', $title, $author, $price, $mode, $description, $image, $download);
        $stmt->execute();
        flash('success', 'Libro agregado.');
        go('books');
    }

    if ($action === 'create_task') {
        $title = post('title');
        $due = post('due_date');
        $assigned = post('assigned_to');
        $status = post('status');

        $stmt = $conn->prepare("INSERT INTO tasks(title,due_date,assigned_to,status) VALUES(?,?,?,?)");
        $stmt->bind_param('ssss', $title, $due, $assigned, $status);
        $stmt->execute();
        flash('success', 'Tarea creada.');
        go('tasks');
    }

    if ($action === 'create_doc') {
        $title = post('title');
        $category = post('category');
        $description = post('description');
        $file = upload_file('file', 'docs');

        $stmt = $conn->prepare("INSERT INTO orientation_docs(title,category,description,file_path) VALUES(?,?,?,?)");
        $stmt->bind_param('ssss', $title, $category, $description, $file);
        $stmt->execute();
        flash('success', 'Documento agregado.');
        go('docs');
    }

    if ($action === 'delete') {
        $table = $_POST['table'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        $allowed = ['news', 'events', 'board_members', 'branches', 'books', 'tasks', 'orientation_docs'];

        if (in_array($table, $allowed, true)) {
            $conn->query("DELETE FROM {$table} WHERE id = {$id}");
            flash('success', 'Registro eliminado.');
        }

        go($_POST['module'] ?? 'dashboard');
    }

}


    /* ===== REVIEW JOIN REQUESTS ===== */
if (is_post() && ($_POST['action'] ?? '') === 'review_join') {
    $id = (int)($_POST['id'] ?? 0);
    $decision = trim($_POST['decision'] ?? '');

    if ($id > 0 && in_array($decision, ['Aprobada', 'Rechazada'], true)) {
        $request = q_one("SELECT * FROM join_requests WHERE id = {$id} LIMIT 1");

        if ($request) {
            $decisionEsc = $conn->real_escape_string($decision);

            $conn->query("
                UPDATE join_requests
                SET status = '{$decisionEsc}'
                WHERE id = {$id}
            ");

            if ($decision === 'Aprobada') {
                $full_name = $conn->real_escape_string(trim($request['full_name'] ?? ''));
                $faculty = $conn->real_escape_string(trim($request['faculty'] ?? ''));
                $degree_program = $conn->real_escape_string(trim($request['degree_program'] ?? ''));
                $email = $conn->real_escape_string(trim($request['email'] ?? ''));
                $phone = $conn->real_escape_string(trim($request['phone'] ?? ''));
                $category = $conn->real_escape_string(trim($request['category'] ?? 'Militante'));

                $existingMember = q_one("
                    SELECT id
                    FROM members
                    WHERE full_name = '{$full_name}'
                      AND (email = '{$email}' OR phone = '{$phone}')
                    LIMIT 1
                ");

                if (!$existingMember) {
                    $cardCode = function_exists('generate_member_code')
                        ? generate_member_code('FEFLAS')
                        : ('FEFLAS-' . date('Y') . '-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 6)));

                    $cardCode = $conn->real_escape_string($cardCode);

                    // Compatibilidad: intenta con degree_program, y si falla usa career
                    $insertOk = $conn->query("
                        INSERT INTO members
                        (full_name, faculty, degree_program, email, phone, category, card_code, approved_at)
                        VALUES
                        ('{$full_name}', '{$faculty}', '{$degree_program}', '{$email}', '{$phone}', '{$category}', '{$cardCode}', NOW())
                    ");

                    if (!$insertOk) {
                        $conn->query("
                            INSERT INTO members
                            (full_name, faculty, career, email, phone, category, card_code, approved_at)
                            VALUES
                            ('{$full_name}', '{$faculty}', '{$degree_program}', '{$email}', '{$phone}', '{$category}', '{$cardCode}', NOW())
                        ");
                    }
                }

                flash('success', 'Solicitud aprobada correctamente.');
            } else {
                flash('success', 'Solicitud rechazada correctamente.');
            }
        } else {
            flash('error', 'No se encontró la solicitud.');
        }
    } else {
        flash('error', 'Acción no válida.');
    }

    redirect_to('/feflas_system_final/admin/index.php?module=members');
    
}

if ($action === 'review_join') {
    $id = (int)($_POST['id'] ?? 0);
    $decision = trim($_POST['decision'] ?? '');

    if ($id <= 0 || !in_array($decision, ['Aprobada', 'Rechazada'], true)) {
        flash('error', 'Acción no válida.');
        go('members');
    }

    $jr = q_one("SELECT * FROM join_requests WHERE id = {$id} LIMIT 1");

    if (!$jr) {
        flash('error', 'No se encontró la solicitud.');
        go('members');
    }

    if ($decision === 'Aprobada') {
        $fullName = trim($jr['full_name'] ?? '');
        $faculty = trim($jr['faculty'] ?? '');
        $degreeProgram = trim($jr['degree_program'] ?? '');
        $email = trim($jr['email'] ?? '');
        $phone = trim($jr['phone'] ?? '');
        $photoPath = trim($jr['photo_path'] ?? '');
        $category = trim($jr['category'] ?? 'Militante');

        $fullNameEsc = $conn->real_escape_string($fullName);
        $facultyEsc = $conn->real_escape_string($faculty);
        $degreeProgramEsc = $conn->real_escape_string($degreeProgram);
        $emailEsc = $conn->real_escape_string($email);
        $phoneEsc = $conn->real_escape_string($phone);
        $photoPathEsc = $conn->real_escape_string($photoPath);
        $categoryEsc = $conn->real_escape_string($category);

        $existingMember = q_one("
            SELECT id
            FROM members
            WHERE full_name = '{$fullNameEsc}'
              AND (
                email = '{$emailEsc}'
                OR phone = '{$phoneEsc}'
              )
            LIMIT 1
        ");

        if (!$existingMember) {
            $code = function_exists('generate_member_code')
                ? generate_member_code('FEFLAS')
                : ('FEFLAS-' . date('Y') . '-' . strtoupper(substr(md5(uniqid((string)mt_rand(), true)), 0, 6)));

            $codeEsc = $conn->real_escape_string($code);

            $stmt = $conn->prepare("
                INSERT INTO members
                (full_name, faculty, degree_program, email, phone, photo_path, category, card_code, approved_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ");

            if ($stmt) {
                $stmt->bind_param(
                    'ssssssss',
                    $fullName,
                    $faculty,
                    $degreeProgram,
                    $email,
                    $phone,
                    $photoPath,
                    $category,
                    $code
                );

                $inserted = $stmt->execute();
                $stmt->close();

                // Compatibilidad con tablas viejas que aún usan career
                if (!$inserted) {
                    $stmt = $conn->prepare("
                        INSERT INTO members
                        (full_name, faculty, career, email, phone, photo_path, category, card_code, approved_at)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
                    ");

                    if ($stmt) {
                        $stmt->bind_param(
                            'ssssssss',
                            $fullName,
                            $faculty,
                            $degreeProgram,
                            $email,
                            $phone,
                            $photoPath,
                            $category,
                            $code
                        );
                        $stmt->execute();
                        $stmt->close();
                    }
                }
            }

            // Fase 2: crear carnet automático si existen las funciones
            if (function_exists('create_card_from_join_request')) {
                create_card_from_join_request($id);
            }
        }
    }

    $stmt = $conn->prepare("UPDATE join_requests SET status = ? WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param('si', $decision, $id);
        $stmt->execute();
        $stmt->close();
    }

    flash('success', 'Solicitud actualizada correctamente.');
    go('members');
}

if ($action === 'update_status') {
    $table = $_POST['table'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $status = trim($_POST['status'] ?? '');
    $allowed = ['complaints', 'material_requests'];

    if (in_array($table, $allowed, true)) {
        $stmt = $conn->prepare("UPDATE {$table} SET status = ? WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param('si', $status, $id);
            $stmt->execute();
            $stmt->close();
            flash('success', 'Estado actualizado.');
        }
    }

    go($_POST['module'] ?? 'dashboard');

    /**if ($action === 'review_join') {
        $id = (int)($_POST['id'] ?? 0);
        $decision = post('decision');

        if ($decision === 'Aprobado') {
            $jr = q_one("SELECT * FROM join_requests WHERE id = {$id}");
            if ($jr) {
                $full = $jr['first_name'] . ' ' . $jr['last_name'];
                $code = 'FEF-' . str_pad((string)$id, 5, '0', STR_PAD_LEFT) . '-' . date('Y');
                $stmt = $conn->prepare("INSERT INTO members(full_name,faculty,career,email,phone,photo_path,card_code,approved_at) VALUES(?,?,?,?,?,?,?,NOW())");
                $stmt->bind_param('sssssss', $full, $jr['faculty'], $jr['career'], $jr['email'], $jr['phone'], $jr['photo_path'], $code);
                $stmt->execute();
            }
        }

        $stmt = $conn->prepare("UPDATE join_requests SET status = ? WHERE id = ?");
        $stmt->bind_param('si', $decision, $id);
        $stmt->execute();
        flash('success', 'Solicitud actualizada.');
        go('members');
    }*/

    /*if ($action === 'update_status') {
        $table = $_POST['table'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        $status = post('status');
        $allowed = ['complaints', 'material_requests'];

        if (in_array($table, $allowed, true)) {
            $stmt = $conn->prepare("UPDATE {$table} SET status = ? WHERE id = ?");
            $stmt->bind_param('si', $status, $id);
            $stmt->execute();
            flash('success', 'Estado actualizado.');
        }

        go($_POST['module'] ?? 'dashboard');
    }
}*/
}
$flash = flash('success');
$isAdminPanel = true;
include __DIR__ . '/../includes/header.php';

$counts = [
    'solicitudes' => count_table('join_requests'),
    'miembros' => count_table('members'),
    'noticias' => count_table('news'),
    'eventos' => count_table('events'),
];

?>
<div class="container admin-layout">
  <aside class="admin-sidebar">
    <div class="hero-mini">
      <strong><?= e($_SESSION['admin_name']) ?></strong><br>
      <span class="small-text" style="color:#fff">Panel administrativo FEFLAS</span>
    </div>
    <div style="margin-top:14px">
      <?php
      $links = [
        'dashboard' => 'Dashboard',
        'members' => 'Solicitudes y miembros',
        'news' => 'Noticias',
        'events' => 'Eventos',
        'board' => 'Directiva',
        'branches' => 'Sucursales',
        'complaints' => 'Denuncias',
        'materials' => 'Materiales',
        'books' => 'Libros',
        'tasks' => 'Tareas',
        'docs' => 'Documentos',
        'donations' => 'Donaciones'
      ];
      foreach ($links as $k => $v): ?>
        <a class="<?= $module === $k ? 'active' : '' ?>" href="/feflas_system_final/admin/index.php?module=<?= $k ?>"><?= e($v) ?></a>
      <?php endforeach; ?>
    </div>
  </aside>

  <main class="admin-main">
    <?php if ($flash): ?>
      <div class="alert success"><?= e($flash) ?></div>
    <?php endif; ?>

    <?php if ($module === 'dashboard'): ?>
      <div class="columns-3">
        <div class="stat blue"><b><?= $counts['solicitudes'] ?></b>Solicitudes</div>
        <div class="stat green"><b><?= $counts['miembros'] ?></b>Miembros aprobados</div>
        <div class="stat yellow"><b><?= $counts['noticias'] + $counts['eventos'] ?></b>Noticias y eventos</div>
      </div>

      <div class="card">
        <div class="section-title"><h2>Resumen operativo</h2></div>
        <div class="cards-3">
          <div class="card sidebar-card" style="box-shadow:none">
            <h3>Denuncias</h3>
            <p><?= count_table('complaints') ?> registradas</p>
          </div>

          <div class="card sidebar-card" style="box-shadow:none">
            <h3>Materiales</h3>
            <p><?= count_table('material_requests') ?> solicitudes</p>
          </div>

          <div class="card sidebar-card" style="box-shadow:none">
            <h3>Libros</h3>
            <p><?= count_table('books') ?> en catálogo</p>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="section-title"><h2>Módulos estratégicos</h2>
        </div>
        

      <div class="card sidebar-card" style="box-shadow:none">

<h3>Eventos</h3>
  <p>Administra la agenda premium de actividades, jornadas, charlas y encuentros FEFLAS.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/eventos.php">Abrir módulo</a>
</div>


<div class="card sidebar-card" style="box-shadow:none">
  <h3>Denuncias</h3>
  <p>Administra reportes, evidencias, seguimiento, prioridades y estados institucionales.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/denuncias.php">Abrir módulo</a>
</div>

<div class="card sidebar-card" style="box-shadow:none">
  <h3>Desarrollador</h3>
  <p>Administra el perfil premium del creador del sistema y su presentación profesional tipo Silicon Valley.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/developer.php">Abrir módulo</a>
</div>

<div class="card sidebar-card" style="box-shadow:none">
  <h3>Red Social</h3>
  <p>Gestiona publicaciones, campañas, videos y contenido social institucional.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/red-social.php">Abrir módulo</a>
</div>

<div class="card sidebar-card" style="box-shadow:none">
  <h3>Carnets</h3>
  <p>Administra carnets digitales, códigos QR, fotos y miembros institucionales.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/carnets.php">Abrir módulo</a>
</div>

<div class="card sidebar-card" style="box-shadow:none">
  <h3>Descargas</h3>
  <p>Gestiona el centro premium de recursos, formularios y documentos FEFLAS.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/descargas.php">Abrir módulo</a>
</div>

<div class="card sidebar-card" style="box-shadow:none">
  <h3>Únete</h3>
  <p>Gestiona solicitudes de afiliación, categorías y fotos para carnetización.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/unete.php">Abrir módulo</a>
</div>

      <div class="card sidebar-card" style="box-shadow:none">
  <h3>Libros</h3>
  <p>Administra el catálogo premium de libros para venta, intercambio y acceso gratuito.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/libros.php">Abrir módulo</a>
</div>
      </div>
        <div class="cards-3">
          <div class="card sidebar-card" style="box-shadow:none">
            <h3>Directiva</h3>
            <p>Administra miembros, cargos, categorías, fotos y perfiles institucionales.</p>
            <a class="btn btn-primary" href="/feflas_system_final/admin/directiva.php">Abrir módulo</a>
          </div>

          <div class="card sidebar-card" style="box-shadow:none">
  <h3>Orientaciones</h3>
  <p>Administra guías, pensum, manuales, mapas, procesos académicos y documentos de apoyo estudiantil.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/orientaciones.php">Abrir módulo</a>
</div>


<div class="card sidebar-card" style="box-shadow:none">
  <h3>Noticias</h3>
  <p>Gestiona publicaciones, categorías, imágenes y noticias destacadas.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/noticias.php">Abrir módulo</a>
</div>


          <div class="card sidebar-card" style="box-shadow:none">
  <h3>Materiales</h3>
  <p>Administra catálogo, disponibilidad, reservas, horarios y control de entrega de equipos y materiales.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/materiales.php">Abrir módulo</a>
    </div>
          <div class="card sidebar-card" style="box-shadow:none">

          <h3>Periódico</h3>
  <p>Gestiona editoriales, reportajes, columnas, comunicados y especiales del periódico FEFLAS.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/periodico.php">Abrir módulo</a>
</div>


</div>  <div class="card sidebar-card" style="box-shadow:none">

            <h3>Transmisión en vivo</h3>
            <p>Administra el video activo, estado LIVE, miniatura, historial y programación.</p>
            <a class="btn btn-primary" href="/feflas_system_final/admin/live.php">Abrir panel</a>
          </div>

          <div class="card sidebar-card" style="box-shadow:none">
  <h3>Cursos Online</h3>
  <p>Administra cursos, sesiones en vivo, videos grabados y materiales descargables desde una sola plataforma.</p>
  <a class="btn btn-primary" href="/feflas_system_final/admin/cursos-online.php">Abrir módulo</a>
</div>

          <div class="card sidebar-card" style="box-shadow:none">
            <h3>Donaciones</h3>
            <p>Gestiona reportes, comprobantes y seguimiento de aportes recibidos.</p>
            <a class="btn btn-primary" href="/feflas_system_final/admin/donaciones.php">Abrir módulo</a>
          </div>
        </div>
      </div>

      </div>
    <?php endif; ?>

    <?php if ($module === 'members'): ?>
  <div class="card" style="padding:20px; margin-bottom:20px;">
    <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
      <div>
        <h2>Solicitudes para unirse</h2>
        <p style="margin:0;color:#64748b;">Revisa, aprueba o rechaza nuevas solicitudes de afiliación a FEFLAS.</p>
      </div>
      <span class="badge blue"><?= count(q_all("SELECT * FROM join_requests")) ?> solicitudes</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Foto</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Facultad</th>
            <th>Carrera</th>
            <th>Contacto</th>
            <th>Estado</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php $joinRequests = q_all("SELECT * FROM join_requests ORDER BY created_at DESC"); ?>
          <?php if ($joinRequests): ?>
            <?php foreach ($joinRequests as $r): ?>
              <tr>
                <td>
                  <?php if (!empty($r['photo_path'])): ?>
                    <img
                      src="/feflas_system_final/<?= e($r['photo_path']) ?>"
                      alt="<?= e($r['full_name'] ?? '') ?>"
                      style="width:60px;height:60px;object-fit:cover;border-radius:12px;"
                    >
                  <?php else: ?>
                    —
                  <?php endif; ?>
                </td>
                <td>
                  <strong><?= e($r['full_name'] ?? '') ?></strong>
                  <?php if (!empty($r['identity_number'])): ?>
                    <div class="small-text"><?= e($r['identity_number']) ?></div>
                  <?php endif; ?>
                </td>
                <td><?= e($r['category'] ?? 'Militante') ?></td>
                <td><?= e($r['faculty'] ?? '') ?></td>
                <td><?= e($r['degree_program'] ?? '') ?></td>
                <td>
                  <?= e($r['phone'] ?? '') ?>
                  <?php if (!empty($r['email'])): ?>
                    <br><span class="small-text"><?= e($r['email']) ?></span>
                  <?php endif; ?>
                </td>
                <td>
                  <span class="badge <?= ($r['status'] ?? '') === 'Aprobada' ? 'green' : (($r['status'] ?? '') === 'Rechazada' ? 'red' : 'yellow') ?>">
                    <?= e($r['status'] ?? 'Pendiente') ?>
                  </span>
                </td>
                <td class="actions">
                  <form method="post">
                    <input type="hidden" name="action" value="review_join">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <input type="hidden" name="decision" value="Aprobada">
                    <button class="btn btn-green small">Aprobar</button>
                  </form>

                  <form method="post">
                    <input type="hidden" name="action" value="review_join">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <input type="hidden" name="decision" value="Rechazada">
                    <button class="btn btn-outline small">Rechazar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8">No hay solicitudes registradas todavía.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card" style="padding:20px;">
    <div class="section-title" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
      <div>
        <h2>Miembros aprobados</h2>
        <p style="margin:0;color:#64748b;">Relación de miembros ya aprobados y habilitados dentro del sistema.</p>
      </div>
      <a class="btn btn-outline small" href="/feflas_system_final/admin/export_members.php">Exportar CSV</a>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nombre</th>
            <th>Facultad</th>
            <th>Carrera</th>
            <th>Código</th>
            <th>Aprobado</th>
          </tr>
        </thead>
        <tbody>
          <?php $approvedMembers = q_all("SELECT * FROM members ORDER BY approved_at DESC"); ?>
          <?php if ($approvedMembers): ?>
            <?php foreach ($approvedMembers as $m): ?>
              <tr>
                <td><?= e($m['full_name'] ?? '') ?></td>
                <td><?= e($m['faculty'] ?? '') ?></td>
                <td><?= e($m['degree_program'] ?? ($m['career'] ?? '')) ?></td>
                <td><?= e($m['card_code'] ?? '') ?></td>
                <td><?= e($m['approved_at'] ?? '') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5">No hay miembros aprobados todavía.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

    <?php if ($module === 'news'): ?>
      <div class="card"><div class="section-title"><h2>Crear noticia</h2></div>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="create_news">
          <div class="form-grid">
            <label>Título<input class="input" name="title" required></label>
            <label>Categoría<input class="input" name="category" required></label>
          </div>
          <label>Extracto<textarea name="excerpt"></textarea></label>
          <label>Contenido<textarea name="body"></textarea></label>
          <div class="form-grid">
            <label>Imagen<input class="input" type="file" name="image" accept="image/*"></label>
            <label><span>Destacada</span><input type="checkbox" name="featured" value="1"></label>
          </div>
          <button class="btn btn-primary">Guardar noticia</button>
        </form>
      </div>

      <div class="card"><div class="section-title"><h2>Noticias registradas</h2></div>
        <div class="table-wrap"><table><thead><tr><th>Título</th><th>Categoría</th><th>Fecha</th><th></th></tr></thead><tbody>
          <?php foreach (q_all("SELECT * FROM news ORDER BY created_at DESC") as $n): ?>
            <tr>
              <td><?= e($n['title']) ?></td>
              <td><?= e($n['category']) ?></td>
              <td><?= e($n['created_at']) ?></td>
              <td class="actions"><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="table" value="news"><input type="hidden" name="module" value="news"><input type="hidden" name="id" value="<?= $n['id'] ?>"><button class="btn btn-outline small" data-confirm="¿Eliminar noticia?">Eliminar</button></form></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table></div>
      </div>
    <?php endif; ?>

    <?php if ($module === 'events'): ?>
      <div class="card"><div class="section-title"><h2>Crear evento</h2></div>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="create_event">
          <div class="form-grid">
            <label>Título<input class="input" name="title" required></label>
            <label>Tipo<input class="input" name="type" required></label>
          </div>
          <div class="form-grid">
            <label>Ubicación<input class="input" name="location"></label>
            <label>Estado<select name="status"><option>Próximo</option><option>Confirmado</option><option>Finalizado</option></select></label>
          </div>
          <div class="form-grid">
            <label>Fecha inicio<input class="input" type="date" name="start_date" required></label>
            <label>Fecha fin<input class="input" type="date" name="end_date"></label>
          </div>
          <label>Extracto<textarea name="excerpt"></textarea></label>
          <label>Descripción<textarea name="description"></textarea></label>
          <label>Imagen<input class="input" type="file" name="image" accept="image/*"></label>
          <button class="btn btn-primary">Guardar evento</button>
        </form>
      </div>

      <div class="card"><div class="section-title"><h2>Eventos registrados</h2></div>
        <div class="table-wrap"><table><thead><tr><th>Título</th><th>Tipo</th><th>Fecha</th><th>Estado</th><th></th></tr></thead><tbody>
          <?php foreach (q_all("SELECT * FROM events ORDER BY start_date DESC") as $e): ?>
            <tr>
              <td><?= e($e['title']) ?></td>
              <td><?= e($e['type']) ?></td>
              <td><?= e($e['start_date']) ?></td>
              <td><?= e($e['status']) ?></td>
              <td class="actions"><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="table" value="events"><input type="hidden" name="module" value="events"><input type="hidden" name="id" value="<?= $e['id'] ?>"><button class="btn btn-outline small" data-confirm="¿Eliminar evento?">Eliminar</button></form></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table></div>
      </div>
    <?php endif; ?>

    <?php if ($module === 'board'): ?>
      <div class="card"><div class="section-title"><h2>Agregar directiva</h2></div>
        <form method="post" enctype="multipart/form-data">
          <input type="hidden" name="action" value="create_board">
          <div class="form-grid">
            <label>Nombre<input class="input" name="name" required></label>
            <label>Cargo<input class="input" name="role" required></label>
          </div>
          <div class="form-grid">
            <label>Facultad<input class="input" name="faculty"></label>
            <label>Teléfono<input class="input" name="phone"></label>
          </div>
          <div class="form-grid">
            <label>Correo<input class="input" type="email" name="email"></label>
            <label>Foto<input class="input" type="file" name="photo" accept="image/*"></label>
          </div>
          <label><span>Directiva nacional</span><input type="checkbox" name="national" value="1"></label>
          <button class="btn btn-primary">Guardar miembro</button>
        </form>
      </div>

      <div class="card"><div class="section-title"><h2>Directiva registrada</h2></div>
        <div class="table-wrap"><table><thead><tr><th>Nombre</th><th>Cargo</th><th>Facultad</th><th></th></tr></thead><tbody>
          <?php foreach (q_all("SELECT * FROM board_members ORDER BY national DESC, id DESC") as $m): ?>
            <tr>
              <td><?= e($m['name']) ?></td>
              <td><?= e($m['role']) ?></td>
              <td><?= e($m['faculty']) ?></td>
              <td class="actions"><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="table" value="board_members"><input type="hidden" name="module" value="board"><input type="hidden" name="id" value="<?= $m['id'] ?>"><button class="btn btn-outline small">Eliminar</button></form></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table></div>
      </div>
    <?php endif; ?>

    <?php if ($module === 'branches'): ?>
      <div class="card"><div class="section-title"><h2>Agregar sucursal</h2></div>
        <form method="post"><input type="hidden" name="action" value="create_branch">
          <div class="form-grid"><label>Ciudad<input class="input" name="city" required></label><label>Dirección<input class="input" name="address"></label></div>
          <div class="form-grid"><label>Teléfono<input class="input" name="phone"></label><label>Correo<input class="input" name="email"></label></div>
          <div class="form-grid"><label>Miembros<input class="input" type="number" name="members_count"></label><label>Notas<input class="input" name="notes"></label></div>
          <button class="btn btn-primary">Guardar sucursal</button>
        </form>
      </div>

      <div class="card"><div class="section-title"><h2>Sucursales</h2></div><div class="table-wrap"><table><thead><tr><th>Ciudad</th><th>Contacto</th><th>Miembros</th><th></th></tr></thead><tbody>
        <?php foreach (q_all("SELECT * FROM branches ORDER BY city") as $b): ?>
          <tr>
            <td><?= e($b['city']) ?></td>
            <td><?= e($b['phone']) ?><br><?= e($b['email']) ?></td>
            <td><?= (int)$b['members_count'] ?></td>
            <td class="actions"><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="table" value="branches"><input type="hidden" name="module" value="branches"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-outline small">Eliminar</button></form></td>
          </tr>
        <?php endforeach; ?>
      </tbody></table></div></div>
    <?php endif; ?>

    <?php if ($module === 'complaints'): ?>
      <div class="card"><div class="section-title"><h2>Denuncias recibidas</h2></div><div class="table-wrap"><table><thead><tr><th>Nombre</th><th>Facultad</th><th>Tipo</th><th>Estado</th><th>Acción</th></tr></thead><tbody>
        <?php foreach (q_all("SELECT * FROM complaints ORDER BY created_at DESC") as $c): ?>
          <tr>
            <td><?= e($c['full_name']) ?></td>
            <td><?= e($c['faculty']) ?></td>
            <td><?= e($c['complaint_type']) ?></td>
            <td><?= e($c['status']) ?></td>
            <td class="actions">
              <form method="post"><input type="hidden" name="action" value="update_status"><input type="hidden" name="module" value="complaints"><input type="hidden" name="table" value="complaints"><input type="hidden" name="id" value="<?= $c['id'] ?>"><input type="hidden" name="status" value="En proceso"><button class="btn btn-yellow small">En proceso</button></form>
              <form method="post"><input type="hidden" name="action" value="update_status"><input type="hidden" name="module" value="complaints"><input type="hidden" name="table" value="complaints"><input type="hidden" name="id" value="<?= $c['id'] ?>"><input type="hidden" name="status" value="Resuelta"><button class="btn btn-green small">Resolver</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody></table></div></div>
    <?php endif; ?>

    <?php if ($module === 'materials'): ?>
      <div class="card"><div class="section-title"><h2>Solicitudes de materiales</h2></div><div class="table-wrap"><table><thead><tr><th>Nombre</th><th>Ítems</th><th>Fechas</th><th>Estado</th><th>Acción</th></tr></thead><tbody>
        <?php foreach (q_all("SELECT * FROM material_requests ORDER BY created_at DESC") as $m): ?>
          <tr>
            <td><?= e($m['full_name']) ?></td>
            <td><?= e($m['requested_items']) ?></td>
            <td><?= e($m['pickup_date']) ?> → <?= e($m['return_date']) ?></td>
            <td><?= e($m['status']) ?></td>
            <td class="actions">
              <form method="post"><input type="hidden" name="action" value="update_status"><input type="hidden" name="module" value="materials"><input type="hidden" name="table" value="material_requests"><input type="hidden" name="id" value="<?= $m['id'] ?>"><input type="hidden" name="status" value="Aprobada"><button class="btn btn-green small">Aprobar</button></form>
              <form method="post"><input type="hidden" name="action" value="update_status"><input type="hidden" name="module" value="materials"><input type="hidden" name="table" value="material_requests"><input type="hidden" name="id" value="<?= $m['id'] ?>"><input type="hidden" name="status" value="Devuelta"><button class="btn btn-outline small">Marcar devuelta</button></form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody></table></div></div>
    <?php endif; ?>

    <?php if ($module === 'books'): ?>
      <div class="card"><div class="section-title"><h2>Agregar libro</h2></div>
        <form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="create_book">
          <div class="form-grid"><label>Título<input class="input" name="title" required></label><label>Autor<input class="input" name="author"></label></div>
          <div class="form-grid"><label>Precio<input class="input" type="number" step="0.01" name="price"></label><label>Modo<select name="mode"><option>Venta</option><option>Intercambio</option><option>Gratis</option></select></label></div>
          <label>Descripción<textarea name="description"></textarea></label>
          <div class="form-grid"><label>Imagen<input class="input" type="file" name="image" accept="image/*"></label><label>URL descarga<input class="input" name="download_url"></label></div>
          <button class="btn btn-primary">Guardar libro</button>
        </form>
      </div>

      <div class="card"><div class="section-title"><h2>Catálogo</h2></div><div class="table-wrap"><table><thead><tr><th>Título</th><th>Modo</th><th>Precio</th><th></th></tr></thead><tbody>
        <?php foreach (q_all("SELECT * FROM books ORDER BY created_at DESC") as $b): ?>
          <tr>
            <td><?= e($b['title']) ?></td>
            <td><?= e($b['mode']) ?></td>
            <td><?= number_format((float)$b['price'], 2) ?></td>
            <td class="actions"><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="table" value="books"><input type="hidden" name="module" value="books"><input type="hidden" name="id" value="<?= $b['id'] ?>"><button class="btn btn-outline small">Eliminar</button></form></td>
          </tr>
        <?php endforeach; ?>
      </tbody></table></div></div>
    <?php endif; ?>

    <?php if ($module === 'tasks'): ?>
      <div class="card"><div class="section-title"><h2>Crear tarea</h2></div>
        <form method="post"><input type="hidden" name="action" value="create_task">
          <div class="form-grid"><label>Título<input class="input" name="title" required></label><label>Fecha límite<input class="input" type="date" name="due_date"></label></div>
          <div class="form-grid"><label>Asignada a<input class="input" name="assigned_to"></label><label>Estado<select name="status"><option>Pendiente</option><option>En proceso</option><option>Completada</option></select></label></div>
          <button class="btn btn-primary">Guardar tarea</button>
        </form>
      </div>

      <div class="card"><div class="section-title"><h2>Tareas</h2></div><div class="table-wrap"><table><thead><tr><th>Título</th><th>Asignada a</th><th>Fecha</th><th>Estado</th><th></th></tr></thead><tbody>
        <?php foreach (q_all("SELECT * FROM tasks ORDER BY due_date ASC") as $t): ?>
          <tr>
            <td><?= e($t['title']) ?></td>
            <td><?= e($t['assigned_to']) ?></td>
            <td><?= e($t['due_date']) ?></td>
            <td><?= e($t['status']) ?></td>
            <td class="actions"><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="table" value="tasks"><input type="hidden" name="module" value="tasks"><input type="hidden" name="id" value="<?= $t['id'] ?>"><button class="btn btn-outline small">Eliminar</button></form></td>
          </tr>
        <?php endforeach; ?>
      </tbody></table></div></div>
    <?php endif; ?>

    <?php if ($module === 'docs'): ?>
      <div class="card"><div class="section-title"><h2>Subir documento</h2></div>
        <form method="post" enctype="multipart/form-data"><input type="hidden" name="action" value="create_doc">
          <div class="form-grid"><label>Título<input class="input" name="title" required></label><label>Categoría<input class="input" name="category" required></label></div>
          <label>Descripción<textarea name="description"></textarea></label>
          <label>Archivo<input class="input" type="file" name="file" required></label>
          <button class="btn btn-primary">Guardar documento</button>
        </form>
      </div>

      <div class="card"><div class="section-title"><h2>Documentos cargados</h2></div><div class="table-wrap"><table><thead><tr><th>Título</th><th>Categoría</th><th>Archivo</th><th></th></tr></thead><tbody>
        <?php foreach (q_all("SELECT * FROM orientation_docs ORDER BY created_at DESC") as $d): ?>
          <tr>
            <td><?= e($d['title']) ?></td>
            <td><?= e($d['category']) ?></td>
            <td><?= e($d['file_path']) ?></td>
            <td class="actions"><form method="post"><input type="hidden" name="action" value="delete"><input type="hidden" name="table" value="orientation_docs"><input type="hidden" name="module" value="docs"><input type="hidden" name="id" value="<?= $d['id'] ?>"><button class="btn btn-outline small">Eliminar</button></form></td>
          </tr>
        <?php endforeach; ?>
      </tbody></table></div></div>
    <?php endif; ?>

    <?php if ($module === 'donations'): ?>
      <div class="card"><div class="section-title"><h2>Resumen de donaciones</h2></div>
        <p>Total: <strong>RD$ <?= number_format((float)(q_one("SELECT COALESCE(SUM(amount),0) total FROM donations")['total'] ?? 0), 0) ?></strong></p>
        <div class="table-wrap"><table><thead><tr><th>Donante</th><th>Tipo</th><th>Monto</th><th>Detalle</th></tr></thead><tbody>
          <?php foreach (q_all("SELECT * FROM donations ORDER BY created_at DESC") as $d): ?>
            <tr>
              <td><?= e($d['donor_name']) ?></td>
              <td><?= e($d['donation_type']) ?></td>
              <td><?= number_format((float)$d['amount'], 2) ?></td>
              <td><?= e($d['details']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody></table></div>
      </div>

      <a class="btn btn-primary" href="/feflas_system_final/admin/donaciones.php">Donaciones</a>
    <?php endif; ?>
  </main>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>


