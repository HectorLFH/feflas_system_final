<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';

$pageTitle = 'Resultados de búsqueda';
include __DIR__ . '/includes/header.php';

$q = trim($_GET['q'] ?? '');
?>

<section class="section">
    <div class="container">
        <h2>Resultados para: "<?= e($q) ?>"</h2>

        <?php if ($q === ''): ?>
            <p>No ingresaste ningún término de búsqueda.</p>
        <?php else: ?>

        <?php
        $qSafe = $conn->real_escape_string($q);

        $news = $conn->query("SELECT title FROM news WHERE title LIKE '%$qSafe%'");
        $events = $conn->query("SELECT title FROM events WHERE title LIKE '%$qSafe%'");
        ?>

        <h3>Noticias</h3>
        <?php if ($news && $news->num_rows > 0): ?>
            <ul>
                <?php while ($row = $news->fetch_assoc()): ?>
                    <li><?= e($row['title']) ?></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>No se encontraron noticias.</p>
        <?php endif; ?>

        <h3>Eventos</h3>
        <?php if ($events && $events->num_rows > 0): ?>
            <ul>
                <?php while ($row = $events->fetch_assoc()): ?>
                    <li><?= e($row['title']) ?></li>
                <?php endwhile; ?>
            </ul>
        <?php else: ?>
            <p>No se encontraron eventos.</p>
        <?php endif; ?>

        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>