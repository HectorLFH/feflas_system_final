<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Sobre nosotros';
include __DIR__ . '/includes/header.php';

$historias = [
    'flavio' => [
        'titulo' => 'Flavio Suero',
        'subtitulo' => 'Dirigente revolucionario y símbolo de lucha estudiantil',
        'imagen' => '/feflas_system_final/assets/img/flavio-suero.jpg',
        'resumen' => 'Asesinado el 20 de febrero de 1969 a los 23 años, su legado inspira el nombre, la identidad y la causa histórica de FEFLAS.',
        'contenido' => '
            <p><strong>César Augusto Contreras Suero</strong>, conocido como <strong>Flavio Suero</strong>, nació el 9 de octubre de 1946 en Santo Domingo. Desde joven mostró gran inteligencia, sensibilidad social y un fuerte sentido de solidaridad. Vivió una infancia marcada por dificultades materiales, trabajo temprano y una fuerte conciencia de la realidad popular.</p>

            <p>Su vida política se orientó hacia la izquierda. Militó en el Movimiento Revolucionario 14 de Junio y luego en el Movimiento Popular Dominicano (MPD). Participó en procesos revolucionarios y fue parte de una generación que asumió la organización, el riesgo y la convicción como forma de vida.</p>

            <p>El documento señala que fue orientado políticamente por Amín Abel Hasbún y que militó junto a Maximiliano Gómez y Amaury Germán Aristy en el MPD. Fue asesinado el 20 de febrero de 1969, a la edad de 23 años, en medio del clima represivo de los 12 años de Balaguer. Su entierro fue un mar humano.</p>

            <p>Su nombre fue asumido por un grupo estudiantil de la UASD: el <strong>Frente Estudiantil Flavio Suero (FEFLAS)</strong>, como símbolo de memoria, dignidad, organización y defensa estudiantil.</p>
        '
    ],
    'amin' => [
        'titulo' => 'Amín Abel Hasbún',
        'subtitulo' => 'Excelencia académica, liderazgo estudiantil y firmeza política',
        'imagen' => '/feflas_system_final/assets/img/amin-abel.jpg',
        'resumen' => 'Ingeniero civil Summa Cum Laude, dirigente estudiantil y revolucionario asesinado el 24 de septiembre de 1970.',
        'contenido' => '
            <p><strong>Amín Abel Hasbún</strong> nació el 12 de octubre de 1942 en Santo Domingo. Cursó estudios en La Salle y luego se graduó como ingeniero civil Summa Cum Laude en la UASD. Fue uno de los dirigentes estudiantiles más relevantes de su época y una figura central en la lucha política dominicana.</p>

            <p>Participó en actividades clandestinas contra la dictadura de Trujillo, en las movilizaciones por la autonomía universitaria, en la Federación de Estudiantes Dominicanos (FED) y en la Revolución de Abril de 1965. Su liderazgo unió capacidad organizativa, formación teórica y coraje político.</p>

            <p>El documento también destaca que orientó la fundación del grupo estudiantil Flavio Suero en la UASD, estableciendo una conexión histórica directa entre su pensamiento y el origen simbólico de FEFLAS. Fue asesinado el 24 de septiembre de 1970.</p>

            <p>Su legado representa disciplina, excelencia, conciencia política y responsabilidad histórica frente a la transformación social.</p>
        '
    ],
    'moreno' => [
        'titulo' => 'Maximiliano Gómez “El Moreno”',
        'subtitulo' => 'Carisma, organización y radical compromiso con la justicia social',
        'imagen' => '/feflas_system_final/assets/img/maximiliano-gomez.jpg',
        'resumen' => 'Uno de los líderes revolucionarios más influyentes de su generación, fallecido en 1971 en circunstancias misteriosas.',
        'contenido' => '
            <p><strong>Maximiliano Gómez Horacio</strong>, conocido como <strong>El Moreno</strong>, fue un dirigente revolucionario de alto impacto político y organizativo. Compañeros y documentos de época lo describen como un líder respetado, fuerte, disciplinado y profundamente carismático.</p>

            <p>Participó en entrenamientos militares, tareas organizativas, procesos clandestinos y articulación política dentro del MPD. Su figura ejercía un poder de convocatoria notable entre militantes, jóvenes y sectores populares. </p>

            <p>Murió el 23 de mayo de 1971 en Bruselas, Bélgica, en circunstancias descritas como misteriosas. Su corta vida dejó una huella intensa dentro del pensamiento y la práctica revolucionaria dominicana. </p>
        '
    ],
    'luchas' => [
        'titulo' => 'Las luchas estudiantiles y la destrujillización',
        'subtitulo' => 'Autonomía, resistencia y democracia',
        'imagen' => '/feflas_system_final/assets/img/luchas-estudiantiles.jpg',
        'resumen' => 'Las movilizaciones estudiantiles de 1961 marcaron la lucha por la autonomía universitaria y la ruptura con el aparato trujillista.',
        'contenido' => '
            <p>Tras el ajusticiamiento de Trujillo, los estudiantes de la Universidad de Santo Domingo dieron pasos decisivos para organizarse y reclamar autonomía y fuero universitario. En ese contexto se fundó la <strong>Federación de Estudiantes Dominicanos (FED)</strong>.</p>

            <p>En octubre de 1961 se produjeron movilizaciones intensas contra los símbolos y estructuras del trujillismo. La respuesta represiva del Estado dejó muertos, heridos y detenidos, pero fortaleció el movimiento estudiantil como actor histórico de cambio.</p>

            <p>Estas jornadas fueron descritas como parte de la “Revolución de los Estudiantes”, un episodio clave en la destrujillización, la defensa de la universidad pública y la construcción democrática del país.</p>

            <p>FEFLAS asume esa herencia como compromiso activo con la organización, la conciencia crítica y la defensa de los estudiantes. </p>
        '
    ]
];

