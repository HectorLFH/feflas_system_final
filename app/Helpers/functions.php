<?php

function root_path($path = '') {
    $base = defined('ROOT_PATH') ? ROOT_PATH : dirname(__DIR__, 2);
    return $path ? $base . '/' . ltrim($path, '/') : $base;
}
function public_path($path = '') {
    $base = defined('PUBLIC_PATH') ? PUBLIC_PATH : root_path('public');
    return $path ? $base . '/' . ltrim($path, '/') : $base;
}
function base_path() {
    return defined('APP_BASE_PATH') ? APP_BASE_PATH : '';
}
function url($path = '') {
    $path = ltrim((string)$path, '/');
    return base_path() . ($path !== '' ? '/' . $path : '');
}
function normalize_public_path($path) {
    $path = trim((string)$path);
    if ($path === '') return url('');
    if (preg_match('~^(https?:)?//~i', $path)) return $path;
    if (strpos($path, '/feflas_system_final/') === 0) {
        $path = substr($path, strlen('/feflas_system_final/'));
    } elseif ($path === '/feflas_system_final') {
        $path = '';
    }
    return url(ltrim($path, '/'));
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function redirect_to($url) {
    $url = normalize_public_path($url);
    header("Location: $url");
    exit;
}
function is_post() {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}
function flash($key, $message = null) {
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return;
    }
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}
function admin_logged_in() {
    return !empty($_SESSION['admin_id']);
}
function require_admin() {
    if (!admin_logged_in()) redirect_to('/login.php');
}
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    return strtolower($text ?: 'item');
}
function current_path() {
    return basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
}
function upload_file($field, $dir = 'assets/uploads') {
    if (empty($_FILES[$field]['name'])) return null;
    $allowed = ['jpg','jpeg','png','webp','gif'];
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) return null;
    $name = uniqid('up_', true) . '.' . $ext;
    $targetDir = public_path(trim($dir, '/'));
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
    $target = $targetDir . '/' . $name;
    if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
        return trim($dir, '/') . '/' . $name;
    }
    return null;
}
/* ===== SUBIDA DE DOCUMENTOS PREMIUM ===== */
function upload_document_file($field, $dir = 'docs/uploads') {
    if (empty($_FILES[$field]['name'])) return null;
    if (!isset($_FILES[$field]['tmp_name']) || !is_uploaded_file($_FILES[$field]['tmp_name'])) return null;

    $allowed = [
        'pdf',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'ppt',
        'pptx',
        'zip',
        'rar',
        'txt',
        'csv',
        'jpg',
        'jpeg',
        'png',
        'webp'
    ];

    $maxSize = 25 * 1024 * 1024; // 25 MB
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed, true)) {
        return null;
    }

    if (!empty($_FILES[$field]['size']) && $_FILES[$field]['size'] > $maxSize) {
        return null;
    }

    $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '-', pathinfo($_FILES[$field]['name'], PATHINFO_FILENAME));
    $safeBase = trim($safeBase, '-');
    if ($safeBase === '') {
        $safeBase = 'documento';
    }

    $name = $safeBase . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;

    $targetDir = public_path(trim($dir, '/'));
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $target = $targetDir . '/' . $name;

    if (move_uploaded_file($_FILES[$field]['tmp_name'], $target)) {
        return trim($dir, '/') . '/' . $name;
    }

    return null;
}
/* ===== CONTADOR DE DESCARGAS ===== */

