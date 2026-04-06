<?php
require_once dirname(__DIR__, 2) . '/config/database.php';

if (!function_exists('q_all')) {
    function q_all($sql) {
        global $conn;
        $rows = [];
        $res = $conn->query($sql);
        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        return $rows;
    }
}

if (!function_exists('q_one')) {
    function q_one($sql) {
        global $conn;
        $res = $conn->query($sql);
        return $res ? $res->fetch_assoc() : null;
    }
}

if (!function_exists('count_table')) {
    function count_table($table) {
        $row = q_one("SELECT COUNT(*) c FROM {$table}");
        return (int)($row['c'] ?? 0);
    }
}

if (!function_exists('latest_news')) {
    function latest_news($limit = 6) {
        return q_all("SELECT * FROM news ORDER BY created_at DESC LIMIT " . (int)$limit);
    }
}

if (!function_exists('latest_events')) {
    function latest_events($limit = 6) {
        return q_all("SELECT * FROM events ORDER BY start_date ASC LIMIT " . (int)$limit);
    }
}

if (!function_exists('latest_board')) {
    function latest_board($limit = 8) {
        return q_all("SELECT * FROM board_members ORDER BY national DESC, sort_order ASC, id ASC LIMIT " . (int)$limit);
    }
}

/*
|--------------------------------------------------------------------------
| LIVE STREAMS
|--------------------------------------------------------------------------
*/

if (!function_exists('live_settings')) {
    function live_settings() {
        return q_one("SELECT * FROM live_settings ORDER BY id DESC LIMIT 1");
    }
}