$timeline = [
    ['fecha' => '1942', 'titulo' => 'Nace Amín Abel Hasbún', 'texto' => 'Su trayectoria estudiantil y revolucionaria marcaría profundamente la historia universitaria dominicana.'],
    ['fecha' => '1946', 'titulo' => 'Nace Flavio Suero', 'texto' => 'Su vida estaría unida al compromiso político, la militancia y la causa popular.'],
    ['fecha' => '1961', 'titulo' => 'Luchas por la destrujillización', 'texto' => 'El movimiento estudiantil impulsa autonomía, fuero universitario y ruptura con los símbolos del régimen.'],
    ['fecha' => '1965', 'titulo' => 'Revolución de Abril', 'texto' => 'Diversos dirigentes estudiantiles y revolucionarios se integran a la lucha armada y política.'],
    ['fecha' => '1969', 'titulo' => 'Asesinato de Flavio Suero', 'texto' => 'Su muerte lo convierte en símbolo de firmeza, sacrificio y memoria histórica.'],
    ['fecha' => '1970', 'titulo' => 'Asesinato de Amín Abel', 'texto' => 'Su legado consolida una referencia ética, académica y revolucionaria.'],
    ['fecha' => '1971', 'titulo' => 'Muerte de Maximiliano Gómez', 'texto' => 'Su figura queda como emblema de liderazgo y compromiso radical con la justicia social.']
];
?>

