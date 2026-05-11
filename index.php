<?php
require_once 'config.php';

// Fetch News
$news_query = "SELECT * FROM news ORDER BY date_posted DESC LIMIT 10";
$news_result = $conn->query($news_query);

// Fetch Events
$events_query = "SELECT * FROM events ORDER BY event_date ASC LIMIT 4";
$events_result = $conn->query($events_query);

// Fetch Team Members
$team_query = "SELECT * FROM team_members ORDER BY id ASC";
$team_result = $conn->query($team_query);

// Fetch Objectives
$objectives_query = "SELECT * FROM objectives ORDER BY letter ASC";
$objectives_result = $conn->query($objectives_query);

// Fetch Responsibilities
$resp_query = "SELECT * FROM responsibilities ORDER BY category, id ASC";
$resp_result = $conn->query($resp_query);
$responsibilities = [];
if ($resp_result) {
    while ($r = $resp_result->fetch_assoc()) {
        $responsibilities[$r['category']][] = $r['task'];
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unit Pengurusan Kualiti - UiTM Cawangan Johor</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/uitm-vector-logo.png?v=<?= time(); ?>">
    <link rel="apple-touch-icon" href="assets/uitm-vector-logo.png?v=<?= time(); ?>">
</head>
<body>

    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="top-bar-contact">
                <span><i class="fa-solid fa-phone"></i> <a href="tel:+6079352000" style="color:inherit;">+07-935 2000</a> | <a href="tel:+6073818000" style="color:inherit;">+07-381 8000</a></span>
                <span><i class="fa-solid fa-envelope"></i> <a href="mailto:korporatjohor@uitm.edu.my" style="color:inherit;">korporatjohor@uitm.edu.my</a></span>
            </div>
            <div class="top-bar-links">
                <a href="https://news.uitm.edu.my/" target="_blank">NewsHub</a>
                <a href="https://istudent.uitm.edu.my/" target="_blank">Portal Pelajar</a>
                <a href="https://iqms.uitm.edu.my/" target="_blank">iQMS</a>
                <a href="#contact">Hubungi Kami</a>
            </div>
        </div>
    </div>

    <!-- Menu Overlay -->
    <div class="menu-overlay" id="menuOverlay"></div>

    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="nav-brand" style="text-decoration: none; color: inherit; display: flex; align-items: center;">
                <img src="assets/logo.png" alt="UiTM Cawangan Johor Logo" style="height: 55px;">
                <div class="nav-title" style="margin-left: 10px;">
                    <h1>Unit Pengurusan Kualiti</h1>
                    <span>UiTM Cawangan Johor</span>
                </div>
            </a>
            <div class="nav-menu" id="navMenu">
                <div class="menu-header">
                    <span class="menu-title">MAIN MENU</span>
                    <button class="close-menu" id="closeMenu"><i class="fa-regular fa-circle-xmark"></i></button>
                </div>
                <a href="https://johor.uitm.edu.my/" target="_blank"><i class="fa-solid fa-chevron-right"></i> KENALI KAMI</a>
                <a href="https://johor.uitm.edu.my/akademi-3/program" target="_blank"><i class="fa-solid fa-chevron-right"></i> AKADEMIK</a>
                <a href="https://johor.uitm.edu.my/penyelidikanbaru-3" target="_blank"><i class="fa-solid fa-chevron-right"></i> PENYELIDIKAN</a>
                <a href="https://library.uitm.edu.my/en/johor" target="_blank"><i class="fa-solid fa-chevron-right"></i> PERPUSTAKAAN</a>
                <a href="https://johor.uitm.edu.my/kampusjohor" target="_blank"><i class="fa-solid fa-chevron-right"></i> KAMPUS</a>
            </div>
            <button class="mobile-toggle" id="mobileMenuBtn">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2><span id="typewriter"></span><span class="type-cursor">|</span></h2>
            <p>Memastikan kecemerlangan akademik dan pematuhan standard kualiti melalui Sistem Pengurusan Kualiti (SPK) yang berkesan di UiTM Cawangan Johor</p>
            <div class="hero-btns">
                <a href="#intro" class="btn btn-primary"><i class="fa-solid fa-info-circle"></i> Mengenai UPK</a>
                <a href="#objectives" class="btn btn-outline"><i class="fa-solid fa-bullseye"></i> Objektif Kualiti</a>
            </div>
        </div>
    </section>

    <!-- Big Quick Links (Moved to Top) -->
    <section class="section-wrapper container" style="margin-top: 40px; margin-bottom: 20px;">
        <h2 class="section-title">Pautan & Sumber</h2>
        <div class="ql-big-grid">
            <a href="#" class="ql-big-item">
                <div class="ql-big-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                <span>Audit Dalam</span>
            </a>
            <a href="#" class="ql-big-item">
                <div class="ql-big-icon"><i class="fa-solid fa-award"></i></div>
                <span>AKNC</span>
            </a>
            <a href="#" class="ql-big-item">
                <div class="ql-big-icon"><i class="fa-solid fa-lightbulb"></i></div>
                <span>KIK</span>
            </a>
            <a href="#" class="ql-big-item">
                <div class="ql-big-icon"><i class="fa-solid fa-broom"></i></div>
                <span>EKSA</span>
            </a>
            <a href="#" class="ql-big-item">
                <div class="ql-big-icon"><i class="fa-solid fa-file-pdf"></i></div>
                <span>Dokumen Akademik</span>
            </a>
            <a href="#" class="ql-big-item">
                <div class="ql-big-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <span>Sistem Pengurusan Akademik</span>
            </a>
            <a href="#" class="ql-big-item">
                <div class="ql-big-icon"><i class="fa-solid fa-gears"></i></div>
                <span>OE</span>
            </a>
            <a href="#" class="ql-big-item">
                <div class="ql-big-icon"><i class="fa-solid fa-certificate"></i></div>
                <span>Akreditasi</span>
            </a>
        </div>
    </section>

    <!-- Breadcrumb Area -->
    <div class="breadcrumb-bar">
        <div class="container">
            <div class="breadcrumb-content">
                <a href="https://johor.uitm.edu.my"><i class="fa-solid fa-house"></i> Utama</a>
                <i class="fa-solid fa-chevron-right"></i>
                <span>Unit Pengurusan Kualiti</span>
            </div>
        </div>
    </div>

    <!-- Official Style Content Layout -->
    <div class="container" style="padding: 40px 0;">
        <div class="main-grid">
            <!-- Left Column: Intro & Roles -->
            <div class="column-left">
                
                <!-- Intro Section -->
                <div class="intro-container card" id="intro">
                    <div class="intro-logo">
                        <img src="assets/logo.png" alt="UiTM Logo">
                    </div>
                    <div class="intro-content">
                        <h2 class="section-title" style="text-align: inherit; margin-bottom: 20px; padding-bottom: 10px;">Pengenalan Unit</h2>
                        <p>
                            Unit Pengurusan Kualiti (UPK) di UiTM Cawangan Johor merupakan unit yang bertanggungjawab untuk memastikan tadbir urus dan pematuhan standard kualiti di peringkat cawangan. 
                        </p>
                        <p style="margin-top: 15px;">
                            Peranan utama unit ini termasuk memastikan pematuhan standard MQA, mengurus Sistem Pengurusan Kualiti (SPK), melaksanakan audit kualiti (iQMS), dan menyelaras pengurusan kualiti menyeluruh (TQM) bagi memastikan penambahbaikan berterusan (CQI).
                        </p>
                    </div>
                </div>

                <!-- Roles & Responsibilities Section (Moved from below) -->
                <div class="roles-section" id="roles">
                    <h2 class="section-title" style="text-align: inherit; margin-bottom: 25px;">Tugas & Tanggungjawab</h2>
                    
                    <div class="roles-grid">
                        <?php foreach ($responsibilities as $category => $tasks): ?>
                            <div class="card role-card">
                                <div class="card-header" style="background: var(--primary-dark);">
                                    <h3 class="card-title" style="color: var(--secondary);"><i class="fa-solid fa-list-check"></i> <?= htmlspecialchars($category) ?></h3>
                                </div>
                                <div class="card-body-custom">
                                    <ul class="role-list">
                                        <?php foreach ($tasks as $task): ?>
                                            <li>
                                                <i class="fa-solid fa-circle-check"></i>
                                                <span><?= htmlspecialchars($task) ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div> <!-- /column-left -->

            <!-- Right Column: Team Sidebar -->
            <div class="column-right">
                <h2 class="section-title" style="font-size: 20px; text-align: left; margin-bottom: 20px;">Ahli Unit</h2>
                <div class="team-vertical-list">
                    <?php if ($team_result && $team_result->num_rows > 0): ?>
                        <?php 
                        $team_result->data_seek(0);
                        while ($member = $team_result->fetch_assoc()): 
                        ?>
                            <div class="team-member-card">
                                <div class="team-member-photo">
                                    <?php if (!empty($member['photo']) && file_exists($member['photo'])): ?>
                                        <img src="<?= htmlspecialchars($member['photo']) ?>" alt="<?= htmlspecialchars($member['full_name']) ?>">
                                    <?php else: ?>
                                        <div class="avatar-initials"><?= htmlspecialchars($member['initials']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="team-member-info">
                                    <h4><?= htmlspecialchars($member['full_name']) ?></h4>
                                    <div class="team-member-role"><?= htmlspecialchars($member['role']) ?></div>
                                    <div class="team-member-campus"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($member['campus']) ?></div>
                                    <div class="team-member-contacts">
                                        <a href="mailto:<?= htmlspecialchars($member['email']) ?>">
                                            <i class="fa-solid fa-envelope"></i><?= htmlspecialchars($member['email']) ?>
                                        </a>
                                        <a href="tel:<?= htmlspecialchars($member['phone_number']) ?>">
                                            <i class="fa-solid fa-phone"></i><?= htmlspecialchars($member['phone_number']) ?>
                                        </a>
                                        <div class="team-member-actions">
                                            <a href="mailto:<?= htmlspecialchars($member['email']) ?>" class="team-action-btn" title="Email"><i class="fa-regular fa-envelope"></i></a>
                                            <a href="tel:<?= htmlspecialchars($member['phone_number']) ?>" class="team-action-btn" title="Telefon"><i class="fa-solid fa-phone"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>

                <!-- Carta Organisasi Section -->
                <h2 class="section-title" style="font-size: 20px; text-align: left; margin-top: 30px; margin-bottom: 15px;">Carta Organisasi</h2>
                <div class="chart-grid">
                    <div class="chart-thumb" onclick="openModal('assets/carta-organisasi-unit-kualiti-SG.png', 'Carta Organisasi Kampus Segamat')">
                        <img src="assets/carta-organisasi-unit-kualiti-SG.png" alt="Carta Kampus Segamat">
                        <div class="chart-thumb-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                        <div class="chart-thumb-label"><i class="fa-solid fa-sitemap"></i> Segamat</div>
                    </div>
                    <div class="chart-thumb" onclick="openModal('assets/carta-organisasi-unit-kualiti-PG.jpg', 'Carta Organisasi Kampus Pasir Gudang')">
                        <img src="assets/carta-organisasi-unit-kualiti-PG.jpg" alt="Carta Kampus Pasir Gudang">
                        <div class="chart-thumb-overlay"><i class="fa-solid fa-magnifying-glass-plus"></i></div>
                        <div class="chart-thumb-label"><i class="fa-solid fa-sitemap"></i> Pasir Gudang</div>
                    </div>
                </div>

            </div> <!-- /column-right -->
        </div> <!-- /main-grid -->
    </div> <!-- /container -->

    <hr style="border: 0; border-top: 1px solid var(--border); margin: 0 auto; max-width: 1140px;">

    <!-- Stats Section -->
    <section class="stats" id="statsSection">
        <div class="container">
            <div class="stat-item">
                <div class="stat-num" data-target="100" data-suffix="%">0%</div>
                <div class="stat-label">Semakan Kurikulum</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" data-target="90" data-suffix="%">0%</div>
                <div class="stat-label">Tamat Dalam Tempoh</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" data-target="90" data-suffix="%">0%</div>
                <div class="stat-label">Kebolehpasaran Diploma</div>
            </div>
            <div class="stat-item">
                <div class="stat-num" data-target="300" data-suffix="">0</div>
                <div class="stat-label">Penerbitan Berindeks</div>
            </div>
        </div>
    </section>

    <!-- News & Events Section -->
    <div class="main-content-wrapper container" id="news">
        <div class="main-grid" style="grid-template-columns: 1fr 1fr; gap: 30px;">
            
            <!-- Left: News & Announcements -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><i class="fa-regular fa-newspaper"></i> Berita & Pengumuman</h2>
                </div>
                <div class="tabs">
                    <button class="tab-btn active" data-filter="Semua">Semua</button>
                    <button class="tab-btn" data-filter="Berita">Berita</button>
                    <button class="tab-btn" data-filter="Pengumuman">Pengumuman</button>
                </div>
                <ul class="news-list" style="max-height: 400px; overflow-y: auto;">
                    <?php if ($news_result && $news_result->num_rows > 0): ?>
                        <?php 
                        $news_result->data_seek(0);
                        while ($row = $news_result->fetch_assoc()): 
                        ?>
                            <li class="news-item" data-type="<?= htmlspecialchars($row['news_type']) ?>">
                                <div class="news-content">
                                    <span class="tag tag-<?= strtolower(htmlspecialchars($row['news_type'])) ?>" style="font-size: 10px;"><?= htmlspecialchars($row['news_type']) ?></span>
                                    <h3 style="font-size: 14px; margin-top: 5px;"><?= htmlspecialchars($row['title']) ?></h3>
                                    <div class="news-meta" style="font-size: 11px;">
                                        <span><i class="fa-regular fa-calendar-alt"></i> <?= date('d M Y', strtotime($row['date_posted'])) ?></span>
                                    </div>
                                </div>
                            </li>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <li class="news-item">Tiada berita terkini.</li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Right: Upcoming Events -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><i class="fa-solid fa-calendar-day"></i> Acara Akan Datang</h2>
                </div>
                <div class="event-list" style="max-height: 400px; overflow-y: auto;">
                    <?php if ($events_result && $events_result->num_rows > 0): ?>
                        <?php 
                        $events_result->data_seek(0);
                        while ($event = $events_result->fetch_assoc()): 
                        ?>
                            <?php
                                $date = new DateTime($event['event_date']);
                                $day = $date->format('d');
                                $month = ['01'=>'Jan','02'=>'Feb','03'=>'Mac','04'=>'Apr','05'=>'Mei','06'=>'Jun','07'=>'Jul','08'=>'Ogo','09'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Dis'][$date->format('m')];
                            ?>
                            <div class="event-item">
                                <div class="event-date">
                                    <span class="day"><?= $day ?></span>
                                    <span class="month"><?= $month ?></span>
                                </div>
                                <div class="event-info">
                                    <h4 style="font-size: 14px;"><?= htmlspecialchars($event['title']) ?></h4>
                                    <p style="font-size: 12px;"><i class="fa-solid fa-location-dot"></i> <?= htmlspecialchars($event['location']) ?></p>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="event-item" style="padding: 20px;">Tiada acara akan datang.</div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <hr style="border: 0; border-top: 1px solid var(--border); margin: 0 auto; max-width: 1140px;">



    <!-- Objectives Section -->
    <div class="container" style="margin-top: 60px;">
        <section class="section-wrapper" id="objectives">
            <h2 class="section-title">Objektif Kualiti UiTM Cawangan Johor 2026</h2>
            <div class="obj-grid">
                <?php if ($objectives_result && $objectives_result->num_rows > 0): ?>
                    <?php 
                    $objectives_result->data_seek(0);
                    while ($obj = $objectives_result->fetch_assoc()): 
                    ?>
                        <div class="obj-card">
                            <div class="obj-letter"><?= htmlspecialchars($obj['letter']) ?></div>
                            <div class="obj-text"><?= htmlspecialchars($obj['description']) ?></div>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <!-- Policies & Contact Info side-by-side -->
    <section class="section-wrapper container" id="policies">
        <div class="main-grid" style="grid-template-columns: 1.5fr 1fr; gap: 30px;">
            <!-- Left: Policies -->
            <div class="policy-grid" style="grid-template-columns: 1fr; gap: 20px;">
                <div class="policy-box">
                    <h3><i class="fa-solid fa-award"></i> Dasar Kualiti UiTM</h3>
                    <p>UiTM komited untuk menguruskan universiti secara profesional demi melahirkan graduan Bumiputera yang berdaya saing, global dan beretika serta sentiasa memenuhi keperluan pelanggan.</p>
                </div>
                <div class="policy-box">
                    <h3><i class="fa-solid fa-chart-line"></i> Peningkatan Berterusan</h3>
                    <p>UiTM sentiasa meningkatkan keberkesanan dan kecekapan pengurusan kualiti melalui penambahbaikan secara berterusan untuk menjadi sebuah universiti bertaraf dunia.</p>
                </div>
            </div>

            <!-- Right: Contact Card -->
            <div class="card" id="contact" style="height: fit-content;">
                <div class="card-header">
                    <h2 class="card-title"><i class="fa-solid fa-address-book"></i> Hubungi Kami</h2>
                </div>
                <div class="contact-info" style="padding: 20px;">
                    <div class="contact-row" style="margin-bottom: 15px;">
                        <i class="fa-solid fa-phone"></i>
                        <div class="contact-text">
                            <strong>Telefon</strong>
                            <span style="font-size: 13px;">+07-935 2271 (Segamat)</span><br>
                            <span style="font-size: 13px;">+07-381 8534 (PG)</span>
                        </div>
                    </div>
                    <div class="contact-row" style="margin-bottom: 15px;">
                        <i class="fa-solid fa-envelope"></i>
                        <div class="contact-text">
                            <strong>E-mel</strong>
                            <span style="font-size: 13px;">henny030@uitm.edu.my</span>
                        </div>
                    </div>
                    <div class="contact-row">
                        <i class="fa-solid fa-location-dot"></i>
                        <div class="contact-text">
                            <strong>Alamat</strong>
                            <span style="font-size: 13px;">Km 12, Jln Muar, 85000 Segamat</span>
                        </div>
                    </div>
                    <a href="mailto:henny030@uitm.edu.my" class="btn btn-primary btn-block" style="margin-top: 20px; font-size: 13px;"><i class="fa-solid fa-paper-plane"></i> Hantar Mesej</a>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                
                <!-- Brand Info -->
                <div>
                    <div class="footer-brand">
                        <div style="background-color: white; padding: 10px; border-radius: 8px; display: inline-block; margin-bottom: 15px;">
                            <img src="assets/logo.png" alt="UiTM Cawangan Johor Logo" style="height: 45px; display: block;">
                        </div>
                        <div class="footer-logo">Unit Pengurusan Kualiti<br><span>UiTM Cawangan Johor</span></div>
                    </div>
                    <div class="footer-contact">
                        <i class="fa-solid fa-building-flag"></i>
                        <div>
                            <strong>Kampus Segamat:</strong><br>
                            Km 12, Jln Muar, 85000 Segamat, Johor<br>
                            Tel: <a href="tel:+6079352000" style="color:inherit;">07-935 2000</a> | Faks: 07-935 2277
                        </div>
                    </div>
                    <div class="footer-contact">
                        <i class="fa-solid fa-building-user"></i>
                        <div>
                            <strong>Kampus Pasir Gudang:</strong><br>
                            Jln Purnama, Bandar Seri Alam, 81750 Masai, Johor<br>
                            Tel: <a href="tel:+6073818000" style="color:inherit;">07-381 8000</a> | Faks: 07-381 8141
                        </div>
                    </div>
                    <div class="footer-social">
                        <a href="https://www.facebook.com/uitmjohorofficial" target="_blank" class="social-icon"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/uitmcawanganjohor/" target="_blank" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://www.youtube.com/@UiTMJohorOfficial" target="_blank" class="social-icon"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Footer Links -->
                <div>
                    <h4>Pautan Utama</h4>
                    <ul class="footer-links">
                        <li><a href="https://istudent.uitm.edu.my/" target="_blank"><i class="fa-solid fa-angle-right"></i> Portal Pelajar (Student)</a></li>
                        <li><a href="https://aplikasi.uitm.edu.my/Portal_I-Staf/skrin/" target="_blank"><i class="fa-solid fa-angle-right"></i> Portal Staf</a></li>
                        <li><a href="https://etncpi.uitm.edu.my/eACADEMIA/" target="_blank"><i class="fa-solid fa-angle-right"></i> eKademia (STAS)</a></li>
                        <li><a href="https://hea.uitm.edu.my/v4/index.php/calendars/academic-calendar" target="_blank"><i class="fa-solid fa-angle-right"></i> Kalendar Akademik</a></li>
                        <li><a href="https://career.uitm.edu.my/" target="_blank"><i class="fa-solid fa-angle-right"></i> Jawatan Kosong</a></li>
                    </ul>
                </div>

                <!-- Footer Links -->
                <div>
                    <h4>Kualiti</h4>
                    <ul class="footer-links">
                        <li><a href="https://johor.uitm.edu.my/index.php?option=com_sppagebuilder&view=page&id=68" target="_blank"><i class="fa-solid fa-angle-right"></i> Dasar Kualiti</a></li>
                        <li><a href="#objectives"><i class="fa-solid fa-angle-right"></i> Objektif Kualiti</a></li>
                        <li><a href="https://johor.uitm.edu.my/index.php?option=com_sppagebuilder&view=page&id=30" target="_blank"><i class="fa-solid fa-angle-right"></i> Piagam Pelanggan</a></li>
                        <li><a href="https://johor.uitm.edu.my/index.php/kenali-kami-3/direktori-jabatan" target="_blank"><i class="fa-solid fa-angle-right"></i> Pengurusan Maklumat</a></li>
                        <li><a href="https://inqka.uitm.edu.my/index.php/services/quality-management-system-and-operational-excellence/iqms-pkiko" target="_blank"><i class="fa-solid fa-angle-right"></i> iQMS Portal</a></li>
                    </ul>
                </div>

                <!-- Footer Links -->
                <div>
                    <h4>Hubungi Kami</h4>
                    <ul class="footer-links" style="line-height:2;">
                        <li><i class="fa-solid fa-phone" style="width: 25px; color:var(--secondary)"></i> <a href="tel:+6079352271" style="color:inherit;">+07-935 2271</a></li>
                        <li><i class="fa-solid fa-phone" style="width: 25px; color:var(--secondary)"></i> <a href="tel:+6073818534" style="color:inherit;">+07-381 8534</a></li>
                        <li><i class="fa-solid fa-envelope" style="width: 25px; color:var(--secondary)"></i> <a href="mailto:henny030@uitm.edu.my" style="color:inherit;">henny030@uitm.edu.my</a></li>
                        <li><i class="fa-regular fa-calendar-check" style="width: 25px; color:var(--secondary)"></i> Isnin – Jumaat</li>
                        <li><i class="fa-regular fa-clock" style="width: 25px; color:var(--secondary)"></i> 8:00 pagi – 5:00 petang</li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; 2026 Unit Pengurusan Kualiti, UiTM Cawangan Johor. Hak Cipta Terpelihara.</p>
                <div class="footer-bottom-links">
                    <a href="https://uitm.edu.my/en/others/disclaimer-and-copyright" target="_blank">Penafian & Hak Cipta</a>
                    <span>|</span>
                    <a href="https://uitm.edu.my/en/others/privacy-statement" target="_blank">Dasar Privasi</a>
                    <span>|</span>
                    <a href="https://digital.uitm.edu.my/images/downloads/info_keeper/Pekeliling/PolisiKeselamatanSiberUiTM.pdf" target="_blank">Polisi Keselamatan Siber</a>
                    <span>|</span>
                    <a href="admin/login.php" style="opacity: 0.8; font-weight: 500;"><i class="fa-solid fa-lock" style="font-size: 10px; margin-right: 5px;"></i> Log Masuk Kakitangan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Image Modal (Lightbox) -->
    <div class="img-modal-overlay" id="imgModal" onclick="closeModalOutside(event)">
        <div class="img-modal-box">
            <button class="img-modal-close" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>
            <img src="" id="modalImg" alt="">
        </div>
    </div>

    <script>
        // --- Typewriter Effect ---
        (function() {
            const phrases = [
                'UNIT KUALITI',
                'UNIT PENGURUSAN KUALITI',
                'UiTM CAWANGAN JOHOR',
                'KECEMERLANGAN BERSAMA'
            ];
            const el = document.getElementById('typewriter');
            let phraseIndex = 0, charIndex = 0, isDeleting = false;

            function type() {
                const current = phrases[phraseIndex];
                if (isDeleting) {
                    el.textContent = current.substring(0, charIndex--);
                } else {
                    el.textContent = current.substring(0, charIndex++);
                }

                let delay = isDeleting ? 60 : 100;

                if (!isDeleting && charIndex === current.length + 1) {
                    delay = 1800;
                    isDeleting = true;
                } else if (isDeleting && charIndex === 0) {
                    isDeleting = false;
                    phraseIndex = (phraseIndex + 1) % phrases.length;
                    delay = 400;
                }
                setTimeout(type, delay);
            }
            type();
        })();

        // --- Count-Up Animation ---
        (function() {
            function animateCount(el) {
                const target = parseInt(el.getAttribute('data-target'));
                const suffix = el.getAttribute('data-suffix') || '';
                const duration = 1800;
                const steps = 60;
                const stepTime = duration / steps;
                let current = 0;

                const timer = setInterval(() => {
                    current += target / steps;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    el.textContent = Math.floor(current) + suffix;
                }, stepTime);
            }

            const statsSection = document.getElementById('statsSection');
            const statNums = document.querySelectorAll('.stat-num[data-target]');
            let animated = false;

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting && !animated) {
                        animated = true;
                        statNums.forEach(el => animateCount(el));
                    }
                });
            }, { threshold: 0.3 });

            if (statsSection) observer.observe(statsSection);
        })();

        // --- Modal (Lightbox) Functions ---
        function openModal(src, alt) {
            document.getElementById('modalImg').src = src;
            document.getElementById('modalImg').alt = alt;
            document.getElementById('imgModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeModal() {
            document.getElementById('imgModal').classList.remove('open');
            document.body.style.overflow = '';
        }
        function closeModalOutside(e) {
            if (e.target === document.getElementById('imgModal')) closeModal();
        }
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

        document.addEventListener('DOMContentLoaded', function() {
            // --- News Tabs Logic ---
            const tabBtns = document.querySelectorAll('.tabs .tab-btn');
            const newsItems = document.querySelectorAll('.news-list .news-item');

            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    tabBtns.forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const filter = btn.getAttribute('data-filter');
                    newsItems.forEach(item => {
                        if (filter === 'Semua') {
                            item.style.display = 'flex';
                        } else {
                            item.style.display = (item.getAttribute('data-type') === filter) ? 'flex' : 'none';
                        }
                    });
                });
            });

            // --- Mobile Menu Logic (Sidebar) ---
            const menuBtn = document.getElementById('mobileMenuBtn');
            const navMenu = document.getElementById('navMenu');
            const closeMenu = document.getElementById('closeMenu');
            const menuOverlay = document.getElementById('menuOverlay');
            
            function toggleMenu() {
                navMenu.classList.toggle('active');
                menuOverlay.classList.toggle('active');
                document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
            }
            
            if (menuBtn && navMenu) {
                menuBtn.addEventListener('click', toggleMenu);
                if (closeMenu) closeMenu.addEventListener('click', toggleMenu);
                if (menuOverlay) menuOverlay.addEventListener('click', toggleMenu);
            }
        });
    </script>
</body>
</html>
<?php
// Close connection
if(isset($conn)) {
    $conn->close();
}
?>