if (!function_exists('save_live_history')) {
    function save_live_history($data) {
        global $conn;

        $title = $conn->real_escape_string($data['title'] ?? '');
        $platform = $conn->real_escape_string($data['platform'] ?? 'youtube');
        $stream_id = $conn->real_escape_string($data['stream_id'] ?? '');
        $description = $conn->real_escape_string($data['description'] ?? '');
        $cover_image = $conn->real_escape_string($data['cover_image'] ?? '');
        $ended_at = $conn->real_escape_string($data['ended_at'] ?? date('Y-m-d H:i:s'));

        return $conn->query("
            INSERT INTO live_history (title, platform, stream_id, description, cover_image, ended_at)
            VALUES ('$title', '$platform', '$stream_id', '$description', '$cover_image', '$ended_at')
        ");
    }
}

if (!function_exists('live_history_all')) {
    function live_history_all($limit = 12) {
        return q_all("SELECT * FROM live_history ORDER BY ended_at DESC, id DESC LIMIT " . (int)$limit);
    }
}

if (!function_exists('increment_live_views')) {
    function increment_live_views() {
        global $conn;
        $row = q_one("SELECT id, is_live FROM live_settings ORDER BY id DESC LIMIT 1");
        if (!$row || empty($row['is_live'])) {
            return false;
        }
        $id = (int)$row['id'];
        return $conn->query("UPDATE live_settings SET views_count = views_count + 1 WHERE id = $id");
    }
}

if (!function_exists('update_live_settings')) {
    function update_live_settings($data) {
        global $conn;

        $title = $conn->real_escape_string($data['title'] ?? '');
        $platform = $conn->real_escape_string($data['platform'] ?? 'youtube');
        $stream_id = $conn->real_escape_string($data['stream_id'] ?? '');
        $is_live = !empty($data['is_live']) ? 1 : 0;
        $description = $conn->real_escape_string($data['description'] ?? '');
        $next_live_text = $conn->real_escape_string($data['next_live_text'] ?? '');
        $cover_image = $conn->real_escape_string($data['cover_image'] ?? '');
        $scheduled_at = !empty($data['scheduled_at'])
            ? "'" . $conn->real_escape_string($data['scheduled_at']) . "'"
            : "NULL";

        $current = q_one("SELECT * FROM live_settings ORDER BY id DESC LIMIT 1");

        if ($current) {
            $id = (int)$current['id'];

            $wasLive = !empty($current['is_live']);
            $willBeLive = $is_live === 1;

            if ($wasLive && !$willBeLive && !empty($current['stream_id'])) {
                save_live_history([
                    'title' => $current['title'] ?? '',
                    'platform' => $current['platform'] ?? 'youtube',
                    'stream_id' => $current['stream_id'] ?? '',
                    'description' => $current['description'] ?? '',
                    'cover_image' => $current['cover_image'] ?? '',
                    'ended_at' => date('Y-m-d H:i:s'),
                ]);
            }

            return $conn->query("
                UPDATE live_settings SET
                    title = '$title',
                    platform = '$platform',
                    stream_id = '$stream_id',
                    is_live = $is_live,
                    description = '$description',
                    next_live_text = '$next_live_text',
                    cover_image = '$cover_image',
                    scheduled_at = $scheduled_at
                WHERE id = $id
            ");
        }

        return $conn->query("
            INSERT INTO live_settings
            (title, platform, stream_id, is_live, description, next_live_text, cover_image, scheduled_at)
            VALUES
            ('$title', '$platform', '$stream_id', $is_live, '$description', '$next_live_text', '$cover_image', $scheduled_at)
        ");
    }
}

/*
|--------------------------------------------------------------------------
| BOARD / DIRECTIVA
|--------------------------------------------------------------------------
*/

if (!function_exists('board_categories')) {
    function board_categories() {
        return q_all("
            SELECT DISTINCT category
            FROM board_members
            WHERE is_active = 1
              AND category IS NOT NULL
              AND category <> ''
            ORDER BY category ASC
        ");
    }
}

if (!function_exists('board_members_by_category')) {
    function board_members_by_category($category) {
        global $conn;
        $category = $conn->real_escape_string($category);

        return q_all("
            SELECT *
            FROM board_members
            WHERE is_active = 1
              AND category = '$category'
            ORDER BY national DESC, sort_order ASC, id ASC
        ");
    }
}

if (!function_exists('all_active_board_members')) {
    function all_active_board_members() {
        return q_all("
            SELECT *
            FROM board_members
            WHERE is_active = 1
            ORDER BY category ASC, national DESC, sort_order ASC, id ASC
        ");
    }
}

if (!function_exists('get_board_member')) {
    function get_board_member($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM board_members WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('admin_all_board_members')) {
    function admin_all_board_members() {
        return q_all("
            SELECT *
            FROM board_members
            ORDER BY is_active DESC, category ASC, national DESC, sort_order ASC, id DESC
        ");
    }
}

if (!function_exists('save_board_member')) {
    function save_board_member($data, $photoPath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $name = $conn->real_escape_string(trim($data['name'] ?? ''));
        $role = $conn->real_escape_string(trim($data['role'] ?? ''));
        $faculty = $conn->real_escape_string(trim($data['faculty'] ?? ''));
        $phone = $conn->real_escape_string(trim($data['phone'] ?? ''));
        $email = $conn->real_escape_string(trim($data['email'] ?? ''));
        $category = $conn->real_escape_string(trim($data['category'] ?? ''));
        $bio = $conn->real_escape_string(trim($data['bio'] ?? ''));
        $facebook = $conn->real_escape_string(trim($data['facebook_url'] ?? ''));
        $instagram = $conn->real_escape_string(trim($data['instagram_url'] ?? ''));
        $whatsapp = $conn->real_escape_string(trim($data['whatsapp'] ?? ''));
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $national = !empty($data['national']) ? 1 : 0;

        if ($id > 0) {
            $current = get_board_member($id);
            $photo = $photoPath ?: ($current['photo_path'] ?? '');
            $photo = $conn->real_escape_string($photo);

            return $conn->query("
                UPDATE board_members SET
                    name = '$name',
                    role = '$role',
                    faculty = '$faculty',
                    phone = '$phone',
                    email = '$email',
                    category = '$category',
                    bio = '$bio',
                    facebook_url = '$facebook',
                    instagram_url = '$instagram',
                    whatsapp = '$whatsapp',
                    sort_order = $sort_order,
                    is_active = $is_active,
                    national = $national,
                    photo_path = '$photo'
                WHERE id = $id
            ");
        }

        $photo = $conn->real_escape_string($photoPath ?? '');

        return $conn->query("
            INSERT INTO board_members
            (name, role, faculty, phone, email, photo_path, national, category, bio, facebook_url, instagram_url, whatsapp, sort_order, is_active)
            VALUES
            ('$name', '$role', '$faculty', '$phone', '$email', '$photo', $national, '$category', '$bio', '$facebook', '$instagram', '$whatsapp', $sort_order, $is_active)
        ");
    }
}

if (!function_exists('delete_board_member')) {
    function delete_board_member($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM board_members WHERE id = $id LIMIT 1");
    }
}
/*Noticias*/ 
if (!function_exists('get_news_item')) {
    function get_news_item($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM news WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('admin_all_news')) {
    function admin_all_news() {
        return q_all("
            SELECT *
            FROM news
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('save_news_item')) {
    function save_news_item($data, $imagePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $title = $conn->real_escape_string(trim($data['title'] ?? ''));
        $slug = $conn->real_escape_string(trim($data['slug'] ?? slugify($title . '-' . time())));
        $category = $conn->real_escape_string(trim($data['category'] ?? ''));
        $excerpt = $conn->real_escape_string(trim($data['excerpt'] ?? ''));
        $body = $conn->real_escape_string(trim($data['body'] ?? ''));
        $featured = !empty($data['featured']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($id > 0) {
            $current = get_news_item($id);
            $image = $imagePath ?: ($current['image_path'] ?? '');
            $image = $conn->real_escape_string($image);

            return $conn->query("
                UPDATE news SET
                    title = '$title',
                    slug = '$slug',
                    category = '$category',
                    excerpt = '$excerpt',
                    body = '$body',
                    image_path = '$image',
                    featured = $featured,
                    is_active = $is_active,
                    sort_order = $sort_order
                WHERE id = $id
            ");
        }

        $image = $conn->real_escape_string($imagePath ?? '');

        return $conn->query("
            INSERT INTO news
            (title, slug, category, excerpt, body, image_path, featured, is_active, sort_order)
            VALUES
            ('$title', '$slug', '$category', '$excerpt', '$body', '$image', $featured, $is_active, $sort_order)
        ");
    }
}

if (!function_exists('delete_news_item')) {
    function delete_news_item($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM news WHERE id = $id LIMIT 1");
    }
}

/* ===== MODULO LIBROS PREMIUM ===== */

if (!function_exists('get_book_item')) {
    function get_book_item($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM books WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('admin_all_books')) {
    function admin_all_books() {
        return q_all("
            SELECT *
            FROM books
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('public_all_books')) {
    function public_all_books() {
        return q_all("
            SELECT *
            FROM books
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('public_books_by_mode')) {
    function public_books_by_mode($mode) {
        global $conn;
        $mode = $conn->real_escape_string($mode);

        return q_all("
            SELECT *
            FROM books
            WHERE is_active = 1
              AND mode = '$mode'
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('featured_book')) {
    function featured_book() {
        return q_one("
            SELECT *
            FROM books
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, created_at DESC
            LIMIT 1
        ");
    }
}

if (!function_exists('save_book_item')) {
    function save_book_item($data, $imagePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $title = $conn->real_escape_string(trim($data['title'] ?? ''));
        $author = $conn->real_escape_string(trim($data['author'] ?? ''));
        $category = $conn->real_escape_string(trim($data['category'] ?? ''));
        $price = isset($data['price']) ? (float)$data['price'] : 0;
        $mode = $conn->real_escape_string(trim($data['mode'] ?? 'Venta'));
        $description = $conn->real_escape_string(trim($data['description'] ?? ''));
        $download_url = $conn->real_escape_string(trim($data['download_url'] ?? ''));
        $contact_url = $conn->real_escape_string(trim($data['contact_url'] ?? ''));
        $featured = !empty($data['featured']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($id > 0) {
            $current = get_book_item($id);
            $image = $imagePath ?: ($current['image_path'] ?? '');
            $image = $conn->real_escape_string($image);

            return $conn->query("
                UPDATE books SET
                    title = '$title',
                    author = '$author',
                    category = '$category',
                    price = $price,
                    mode = '$mode',
                    description = '$description',
                    image_path = '$image',
                    download_url = '$download_url',
                    contact_url = '$contact_url',
                    featured = $featured,
                    is_active = $is_active,
                    sort_order = $sort_order
                WHERE id = $id
            ");
        }

        $image = $conn->real_escape_string($imagePath ?? '');

        return $conn->query("
            INSERT INTO books
            (title, author, category, price, mode, description, image_path, download_url, contact_url, featured, is_active, sort_order)
            VALUES
            ('$title', '$author', '$category', $price, '$mode', '$description', '$image', '$download_url', '$contact_url', $featured, $is_active, $sort_order)
        ");
    }
}

if (!function_exists('delete_book_item')) {
    function delete_book_item($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM books WHERE id = $id LIMIT 1");
    }
}
/* ===== MODULO PERIODICO ===== */

if (!function_exists('get_newspaper_post')) {
    function get_newspaper_post($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM newspaper_posts WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('get_newspaper_post_by_slug')) {
    function get_newspaper_post_by_slug($slug) {
        global $conn;
        $slug = $conn->real_escape_string($slug);
        return q_one("SELECT * FROM newspaper_posts WHERE slug = '$slug' LIMIT 1");
    }
}

if (!function_exists('all_newspaper_categories')) {
    function all_newspaper_categories() {
        return q_all("
            SELECT DISTINCT category
            FROM newspaper_posts
            WHERE is_active = 1
              AND category IS NOT NULL
              AND category <> ''
            ORDER BY category ASC
        ");
    }
}

if (!function_exists('admin_all_newspaper_posts')) {
    function admin_all_newspaper_posts() {
        return q_all("
            SELECT *
            FROM newspaper_posts
            ORDER BY featured DESC, sort_order ASC, published_at DESC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('public_all_newspaper_posts')) {
    function public_all_newspaper_posts() {
        return q_all("
            SELECT *
            FROM newspaper_posts
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, published_at DESC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('public_newspaper_posts_by_category')) {
    function public_newspaper_posts_by_category($category) {
        global $conn;
        $category = $conn->real_escape_string($category);

        return q_all("
            SELECT *
            FROM newspaper_posts
            WHERE is_active = 1
              AND category = '$category'
            ORDER BY featured DESC, sort_order ASC, published_at DESC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('featured_newspaper_post')) {
    function featured_newspaper_post() {
        return q_one("
            SELECT *
            FROM newspaper_posts
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, published_at DESC, created_at DESC
            LIMIT 1
        ");
    }
}

if (!function_exists('save_newspaper_post')) {
    function save_newspaper_post($data, $imagePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $title = trim($data['title'] ?? '');
        $slug = trim($data['slug'] ?? '');
        $category = trim($data['category'] ?? '');
        $summary = trim($data['summary'] ?? '');
        $body = trim($data['body'] ?? '');
        $author_name = trim($data['author_name'] ?? '');
        $featured = !empty($data['featured']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;
        $published_at = trim($data['published_at'] ?? '');

        if ($slug === '') {
            $slug = slugify($title . '-' . time());
        }

        $title = $conn->real_escape_string($title);
        $slug = $conn->real_escape_string($slug);
        $category = $conn->real_escape_string($category);
        $summary = $conn->real_escape_string($summary);
        $body = $conn->real_escape_string($body);
        $author_name = $conn->real_escape_string($author_name);
        $published_at_sql = $published_at !== ''
            ? "'" . $conn->real_escape_string($published_at) . "'"
            : "NULL";

        if ($id > 0) {
            $current = get_newspaper_post($id);
            $image = $imagePath ?: ($current['image_path'] ?? '');
            $image = $conn->real_escape_string($image);

            return $conn->query("
                UPDATE newspaper_posts SET
                    title = '$title',
                    slug = '$slug',
                    category = '$category',
                    summary = '$summary',
                    body = '$body',
                    image_path = '$image',
                    author_name = '$author_name',
                    featured = $featured,
                    is_active = $is_active,
                    sort_order = $sort_order,
                    published_at = $published_at_sql
                WHERE id = $id
            ");
        }

        $image = $conn->real_escape_string($imagePath ?? '');

        return $conn->query("
            INSERT INTO newspaper_posts
            (title, slug, category, summary, body, image_path, author_name, featured, is_active, sort_order, published_at)
            VALUES
            ('$title', '$slug', '$category', '$summary', '$body', '$image', '$author_name', $featured, $is_active, $sort_order, $published_at_sql)
        ");
    }
}

if (!function_exists('delete_newspaper_post')) {
    function delete_newspaper_post($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM newspaper_posts WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('increment_newspaper_views')) {
    function increment_newspaper_views($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("UPDATE newspaper_posts SET views_count = views_count + 1 WHERE id = $id");
    }
}



/* ===== MODULO EVENTOS PREMIUM ===== */

if (!function_exists('get_event_item')) {
    function get_event_item($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM events WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('admin_all_events')) {
    function admin_all_events() {
        return q_all("
            SELECT *
            FROM events
            ORDER BY featured DESC, sort_order ASC, start_date DESC, id DESC
        ");
    }
}

if (!function_exists('public_all_events')) {
    function public_all_events() {
        return q_all("
            SELECT *
            FROM events
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, start_date DESC, id DESC
        ");
    }
}

if (!function_exists('public_events_by_type')) {
    function public_events_by_type($type) {
        global $conn;
        $type = $conn->real_escape_string($type);

        return q_all("
            SELECT *
            FROM events
            WHERE is_active = 1
              AND type = '$type'
            ORDER BY featured DESC, sort_order ASC, start_date DESC, id DESC
        ");
    }
}

if (!function_exists('featured_event')) {
    function featured_event() {
        return q_one("
            SELECT *
            FROM events
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, start_date DESC
            LIMIT 1
        ");
    }
}

if (!function_exists('event_types_list')) {
    function event_types_list() {
        return q_all("
            SELECT DISTINCT type
            FROM events
            WHERE is_active = 1
              AND type IS NOT NULL
              AND type <> ''
            ORDER BY type ASC
        ");
    }
}

if (!function_exists('save_event_item')) {
    function save_event_item($data, $imagePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $title = $conn->real_escape_string(trim($data['title'] ?? ''));
        $type = $conn->real_escape_string(trim($data['type'] ?? ''));
        $location = $conn->real_escape_string(trim($data['location'] ?? ''));
        $start_date = $conn->real_escape_string(trim($data['start_date'] ?? ''));
        $end_date = $conn->real_escape_string(trim($data['end_date'] ?? ''));
        $excerpt = $conn->real_escape_string(trim($data['excerpt'] ?? ''));
        $description = $conn->real_escape_string(trim($data['description'] ?? ''));
        $status = $conn->real_escape_string(trim($data['status'] ?? 'Próximo'));
        $registration_url = $conn->real_escape_string(trim($data['registration_url'] ?? ''));
        $speaker = $conn->real_escape_string(trim($data['speaker'] ?? ''));
        $featured = !empty($data['featured']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($id > 0) {
            $current = get_event_item($id);
            $image = $imagePath ?: ($current['image_path'] ?? '');
            $image = $conn->real_escape_string($image);

            return $conn->query("
                UPDATE events SET
                    title = '$title',
                    type = '$type',
                    location = '$location',
                    start_date = '$start_date',
                    end_date = '$end_date',
                    excerpt = '$excerpt',
                    description = '$description',
                    image_path = '$image',
                    status = '$status',
                    featured = $featured,
                    is_active = $is_active,
                    sort_order = $sort_order,
                    registration_url = '$registration_url',
                    speaker = '$speaker'
                WHERE id = $id
            ");
        }

        $image = $conn->real_escape_string($imagePath ?? '');

        return $conn->query("
            INSERT INTO events
            (title, type, location, start_date, end_date, excerpt, description, image_path, status, featured, is_active, sort_order, registration_url, speaker)
            VALUES
            ('$title', '$type', '$location', '$start_date', '$end_date', '$excerpt', '$description', '$image', '$status', $featured, $is_active, $sort_order, '$registration_url', '$speaker')
        ");
    }
}

if (!function_exists('delete_event_item')) {
    function delete_event_item($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM events WHERE id = $id LIMIT 1");
    }
}
/* ===== MODULO MATERIALES PREMIUM ===== */

if (!function_exists('admin_all_materials_catalog')) {
    function admin_all_materials_catalog() {
        return q_all("
            SELECT *
            FROM materials_catalog
            ORDER BY is_active DESC, sort_order ASC, name ASC
        ");
    }
}

if (!function_exists('public_all_materials_catalog')) {
    function public_all_materials_catalog() {
        return q_all("
            SELECT *
            FROM materials_catalog
            WHERE is_active = 1
            ORDER BY sort_order ASC, name ASC
        ");
    }
}

if (!function_exists('get_material_item')) {
    function get_material_item($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM materials_catalog WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('save_material_item')) {
    function save_material_item($data, $imagePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $name = $conn->real_escape_string(trim($data['name'] ?? ''));
        $category = $conn->real_escape_string(trim($data['category'] ?? ''));
        $description = $conn->real_escape_string(trim($data['description'] ?? ''));
        $quantity_total = isset($data['quantity_total']) ? (int)$data['quantity_total'] : 1;
        $quantity_available = isset($data['quantity_available']) ? (int)$data['quantity_available'] : $quantity_total;
        $requires_approval = !empty($data['requires_approval']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($id > 0) {
            $current = get_material_item($id);
            $image = $imagePath ?: ($current['image_path'] ?? '');
            $image = $conn->real_escape_string($image);

            return $conn->query("
                UPDATE materials_catalog SET
                    name = '$name',
                    category = '$category',
                    description = '$description',
                    image_path = '$image',
                    quantity_total = $quantity_total,
                    quantity_available = $quantity_available,
                    requires_approval = $requires_approval,
                    is_active = $is_active,
                    sort_order = $sort_order
                WHERE id = $id
            ");
        }

        $image = $conn->real_escape_string($imagePath ?? '');

        return $conn->query("
            INSERT INTO materials_catalog
            (name, category, description, image_path, quantity_total, quantity_available, requires_approval, is_active, sort_order)
            VALUES
            ('$name', '$category', '$description', '$image', $quantity_total, $quantity_available, $requires_approval, $is_active, $sort_order)
        ");
    }
}

if (!function_exists('delete_material_item')) {
    function delete_material_item($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM materials_catalog WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('admin_all_material_reservations')) {
    function admin_all_material_reservations() {
        return q_all("
            SELECT mr.*, mc.name AS material_name, mc.category AS material_category
            FROM material_reservations mr
            INNER JOIN materials_catalog mc ON mc.id = mr.material_id
            ORDER BY mr.reservation_date DESC, mr.start_time DESC, mr.id DESC
        ");
    }
}

if (!function_exists('material_reservations_by_material')) {
    function material_reservations_by_material($materialId) {
        global $conn;
        $materialId = (int)$materialId;

        return q_all("
            SELECT *
            FROM material_reservations
            WHERE material_id = $materialId
              AND status IN ('Pendiente', 'Aprobada', 'Entregado')
            ORDER BY reservation_date ASC, start_time ASC
        ");
    }
}

if (!function_exists('material_unavailable_slots')) {
    function material_unavailable_slots($materialId) {
        $reservations = material_reservations_by_material($materialId);
        $slots = [];

        foreach ($reservations as $r) {
            $slots[] = [
                'date' => $r['reservation_date'],
                'start' => $r['start_time'],
                'end' => $r['end_time'],
                'status' => $r['status'],
            ];
        }

        return $slots;
    }
}

if (!function_exists('has_material_reservation_conflict')) {
    function has_material_reservation_conflict($materialId, $date, $startTime, $endTime, $excludeId = 0) {
        global $conn;

        $materialId = (int)$materialId;
        $excludeId = (int)$excludeId;
        $date = $conn->real_escape_string($date);
        $startTime = $conn->real_escape_string($startTime);
        $endTime = $conn->real_escape_string($endTime);

        $sql = "
            SELECT id
            FROM material_reservations
            WHERE material_id = $materialId
              AND reservation_date = '$date'
              AND status IN ('Pendiente', 'Aprobada', 'Entregado')
              AND id <> $excludeId
              AND (
                    ('$startTime' < end_time AND '$endTime' > start_time)
                  )
            LIMIT 1
        ";

        $row = q_one($sql);
        return !empty($row);
    }
}

if (!function_exists('save_material_reservation')) {
    function save_material_reservation($data) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $material_id = (int)($data['material_id'] ?? 0);
        $requester_name = $conn->real_escape_string(trim($data['requester_name'] ?? ''));
        $requester_email = $conn->real_escape_string(trim($data['requester_email'] ?? ''));
        $requester_phone = $conn->real_escape_string(trim($data['requester_phone'] ?? ''));
        $purpose = $conn->real_escape_string(trim($data['purpose'] ?? ''));
        $reservation_date = $conn->real_escape_string(trim($data['reservation_date'] ?? ''));
        $start_time = $conn->real_escape_string(trim($data['start_time'] ?? ''));
        $end_time = $conn->real_escape_string(trim($data['end_time'] ?? ''));
        $quantity = isset($data['quantity']) ? (int)$data['quantity'] : 1;
        $status = $conn->real_escape_string(trim($data['status'] ?? 'Pendiente'));
        $notes = $conn->real_escape_string(trim($data['notes'] ?? ''));

        if (has_material_reservation_conflict($material_id, $reservation_date, $start_time, $end_time, $id)) {
            return 'conflict';
        }

        if ($id > 0) {
            return $conn->query("
                UPDATE material_reservations SET
                    material_id = $material_id,
                    requester_name = '$requester_name',
                    requester_email = '$requester_email',
                    requester_phone = '$requester_phone',
                    purpose = '$purpose',
                    reservation_date = '$reservation_date',
                    start_time = '$start_time',
                    end_time = '$end_time',
                    quantity = $quantity,
                    status = '$status',
                    notes = '$notes'
                WHERE id = $id
            ");
        }

        return $conn->query("
            INSERT INTO material_reservations
            (material_id, requester_name, requester_email, requester_phone, purpose, reservation_date, start_time, end_time, quantity, status, notes)
            VALUES
            ($material_id, '$requester_name', '$requester_email', '$requester_phone', '$purpose', '$reservation_date', '$start_time', '$end_time', $quantity, '$status', '$notes')
        ");
    }
}

if (!function_exists('update_material_reservation_status')) {
    function update_material_reservation_status($id, $status) {
        global $conn;
        $id = (int)$id;
        $status = $conn->real_escape_string($status);
        return $conn->query("UPDATE material_reservations SET status = '$status' WHERE id = $id");
    }
}

if (!function_exists('delete_material_reservation')) {
    function delete_material_reservation($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM material_reservations WHERE id = $id LIMIT 1");
    }
}

/* ===== MODULO ORIENTACIONES PREMIUM ===== */

if (!function_exists('get_orientation_item')) {
    function get_orientation_item($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM orientation_docs WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('admin_all_orientations')) {
    function admin_all_orientations() {
        return q_all("
            SELECT *
            FROM orientation_docs
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('public_all_orientations')) {
    function public_all_orientations() {
        return q_all("
            SELECT *
            FROM orientation_docs
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('orientation_categories')) {
    function orientation_categories() {
        return q_all("
            SELECT DISTINCT category
            FROM orientation_docs
            WHERE is_active = 1
              AND category IS NOT NULL
              AND category <> ''
            ORDER BY category ASC
        ");
    }
}

if (!function_exists('orientations_by_category')) {
    function orientations_by_category($category) {
        global $conn;
        $category = $conn->real_escape_string($category);

        return q_all("
            SELECT *
            FROM orientation_docs
            WHERE is_active = 1
              AND category = '$category'
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('featured_orientation')) {
    function featured_orientation() {
        return q_one("
            SELECT *
            FROM orientation_docs
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, created_at DESC
            LIMIT 1
        ");
    }
}

if (!function_exists('save_orientation_item')) {
    function save_orientation_item($data, $filePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $title = $conn->real_escape_string(trim($data['title'] ?? ''));
        $category = $conn->real_escape_string(trim($data['category'] ?? ''));
        $description = $conn->real_escape_string(trim($data['description'] ?? ''));
        $icon_name = $conn->real_escape_string(trim($data['icon_name'] ?? 'file-text'));
        $audience = $conn->real_escape_string(trim($data['audience'] ?? 'General'));
        $featured = !empty($data['featured']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;
        $external_url = $conn->real_escape_string(trim($data['external_url'] ?? ''));

        if ($id > 0) {
            $current = get_orientation_item($id);
            $file = $filePath ?: ($current['file_path'] ?? '');
            $file = $conn->real_escape_string($file);

            return $conn->query("
                UPDATE orientation_docs SET
                    title = '$title',
                    category = '$category',
                    description = '$description',
                    file_path = '$file',
                    icon_name = '$icon_name',
                    audience = '$audience',
                    featured = $featured,
                    is_active = $is_active,
                    sort_order = $sort_order,
                    external_url = '$external_url'
                WHERE id = $id
            ");
        }

        $file = $conn->real_escape_string($filePath ?? '');

        return $conn->query("
            INSERT INTO orientation_docs
            (title, category, description, file_path, icon_name, audience, featured, is_active, sort_order, external_url)
            VALUES
            ('$title', '$category', '$description', '$file', '$icon_name', '$audience', $featured, $is_active, $sort_order, '$external_url')
        ");
    }
}

if (!function_exists('delete_orientation_item')) {
    function delete_orientation_item($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM orientation_docs WHERE id = $id LIMIT 1");
    }
}


/* ===== MODULO CURSOS ONLINE PREMIUM ===== */

if (!function_exists('get_online_course')) {
    function get_online_course($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM online_courses WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('get_online_course_by_slug')) {
    function get_online_course_by_slug($slug) {
        global $conn;
        $slug = $conn->real_escape_string($slug);
        return q_one("SELECT * FROM online_courses WHERE slug = '$slug' LIMIT 1");
    }
}

if (!function_exists('admin_all_online_courses')) {
    function admin_all_online_courses() {
        return q_all("
            SELECT *
            FROM online_courses
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('public_all_online_courses')) {
    function public_all_online_courses() {
        return q_all("
            SELECT *
            FROM online_courses
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('online_course_categories')) {
    function online_course_categories() {
        return q_all("
            SELECT DISTINCT category
            FROM online_courses
            WHERE is_active = 1
              AND category IS NOT NULL
              AND category <> ''
            ORDER BY category ASC
        ");
    }
}

if (!function_exists('online_courses_by_category')) {
    function online_courses_by_category($category) {
        global $conn;
        $category = $conn->real_escape_string($category);

        return q_all("
            SELECT *
            FROM online_courses
            WHERE is_active = 1
              AND category = '$category'
            ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC
        ");
    }
}

if (!function_exists('featured_online_course')) {
    function featured_online_course() {
        return q_one("
            SELECT *
            FROM online_courses
            WHERE is_active = 1
            ORDER BY featured DESC, sort_order ASC, created_at DESC
            LIMIT 1
        ");
    }
}

if (!function_exists('save_online_course')) {
    function save_online_course($data, $coverImage = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $title = trim($data['title'] ?? '');
        $slug = trim($data['slug'] ?? '');
        $category = trim($data['category'] ?? '');
        $level = trim($data['level'] ?? '');
        $instructor_name = trim($data['instructor_name'] ?? '');
        $short_description = trim($data['short_description'] ?? '');
        $full_description = trim($data['full_description'] ?? '');
        $duration_text = trim($data['duration_text'] ?? '');
        $status = trim($data['status'] ?? 'Activo');
        $is_live = !empty($data['is_live']) ? 1 : 0;
        $featured = !empty($data['featured']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($slug === '') {
            $slug = slugify($title . '-' . time());
        }

        $title = $conn->real_escape_string($title);
        $slug = $conn->real_escape_string($slug);
        $category = $conn->real_escape_string($category);
        $level = $conn->real_escape_string($level);
        $instructor_name = $conn->real_escape_string($instructor_name);
        $short_description = $conn->real_escape_string($short_description);
        $full_description = $conn->real_escape_string($full_description);
        $duration_text = $conn->real_escape_string($duration_text);
        $status = $conn->real_escape_string($status);

        if ($id > 0) {
            $current = get_online_course($id);
            $cover = $coverImage ?: ($current['cover_image'] ?? '');
            $cover = $conn->real_escape_string($cover);

            return $conn->query("
                UPDATE online_courses SET
                    title = '$title',
                    slug = '$slug',
                    category = '$category',
                    level = '$level',
                    instructor_name = '$instructor_name',
                    short_description = '$short_description',
                    full_description = '$full_description',
                    cover_image = '$cover',
                    duration_text = '$duration_text',
                    status = '$status',
                    is_live = $is_live,
                    featured = $featured,
                    is_active = $is_active,
                    sort_order = $sort_order
                WHERE id = $id
            ");
        }

        $cover = $conn->real_escape_string($coverImage ?? '');

        return $conn->query("
            INSERT INTO online_courses
            (title, slug, category, level, instructor_name, short_description, full_description, cover_image, duration_text, status, is_live, featured, is_active, sort_order)
            VALUES
            ('$title', '$slug', '$category', '$level', '$instructor_name', '$short_description', '$full_description', '$cover', '$duration_text', '$status', $is_live, $featured, $is_active, $sort_order)
        ");
    }
}

if (!function_exists('delete_online_course')) {
    function delete_online_course($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM online_courses WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('course_lessons')) {
    function course_lessons($courseId) {
        global $conn;
        $courseId = (int)$courseId;

        return q_all("
            SELECT *
            FROM online_course_lessons
            WHERE course_id = $courseId
              AND is_active = 1
            ORDER BY sort_order ASC, id ASC
        ");
    }
}

if (!function_exists('admin_course_lessons')) {
    function admin_course_lessons($courseId) {
        global $conn;
        $courseId = (int)$courseId;

        return q_all("
            SELECT *
            FROM online_course_lessons
            WHERE course_id = $courseId
            ORDER BY sort_order ASC, id ASC
        ");
    }
}

if (!function_exists('save_course_lesson')) {
    function save_course_lesson($data) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $course_id = (int)($data['course_id'] ?? 0);
        $title = $conn->real_escape_string(trim($data['title'] ?? ''));
        $lesson_type = $conn->real_escape_string(trim($data['lesson_type'] ?? 'grabada'));
        $video_url = $conn->real_escape_string(trim($data['video_url'] ?? ''));
        $live_url = $conn->real_escape_string(trim($data['live_url'] ?? ''));
        $scheduled_at_raw = trim($data['scheduled_at'] ?? '');
        $scheduled_at = $scheduled_at_raw !== '' ? "'" . $conn->real_escape_string($scheduled_at_raw) . "'" : "NULL";
        $duration_text = $conn->real_escape_string(trim($data['duration_text'] ?? ''));
        $description = $conn->real_escape_string(trim($data['description'] ?? ''));
        $is_preview = !empty($data['is_preview']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($id > 0) {
            return $conn->query("
                UPDATE online_course_lessons SET
                    title = '$title',
                    lesson_type = '$lesson_type',
                    video_url = '$video_url',
                    live_url = '$live_url',
                    scheduled_at = $scheduled_at,
                    duration_text = '$duration_text',
                    description = '$description',
                    is_preview = $is_preview,
                    is_active = $is_active,
                    sort_order = $sort_order
                WHERE id = $id
            ");
        }

        return $conn->query("
            INSERT INTO online_course_lessons
            (course_id, title, lesson_type, video_url, live_url, scheduled_at, duration_text, description, is_preview, is_active, sort_order)
            VALUES
            ($course_id, '$title', '$lesson_type', '$video_url', '$live_url', $scheduled_at, '$duration_text', '$description', $is_preview, $is_active, $sort_order)
        ");
    }
}

if (!function_exists('delete_course_lesson')) {
    function delete_course_lesson($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM online_course_lessons WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('course_materials')) {
    function course_materials($courseId) {
        global $conn;
        $courseId = (int)$courseId;

        return q_all("
            SELECT *
            FROM online_course_materials
            WHERE course_id = $courseId
              AND is_active = 1
            ORDER BY sort_order ASC, id ASC
        ");
    }
}

if (!function_exists('admin_course_materials')) {
    function admin_course_materials($courseId) {
        global $conn;
        $courseId = (int)$courseId;

        return q_all("
            SELECT *
            FROM online_course_materials
            WHERE course_id = $courseId
            ORDER BY sort_order ASC, id ASC
        ");
    }
}

if (!function_exists('save_course_material')) {
    function save_course_material($data, $filePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $course_id = (int)($data['course_id'] ?? 0);
        $title = $conn->real_escape_string(trim($data['title'] ?? ''));
        $material_type = $conn->real_escape_string(trim($data['material_type'] ?? 'pdf'));
        $external_url = $conn->real_escape_string(trim($data['external_url'] ?? ''));
        $description = $conn->real_escape_string(trim($data['description'] ?? ''));
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($id > 0) {
            $current = q_one("SELECT * FROM online_course_materials WHERE id = $id LIMIT 1");
            $file = $filePath ?: ($current['file_path'] ?? '');
            $file = $conn->real_escape_string($file);

            return $conn->query("
                UPDATE online_course_materials SET
                    title = '$title',
                    material_type = '$material_type',
                    file_path = '$file',
                    external_url = '$external_url',
                    description = '$description',
                    is_active = $is_active,
                    sort_order = $sort_order
                WHERE id = $id
            ");
        }

        $file = $conn->real_escape_string($filePath ?? '');

        return $conn->query("
            INSERT INTO online_course_materials
            (course_id, title, material_type, file_path, external_url, description, is_active, sort_order)
            VALUES
            ($course_id, '$title', '$material_type', '$file', '$external_url', '$description', $is_active, $sort_order)
        ");
    }
}

if (!function_exists('delete_course_material')) {
    function delete_course_material($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM online_course_materials WHERE id = $id LIMIT 1");
    }
}

/* ===== MODULO RED SOCIAL ===== */

if (!function_exists('admin_all_social_posts')) {
    function admin_all_social_posts() {
        return q_all("SELECT * FROM social_posts ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC");
    }
}

if (!function_exists('public_all_social_posts')) {
    function public_all_social_posts() {
        return q_all("SELECT * FROM social_posts WHERE is_active = 1 ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC");
    }
}

if (!function_exists('get_social_post')) {
    function get_social_post($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM social_posts WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('save_social_post')) {
    function save_social_post($data, $imagePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $title = $conn->real_escape_string(trim($data['title'] ?? ''));
        $category = $conn->real_escape_string(trim($data['category'] ?? ''));
        $content = $conn->real_escape_string(trim($data['content'] ?? ''));
        $video_url = $conn->real_escape_string(trim($data['video_url'] ?? ''));
        $external_url = $conn->real_escape_string(trim($data['external_url'] ?? ''));
        $social_platform = $conn->real_escape_string(trim($data['social_platform'] ?? ''));
        $featured = !empty($data['featured']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($id > 0) {
            $current = get_social_post($id);
            $image = $imagePath ?: ($current['image_path'] ?? '');
            $image = $conn->real_escape_string($image);

            return $conn->query("
                UPDATE social_posts SET
                    title = '$title',
                    category = '$category',
                    content = '$content',
                    image_path = '$image',
                    video_url = '$video_url',
                    external_url = '$external_url',
                    social_platform = '$social_platform',
                    featured = $featured,
                    is_active = $is_active,
                    sort_order = $sort_order
                WHERE id = $id
            ");
        }

        $image = $conn->real_escape_string($imagePath ?? '');

        return $conn->query("
            INSERT INTO social_posts
            (title, category, content, image_path, video_url, external_url, social_platform, featured, is_active, sort_order)
            VALUES
            ('$title', '$category', '$content', '$image', '$video_url', '$external_url', '$social_platform', $featured, $is_active, $sort_order)
        ");
    }
}

if (!function_exists('delete_social_post')) {
    function delete_social_post($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM social_posts WHERE id = $id LIMIT 1");
    }
}

/* ===== MODULO CARNETS ===== */

if (!function_exists('admin_all_cards')) {
    function admin_all_cards() {
        return q_all("SELECT * FROM digital_cards ORDER BY created_at DESC, id DESC");
    }
}

if (!function_exists('get_card_item')) {
    function get_card_item($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM digital_cards WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('save_card_item')) {
    function save_card_item($data, $photoPath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $full_name = $conn->real_escape_string(trim($data['full_name'] ?? ''));
        $role_name = $conn->real_escape_string(trim($data['role_name'] ?? ''));
        $phone = $conn->real_escape_string(trim($data['phone'] ?? ''));
        $email = $conn->real_escape_string(trim($data['email'] ?? ''));
        $qr_text = $conn->real_escape_string(trim($data['qr_text'] ?? ''));
        $member_type = $conn->real_escape_string(trim($data['member_type'] ?? ''));
        $card_code = $conn->real_escape_string(trim($data['card_code'] ?? ''));
        $issue_date = $conn->real_escape_string(trim($data['issue_date'] ?? ''));
        $expires_at = $conn->real_escape_string(trim($data['expires_at'] ?? ''));
        $is_active = !empty($data['is_active']) ? 1 : 0;

        if ($id > 0) {
            $current = get_card_item($id);
            $photo = $photoPath ?: ($current['photo_path'] ?? '');
            $photo = $conn->real_escape_string($photo);

            return $conn->query("
                UPDATE digital_cards SET
                    full_name = '$full_name',
                    role_name = '$role_name',
                    phone = '$phone',
                    email = '$email',
                    photo_path = '$photo',
                    qr_text = '$qr_text',
                    member_type = '$member_type',
                    card_code = '$card_code',
                    issue_date = '$issue_date',
                    expires_at = '$expires_at',
                    is_active = $is_active
                WHERE id = $id
            ");
        }

        $photo = $conn->real_escape_string($photoPath ?? '');

        return $conn->query("
            INSERT INTO digital_cards
            (full_name, role_name, phone, email, photo_path, qr_text, member_type, card_code, issue_date, expires_at, is_active)
            VALUES
            ('$full_name', '$role_name', '$phone', '$email', '$photo', '$qr_text', '$member_type', '$card_code', '$issue_date', '$expires_at', $is_active)
        ");
    }
}

if (!function_exists('delete_card_item')) {
    function delete_card_item($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM digital_cards WHERE id = $id LIMIT 1");
    }
}

/* ===== MODULO DESCARGAS ===== */

if (!function_exists('admin_all_downloads')) {
    function admin_all_downloads() {
        return q_all("SELECT * FROM download_resources ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC");
    }
}

if (!function_exists('public_all_downloads')) {
    function public_all_downloads() {
        return q_all("SELECT * FROM download_resources WHERE is_active = 1 ORDER BY featured DESC, sort_order ASC, created_at DESC, id DESC");
    }
}

if (!function_exists('get_download_item')) {
    function get_download_item($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM download_resources WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('save_download_item')) {
    function save_download_item($data, $filePath = null) {
        global $conn;

        $id = !empty($data['id']) ? (int)$data['id'] : 0;
        $title = $conn->real_escape_string(trim($data['title'] ?? ''));
        $category = $conn->real_escape_string(trim($data['category'] ?? ''));
        $description = $conn->real_escape_string(trim($data['description'] ?? ''));
        $external_url = $conn->real_escape_string(trim($data['external_url'] ?? ''));
        $featured = !empty($data['featured']) ? 1 : 0;
        $is_active = !empty($data['is_active']) ? 1 : 0;
        $sort_order = isset($data['sort_order']) ? (int)$data['sort_order'] : 0;

        if ($id > 0) {
            $current = get_download_item($id);
            $file = $filePath ?: ($current['file_path'] ?? '');
            $file = $conn->real_escape_string($file);

            return $conn->query("
                UPDATE download_resources SET
                    title = '$title',
                    category = '$category',
                    description = '$description',
                    file_path = '$file',
                    external_url = '$external_url',
                    featured = $featured,
                    is_active = $is_active,
                    sort_order = $sort_order
                WHERE id = $id
            ");
        }

        $file = $conn->real_escape_string($filePath ?? '');

        return $conn->query("
            INSERT INTO download_resources
            (title, category, description, file_path, external_url, featured, is_active, sort_order)
            VALUES
            ('$title', '$category', '$description', '$file', '$external_url', $featured, $is_active, $sort_order)
        ");
    }
}

if (!function_exists('delete_download_item')) {
    function delete_download_item($id) {
        global $conn;
        $id = (int)$id;
        return $conn->query("DELETE FROM download_resources WHERE id = $id LIMIT 1");
    }
}
/* ===== MODULO DENUNCIAS PREMIUM ===== */

if (!function_exists('admin_all_complaints')) {
    function admin_all_complaints() {
        return q_all("
            SELECT *
            FROM complaints
            ORDER BY created_at DESC, id DESC
        ");
    }
}

if (!function_exists('get_complaint_item')) {
    function get_complaint_item($id) {
        global $conn;
        $id = (int)$id;
        return q_one("SELECT * FROM complaints WHERE id = $id LIMIT 1");
    }
}

if (!function_exists('get_complaint_by_code')) {
    function get_complaint_by_code($code) {
        global $conn;
        $code = $conn->real_escape_string(trim($code));
        return q_one("SELECT * FROM complaints WHERE complaint_code = '$code' LIMIT 1");
    }
}

if (!function_exists('update_complaint_admin')) {
    function update_complaint_admin($id, $data) {
        global $conn;

        $id = (int)$id;
        $category = $conn->real_escape_string(trim($data['category'] ?? 'General'));
        $priority = $conn->real_escape_string(trim($data['priority'] ?? 'Media'));
        $status = $conn->real_escape_string(trim($data['status'] ?? 'Pendiente'));
        $admin_notes = $conn->real_escape_string(trim($data['admin_notes'] ?? ''));

        return $conn->query("
            UPDATE complaints SET
                category = '$category',
                priority = '$priority',
                status = '$status',
                admin_notes = '$admin_notes'
            WHERE id = $id
        ");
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