<section class="about-premium-hero">
    <div class="container about-premium-grid">
        <div class="reveal">
            <span class="premium-chip">FEFLAS · Memoria viva</span>
            <h1>Una historia que no se archiva: se honra, se defiende y se proyecta</h1>
            <p>
                FEFLAS representa una herencia de lucha, conciencia estudiantil y compromiso con las causas justas.
                Nuestra identidad nace del legado histórico de figuras revolucionarias y de las grandes jornadas estudiantiles que ayudaron a transformar el país.
            </p>

            <div class="premium-actions">
                <a href="#nuestra-esencia" class="btn btn-yellow">Conocer nuestra esencia</a>
                <a href="#historia-tabs" class="btn btn-outline">Explorar historia</a>
            </div>

            <div class="legacy-stats">
                <div class="legacy-stat reveal">
                    <strong class="counter" data-target="4">0</strong>
                    <span>Ejes históricos</span>
                </div>
                <div class="legacy-stat reveal">
                    <strong class="counter" data-target="1961">0</strong>
                    <span>Año clave de lucha</span>
                </div>
                <div class="legacy-stat reveal">
                    <strong class="counter" data-target="100">0</strong>
                    <span>% compromiso estudiantil</span>
                </div>
            </div>
        </div>

        <div class="premium-feature-card reveal">
            <div class="feature-glow"></div>
            <div class="feature-content">
                <span class="premium-chip alt">Nuestra base</span>
                <h3>Legado, organización y visión</h3>
                <p>
                    No solo recordamos nombres: proyectamos principios. FEFLAS une memoria histórica, liderazgo estudiantil y acción organizada para responder a las necesidades reales del presente universitario.
                </p>

                <div class="feature-pill-list">
                    <span>Memoria histórica</span>
                    <span>Identidad combativa</span>
                    <span>Participación real</span>
                    <span>Compromiso social</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section essence-section" id="nuestra-esencia">
    <div class="container">
        <div class="section-title reveal">
            <h2>Nuestra esencia</h2>
            <p>Una organización estudiantil que conecta historia, conciencia y acción.</p>
        </div>

        <div class="essence-grid">
            <div class="essence-card reveal">
                <h3>Quiénes somos</h3>
                <p>
                    Somos un frente estudiantil que honra una tradición histórica de lucha, organización y defensa de los derechos del estudiantado, con una visión moderna, activa y transformadora.
                </p>
            </div>

            <div class="essence-card reveal">
                <h3>Misión</h3>
                <p>
                    Representar y acompañar a los estudiantes mediante orientación, participación, incidencia y acciones concretas que aporten al bienestar universitario y al desarrollo colectivo.
                </p>
            </div>

            <div class="essence-card reveal">
                <h3>Visión</h3>
                <p>
                    Consolidarnos como una referencia estudiantil innovadora, democrática y comprometida, capaz de combinar memoria histórica con soluciones modernas para la comunidad universitaria.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section tabs-history-section" id="historia-tabs">
    <div class="container">
        <div class="section-title reveal">
            <h2>Historia interactiva</h2>
            <p>Explora cada referente y descubre cómo su legado forma parte de nuestra identidad.</p>
        </div>

        <div class="history-tabs-shell reveal">
            <div class="history-tabs-nav">
                <?php $first = true; foreach ($historias as $key => $item): ?>
                    <button class="history-tab-btn <?= $first ? 'active' : '' ?>" type="button" data-tab="<?= e($key) ?>">
                        <?= e($item['titulo']) ?>
                    </button>
                <?php $first = false; endforeach; ?>
            </div>

            <div class="history-tabs-content">
                <?php $first = true; foreach ($historias as $key => $item): ?>
                    <div class="history-tab-panel <?= $first ? 'active' : '' ?>" id="tab-<?= e($key) ?>">
                        <div class="history-panel-grid">
                            <div class="history-panel-media">
                                <img src="<?= e($item['imagen']) ?>" alt="<?= e($item['titulo']) ?>" loading="lazy">
                            </div>

                            <div class="history-panel-copy">
                                <span class="premium-chip light"><?= e($item['subtitulo']) ?></span>
                                <h3><?= e($item['titulo']) ?></h3>
                                <p class="history-panel-summary"><?= e($item['resumen']) ?></p>
                                <?= $item['contenido'] ?>
                            </div>
                        </div>
                    </div>
                <?php $first = false; endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="section timeline-section">
    <div class="container">
        <div class="section-title reveal">
            <h2>Timeline histórica</h2>
            <p>Momentos que construyen la memoria política y estudiantil que inspira a FEFLAS.</p>
        </div>

        <div class="premium-timeline">
            <?php foreach ($timeline as $item): ?>
                <div class="timeline-item reveal">
                    <div class="timeline-dot"></div>
                    <div class="timeline-date"><?= e($item['fecha']) ?></div>
                    <div class="timeline-card">
                        <h3><?= e($item['titulo']) ?></h3>
                        <p><?= e($item['texto']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabButtons = document.querySelectorAll('.history-tab-btn');
    const tabPanels = document.querySelectorAll('.history-tab-panel');

    tabButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const target = button.getAttribute('data-tab');

            tabButtons.forEach(function (btn) {
                btn.classList.remove('active');
            });

            tabPanels.forEach(function (panel) {
                panel.classList.remove('active');
            });

            button.classList.add('active');

            const targetPanel = document.getElementById('tab-' + target);
            if (targetPanel) {
                targetPanel.classList.add('active');
            }
        });
    });

    const counters = document.querySelectorAll('.counter');
    let countersStarted = false;

    function animateCounter(el) {
        const target = parseInt(el.getAttribute('data-target'), 10) || 0;
        let current = 0;
        const increment = Math.max(1, Math.ceil(target / 80));

        const timer = setInterval(function () {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            el.textContent = current;
        }, 20);
    }

    function runCounters() {
        if (countersStarted) return;
        countersStarted = true;
        counters.forEach(animateCounter);
    }

    const revealItems = document.querySelectorAll('.reveal');
    const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');

                if (entry.target.classList.contains('legacy-stats') || entry.target.querySelector('.counter')) {
                    runCounters();
                }
            }
        });
    }, { threshold: 0.18 });

    revealItems.forEach(function (item) {
        observer.observe(item);
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