if (!function_exists('increment_download_count')) {
    function increment_download_count($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("
            UPDATE download_resources
            SET downloads_count = downloads_count + 1
            WHERE id = $id
            LIMIT 1
        ");
    }
}

if (!function_exists('get_public_download_by_id')) {
    function get_public_download_by_id($id) {
        global $conn;
        $id = (int)$id;
        return q_one("
            SELECT *
            FROM download_resources
            WHERE id = $id
              AND is_active = 1
            LIMIT 1
        ");
    }
}

/* ===== TIPO DE ARCHIVO ===== */
function file_extension_label($path) {
    $ext = strtolower(pathinfo((string)$path, PATHINFO_EXTENSION));

    return match ($ext) {
        'pdf' => 'PDF',
        'doc', 'docx' => 'WORD',
        'xls', 'xlsx' => 'EXCEL',
        'ppt', 'pptx' => 'POWERPOINT',
        'zip', 'rar' => 'ZIP',
        'txt' => 'TXT',
        'csv' => 'CSV',
        default => strtoupper($ext ?: 'FILE'),
    };
}

function qr_svg_data($text) {
    $size = 29; $cell = 6; $margin = 4;
    $hash = hash('sha256', $text);
    $bits = '';
    foreach (str_split($hash) as $ch) $bits .= str_pad(base_convert($ch, 16, 2), 4, '0', STR_PAD_LEFT);
    $svgW = ($size + $margin * 2) * $cell;
    $rects = [];
    $bitIndex = 0;
    for ($y=0; $y<$size; $y++) {
        for ($x=0; $x<$size; $x++) {
            $finder = (($x<7 && $y<7) || ($x>$size-8 && $y<7) || ($x<7 && $y>$size-8));
            if ($finder) {
                $inOuter = ($x%($size) >=0);
                $localX = $x<7 ? $x : ($x>$size-8 ? $x-($size-7) : $x);
                $localY = $y<7 ? $y : ($y>$size-8 ? $y-($size-7) : $y);
                $on = ($localX===0 || $localX===6 || $localY===0 || $localY===6 || (($localX>=2 && $localX<=4) && ($localY>=2 && $localY<=4)));
            } else {
                $on = ($bits[$bitIndex % strlen($bits)] ?? '0') === '1';
                $bitIndex++;
            }
            if ($on) {
                $rects[] = '<rect x="'.(($x+$margin)*$cell).'" y="'.(($y+$margin)*$cell).'" width="'.$cell.'" height="'.$cell.'" fill="#111827"/>';
            }
        }
    }
    return 'data:image/svg+xml;base64,'.base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="'.$svgW.'" height="'.$svgW.'" viewBox="0 0 '.$svgW.' '.$svgW.'"><rect width="100%" height="100%" fill="#fff"/>'.implode('', $rects).'</svg>');
}
function page_title($title = 'FEFLAS') {
    return e($title) . ' | FEFLAS';
}

function render_view(string $file): void {
    ob_start();
    require $file;
    $output = ob_get_clean();
    $base = base_path();
    $output = str_replace('/feflas_system_final/', ($base !== '' ? $base : '') . '/', $output);
    $output = str_replace('/feflas_system_final', $base, $output);
    echo $output;
}


/* ===== GUARDAR DENUNCIA PUBLICA CORREGIDA ===== */

if (!function_exists('save_public_complaint')) {
    function save_public_complaint($data, $evidencePath = null) {
        global $conn;

        $complaint_code = $conn->real_escape_string(generate_complaint_code());
        $category = $conn->real_escape_string(trim($data['category'] ?? 'General'));
        $priority = $conn->real_escape_string(trim($data['priority'] ?? 'Media'));
        $is_anonymous = !empty($data['is_anonymous']) ? 1 : 0;

        $full_name = $is_anonymous ? '' : trim($data['full_name'] ?? '');
        $email = $is_anonymous ? '' : trim($data['email'] ?? '');
        $phone = $is_anonymous ? '' : trim($data['phone'] ?? '');

        $full_name = $conn->real_escape_string($full_name);
        $email = $conn->real_escape_string($email);
        $phone = $conn->real_escape_string($phone);

        $subject = $conn->real_escape_string(trim($data['subject'] ?? ''));
        $incident_date_raw = trim($data['incident_date'] ?? '');
        $incident_date = $incident_date_raw !== ''
            ? "'" . $conn->real_escape_string($incident_date_raw) . "'"
            : "NULL";

        $faculty = $conn->real_escape_string(trim($data['faculty'] ?? ''));
        $complaint_type = $conn->real_escape_string(trim($data['complaint_type'] ?? ''));
        $description = $conn->real_escape_string(trim($data['description'] ?? ''));
        $evidence = $conn->real_escape_string($evidencePath ?? '');
        $status = 'Pendiente';

        $ok = $conn->query("
            INSERT INTO complaints
            (complaint_code, category, priority, is_anonymous, full_name, email, phone, subject, incident_date, faculty, complaint_type, description, evidence_path, status)
            VALUES
            ('$complaint_code', '$category', '$priority', $is_anonymous, '$full_name', '$email', '$phone', '$subject', $incident_date, '$faculty', '$complaint_type', '$description', '$evidence', '$status')
        ");

        if ($ok) {
            return get_complaint_by_code($complaint_code);
        }

        return false;
    }
}
/* ===== MODULO UNETE PREMIUM ===== */

if (!function_exists('admin_all_join_requests')) {
    function admin_all_join_requests() {
        return q_all("
            SELECT *
            FROM join_requests
            ORDER BY created_at DESC, id DESC
        ");
    }
}

if (!function_exists('get_join_request')) {
    function get_join_request($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM join_requests WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('save_join_request')) {
    function save_join_request($data, $photoPath = null) {
        global $conn;

        $full_name = $conn->real_escape_string(trim($data['full_name'] ?? ''));
        $email = $conn->real_escape_string(trim($data['email'] ?? ''));
        $phone = $conn->real_escape_string(trim($data['phone'] ?? ''));
        $identity_number = $conn->real_escape_string(trim($data['identity_number'] ?? ''));
        $faculty = $conn->real_escape_string(trim($data['faculty'] ?? ''));
        $degree_program = $conn->real_escape_string(trim($data['degree_program'] ?? ''));
        $category = $conn->real_escape_string(trim($data['category'] ?? 'Militante'));
        $motivation = $conn->real_escape_string(trim($data['motivation'] ?? ''));
        $photo = $conn->real_escape_string($photoPath ?? '');
        $status = 'Pendiente';

        return $conn->query("
            INSERT INTO join_requests
            (full_name, email, phone, identity_number, faculty, degree_program, category, photo_path, motivation, status)
            VALUES
            ('$full_name', '$email', '$phone', '$identity_number', '$faculty', '$degree_program', '$category', '$photo', '$motivation', '$status')
        ");
    }
}

if (!function_exists('update_join_request_status')) {
    function update_join_request_status($id, $status, $admin_notes = '') {
        global $conn;
        $id = (int)$id;
        $status = $conn->real_escape_string(trim($status));
        $admin_notes = $conn->real_escape_string(trim($admin_notes));

        return $conn->query("
            UPDATE join_requests SET
                status = '$status',
                admin_notes = '$admin_notes'
            WHERE id = $id
        ");
    }
}

/* ===== DEVELOPER PROFILE ===== */

if (!function_exists('get_developer_profile')) {
    function get_developer_profile() {
        return q_one("SELECT * FROM developer_profile WHERE is_active = 1 LIMIT 1");
    }
}

if (!function_exists('save_developer_profile')) {
    function save_developer_profile($data, $photo = null) {
        global $conn;

        $full_name = $conn->real_escape_string($data['full_name']);
        $title = $conn->real_escape_string($data['title']);
        $bio = $conn->real_escape_string($data['bio']);
        $email = $conn->real_escape_string($data['email']);
        $phone = $conn->real_escape_string($data['phone']);
        $location = $conn->real_escape_string($data['location']);
        $linkedin = $conn->real_escape_string($data['linkedin']);
        $github = $conn->real_escape_string($data['github']);
        $website = $conn->real_escape_string($data['website']);
        $skills = $conn->real_escape_string($data['skills']);
        $experience = $conn->real_escape_string($data['experience']);
        $projects = $conn->real_escape_string($data['projects']);

        $existing = q_one("SELECT id FROM developer_profile LIMIT 1");

        if ($existing) {
            $id = (int)$existing['id'];

            $photo_sql = $photo ? ", photo_path='{$photo}'" : "";

            return $conn->query("
                UPDATE developer_profile SET
                full_name='$full_name',
                title='$title',
                bio='$bio',
                email='$email',
                phone='$phone',
                location='$location',
                linkedin='$linkedin',
                github='$github',
                website='$website',
                skills='$skills',
                experience='$experience',
                projects='$projects'
                $photo_sql
                WHERE id=$id
            ");
        } else {
            return $conn->query("
                INSERT INTO developer_profile
                (full_name,title,bio,email,phone,location,photo_path,linkedin,github,website,skills,experience,projects)
                VALUES
                ('$full_name','$title','$bio','$email','$phone','$location','$photo','$linkedin','$github','$website','$skills','$experience','$projects')
            ");
        }
    }
}






