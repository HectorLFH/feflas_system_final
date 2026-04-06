<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/data.php';
$pageTitle = 'Portal principal';
$news = latest_news(2);
$events = latest_events(3);
$board = latest_board(4);
$totalMembers = count_table('members') + count_table('join_requests');
$totalComplaints = count_table('complaints');
$totalEvents = count_table('events');
$totalDonations = q_one("SELECT COALESCE(SUM(amount),0) total FROM donations")['total'] ?? 0;
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="container hero-grid">
    <div class="hero-card">
      <h1>Portal Del Frente<br>Estudiantil Flavio Suero (FEFLAS06) Recinto Uasd Santiago</h1>
      <p>Por una universidad transparente, organizada y con mejores condiciones para tod@s. Plataforma institucional del Frente Estudiantil Flavio Suero.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap">
        <a class="btn btn-yellow" href="/feflas_system_final/unete.php">Únete a FEFLAS</a>
        <a class="btn btn-outline" href="/feflas_system_final/noticias.php">Ver noticias</a>
      </div>
      <div class="kpis">
        <div class="kpi"><b><?= $totalMembers ?></b><span>Miembros / solicitudes</span></div>
        <div class="kpi"><b><?= $totalComplaints ?></b><span>Denuncias registradas</span></div>
        <div class="kpi"><b><?= $totalEvents ?></b><span>Eventos programados</span></div>
        <div class="kpi"><b>RD$ <?= number_format((float)$totalDonations, 0) ?></b><span>Donaciones acumuladas</span></div>
      </div>
    </div>
    <div class="hero-card">
      <img src="/feflas_system_final/assets/img/2.png" alt="UASD y FEFLAS" style="border-radius:12px;height:625px;object-fit:cover;width:100%">
    </div>
  </div>
</section>

<section class="section">
  <div class="container grid-5">
    <?php
    $features = [
      ['📰','Noticias','Mantente informado sobre la agenda y las novedades universitarias.','noticias.php'],
      ['📅','Eventos','Consulta actividades, asambleas, jornadas y talleres FEFLAS.','eventos.php'],
      ['🚨','Denuncias','Reporta irregularidades, abusos o problemas de tu facultad.','denuncias.php'],
      ['👥','Directiva','Conoce a la directiva nacional y las sucursales del país.','directiva.php'],
      ['🎓','Sobre nosotros','Historia, luchas estudiantiles y honor a los estudiantes caídos.','sobre-nosotros.php'],
    ];
    foreach($features as $f): ?>
      <article class="feature-card">
        <div class="icon"><?= $f[0] ?></div>
        <h3><?= e($f[1]) ?></h3>
        <p><?= e($f[2]) ?></p>
        <a class="btn btn-primary" href="/feflas_system_final/<?= $f[3] ?>">Leer más</a>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <div class="container two-col">
    <div class="card">
      <div class="section-title"><h2>Últimas Noticias</h2><a class="btn btn-outline small" href="/feflas_system_final/noticias.php">Ver todas</a></div>
      <div class="cards-2">
        <?php foreach($news as $n): ?>
          <article class="news-card">
            <img src="/feflas_system_final/<?= e($n['image_path'] ?: 'assets/img/1.jpeg') ?>" alt="">
            <h3><?= e($n['title']) ?></h3>
            <div class="meta"><span><?= e($n['category']) ?></span><span><?= date('d M Y', strtotime($n['created_at'])) ?></span></div>
            <p><?= e($n['excerpt']) ?></p>
            <a class="btn btn-primary" href="/feflas_system_final/noticias.php">Leer más</a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
    <div>
      <div class="card side-list" style="margin-bottom:20px">
        <div class="section-title"><h2>Próximos Eventos</h2></div>
        <?php foreach($events as $ev): ?>
          <div class="side-item">
            <div class="bullet"></div>
            <div>
              <strong><?= e($ev['title']) ?></strong><br>
              <span class="small-text"><?= date('d M Y', strtotime($ev['start_date'])) ?> · <?= e($ev['location']) ?></span>
            </div>
          </div>
        <?php endforeach; ?>
        <a class="btn btn-yellow" href="/feflas_system_final/eventos.php">Ver calendario</a>
      </div>
      <div class="card panel-links side-list" style="margin-bottom:20px">
        <div class="section-title"><h2>Enlaces Directos</h2></div>
         <a href="/feflas_system_final/materiales.php">Solicitar materiales <span>›</span></a>
         <a href="/feflas_system_final/red-social.php">Red social FEFLista <span>›</span></a>
         <a href="/feflas_system_final/donaciones.php">Donar al FEFLAS <span>›</span></a>
        <a href="/feflas_system_final/carnet.php">Carnet digital <span>›</span></a>
        <a href="/feflas_system_final/cursos-online.php">Cursos Online <span>›</span></a>
        <a href="/feflas_system_final/descargas.php">Descargas<span>›</span></a>


      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container two-col">
    <div class="card">
      <div class="section-title"><h2>Junta Directiva</h2><a class="btn btn-yellow small" href="/feflas_system_final/directiva.php">Conocer directiva</a></div>
      <div class="people">
        <?php foreach($board as $m): ?>
        <article class="person">
          <img src="/feflas_system_final/<?= e($m['photo_path'] ?: 'assets/img/Favio%20Suero.jpeg') ?>" alt="">
          <h4><?= e($m['name']) ?></h4>
          <p><?= e($m['role']) ?></p>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="card side-list">
      <div class="section-title"><h2>Sobre FEFLAS</h2></div>
      <p>Somos una organización estudiantil comprometida con la defensa de los derechos del estudiantado, la transparencia universitaria y la participación democrática en la UASD y otros espacios académicos.</p>
      <img src="/feflas_system_final/assets/img/Nuevo Logo FeFlasss.png" alt="Logo of the Frente Estudiantil Flavio Suero FEFLAS, displaying the organizations name and an image of student leader Flavio Suero, set against a background representing university activism in the Dominican Republic, conveying a tone of unity and determination for student rights." style="border-radius:16px;height:350px;object-fit:cover;width:100%;margin:12px 0">
      <a class="btn btn-primary" href="/feflas_system_final/sobre-nosotros.php">Conocer historia</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="container cta">
    <div>
      <h2 style="margin:0;font-size:34px">Plataforma institucional FEFLAS</h2>
      <div>Noticias · Eventos · Carnets · Denuncias · Libros · Materiales · Orientaciones · Donaciones</div>
    </div>
    <div style="display:flex;gap:12px;flex-wrap:wrap">
      <a class="btn btn-yellow" href="/feflas_system_final/login.php">Acceso administrativo</a>
      <a class="btn btn-outline" href="/feflas_system_final/unete.php">Quiero formar parte</a>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
