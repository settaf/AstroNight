
<?php
session_start();
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT * FROM seances ORDER BY date_seance ASC');
$seances = $stmt->fetchAll();

// Message flash (confirmation après ajout, modification, suppression)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>



<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>AstroNight | Telescope Sessions</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700;800&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="site-header">
        <a class="logo" href="#"><svg class="brand" viewBox="0 0 24 24" aria-hidden="true">
                <path d="m3 10 14-7 3 6-14 6zM11 13l-4 9M12 13l5 9M12 13v8" />
            </svg> AstroNight</a>
        <nav><a href="#">Observatories</a><a href="#">Live Sky Cam</a><a href="#">Telescope Sessions</a><a
                href="#">Events</a><a href="#">Community</a><a href="#">About</a></nav>
        <div class="actions"><a class="icon" href="#" aria-label="Search"><svg class="" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg></a><a class="icon" href="#" aria-label="Account"><svg class="" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <circle cx="12" cy="9" r="3.5" />
                    <path d="M5.5 19c1.5-5 11.5-5 13 0" />
                </svg></a><a class="book" href="#sessions">Book a Session</a></div>
    </header>
    <main>
        <section class="hero"><img class="art andromeda" src="assets/session-1.jpg" alt=""><img class="art moon"
                src="assets/hero-galaxy-right.jpg" alt="">
            <div class="hero-copy">
                <div class="hero-logo">AstroNight</div>
                <h1>EXPLORE THE UNIVERSE TONIGHT</h1>
                <p>Reserve time on research-grade telescopes. Witness deep-space nebulae,<br class="desktop"> planets,
                    and celestial wonders with expert astronomers.</p>
            </div>
            <form class="search"><svg class="" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg><input type="search" aria-label="Search sessions"
                    placeholder="Search celestial events, telescopes, or locations..."></form>
        </section>
        <section class="sessions" id="sessions">
            <div class="filters"><a class="active" href="#">All Sessions</a><a href="#">Deep Space</a><a href="#">Moon
                    &amp; Planets</a><a href="#">Astrophotography</a><a href="#">Meteor Showers</a><a href="#">Guided
                    Tours</a><a href="#">Youth &amp; Families</a></div>
            <div class="heading">
                <h2>Upcoming Telescope Observation Sessions</h2>
                <div class="right"><span class="availability"><i></i> Filter by availability</span><a class="view"
                        href="#">View All (18)</a></div>
            </div>
            <div class="grid">
                <?php if ($flash): ?>
                    <p class="message"><?= htmlspecialchars($flash) ?></p>
                <?php endif; ?>

                <?php if (empty($seances)): ?>
                    <p>Aucune séance pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($seances as $s): ?>
                        <article class="card"><img src="assets/session-1.jpg" alt="Andromeda galaxy">
                            <div class="body">
                                <h3><?= htmlspecialchars($s['titre']) ?></h3>
                                <p class="equipment"><?= htmlspecialchars($s['description']) ?></p>
                                <p class="date"><svg class="" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="5" width="18" height="16" rx="2" />
                                        <path d="M3 10h18M8 3v4M16 3v4" />
                                    </svg><?= htmlspecialchars($s['date_seance']) ?></p>
                                <div class="tags"><span>Deep Space</span><span><?= htmlspecialchars($s['niveau']) ?></span></div>
                                <div class="bottom">
                                    <p><b><?= number_format($s['prix'], 2) ?> DH</b> / person
                                    <small>● <?= (int) $s['capacite'] ?> spots left</small>
                                    </p>
                                    <a href="#">Book Spot</a>
                                </div>
                            </div>
                    </article>
                    <?php endforeach; ?>
                <?php endif; ?>
                <!-- <article class="card"><img src="assets/session-1.jpg" alt="Andromeda galaxy">
                    <div class="body">
                        <h3>Deep Space &amp; Andromeda Hunt</h3>
                        <p class="equipment">Meade LX600 16” Schmidt-Cassegrain</p>
                        <p class="date"><svg class="" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M3 10h18M8 3v4M16 3v4" />
                            </svg>Tonight, 9:30 PM - 11:30 PM</p>
                        <div class="tags"><span>Deep Space</span><span>Expert Guide</span></div>
                        <div class="bottom">
                            <p><b>$45</b> / person<small>● 4 spots left</small></p><a href="#">Book Spot</a>
                        </div>
                    </div>
                </article>
                <article class="card purple"><img src="assets/session-2.jpg" alt="Saturn">
                    <div class="body">
                        <h3>Saturn &amp; Lunar Crater Tour</h3>
                        <p class="equipment">PlaneWave CDK20 Telescope</p>
                        <p class="date"><svg class="" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M3 10h18M8 3v4M16 3v4" />
                            </svg>Oct 14, 8:00 PM - 10:00 PM</p>
                        <div class="tags"><span>Planetary</span><span>Family Friendly</span></div>
                        <div class="bottom">
                            <p><b>$35</b> / person<small>● 2 spots left</small></p><a href="#">Book Spot</a>
                        </div>
                    </div>
                </article>
                <article class="card"><img src="assets/session-3.jpg" alt="Orion nebula">
                    <div class="body">
                        <h3>Astrophotography: Orion Nebula</h3>
                        <p class="equipment">Ritchey-Chrétien 14” Reflector</p>
                        <p class="date"><svg class="" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M3 10h18M8 3v4M16 3v4" />
                            </svg>Oct 16, 10:00 PM - 1:00 AM</p>
                        <div class="tags"><span>Photography</span><span>Advanced</span></div>
                        <div class="bottom">
                            <p><b>$65</b> / person<small class="warning">● 1 spot left · Selling Fast</small></p><a
                                href="#">Book Spot</a>
                        </div>
                    </div>
                </article>
                <article class="card purple"><img src="assets/session-4.jpg" alt="Meteor shower and moon">
                    <div class="body">
                        <h3>Meteor Shower &amp; Moon Watch</h3>
                        <p class="equipment">Celestron C14 EdgeHD</p>
                        <p class="date"><svg class="" viewBox="0 0 24 24" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M3 10h18M8 3v4M16 3v4" />
                            </svg>Oct 18, 9:00 PM - 11:30 PM</p>
                        <div class="tags"><span>Meteor Shower</span><span>All Ages</span></div>
                        <div class="bottom">
                            <p><b>$40</b> / person<small>● 8 spots left</small></p><a href="#">Book Spot</a>
                        </div>
                    </div>
                </article> -->
            </div>
        </section>
    </main>
</body>

</html>