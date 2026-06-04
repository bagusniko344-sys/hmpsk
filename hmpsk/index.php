<?php
include 'config/koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>

<title>HMPSK</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-dark sticky-top">
    <div class="container">
        <span class="logo">HMPSK</span>
        <div class="d-flex gap-4">
            <a href="#about" class="text-white text-decoration-none nav-link-cyber fw-semibold">ABOUT</a>
            <a href="#portfolio" class="text-white text-decoration-none nav-link-cyber fw-semibold">PORTOFOLIO</a>
            <a href="#contact" class="text-white text-decoration-none nav-link-cyber fw-semibold">CONTACT</a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a href="admin/login.php" class="text-info text-decoration-none fw-bold me-2">
                Login Admin
            </a>
            <a href="daftar.php" class="btn-cyber text-decoration-none">
                Daftar Sekarang
            </a>
        </div>
    </div>
</nav>

<section class="hero">

<div>

<h1>HIMPUNAN SISTEM KOMPUTER</h1>

<p>
Bergabunglah menjadi bagian dari
organisasi mahasiswa yang kreatif,
inovatif dan profesional.
</p>

<br>

<a href="daftar.php"
class="btn-cyber text-decoration-none">
Daftar Sekarang
</a>

</div>

    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="cyber-card text-center my-4">
                <h2 class="mb-4 text-cyan" style="color: #00ffff; text-shadow: 0 0 10px rgba(0,255,255,0.5);">TENTANG HMPSK</h2>
                <p class="lead text-light" style="max-width: 800px; margin: 0 auto; line-height: 1.8; font-size: 16px;">
                    Himpunan Mahasiswa Program Studi Sistem Komputer (HMPSK) adalah organisasi kemahasiswaan yang mewadahi aspirasi, kreativitas, inovasi, dan pengembangan kompetensi teknologi mahasiswa. Kami berfokus pada eksplorasi dan implementasi teknologi komputer mutakhir seperti Internet of Things (IoT), pemrograman, robotika, dan sistem cerdas untuk membentuk generasi masa depan yang unggul dan profesional.
                </p>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO SECTION -->
    <section id="portfolio">
        <div class="container">
            <h2>PORTOFOLIO HMP SISTEM KOMPUTER</h2>

            <div class="portfolio-filter">
                <button class="active" data-filter="all">Semua</button>
                <button data-filter="Workshop">Workshop</button>
                <button data-filter="Project">Project</button>
                <button data-filter="Prestasi">Prestasi</button>
                <button data-filter="Kegiatan">Kegiatan</button>
            </div>

            <div class="portfolio-grid">
                <?php
                $portfolio_query = mysqli_query($conn, "SELECT * FROM portfolio ORDER BY tanggal DESC");
                while ($row = mysqli_fetch_array($portfolio_query)) {
                ?>
                    <div class="portfolio-item fade-in" data-category="<?= htmlspecialchars($row['kategori']) ?>">
                        <div class="portfolio-img-wrapper">
                            <img src="assets/upload/portfolio/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['judul']) ?>">
                            <span class="portfolio-badge"><?= htmlspecialchars($row['kategori']) ?></span>
                        </div>
                        <div class="portfolio-body">
                            <h3><?= htmlspecialchars($row['judul']) ?></h3>
                            <div class="portfolio-date">
                                <svg width="14" height="14" fill="currentColor" class="me-1" viewBox="0 0 24 24">
                                    <path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-1.99.9-1.99 2L3 20c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 16H5V10h14v10zm0-12H5V6h14v2z" />
                                </svg>
                                <?= date('d M Y', strtotime($row['tanggal'])) ?>
                            </div>
                            <p class="portfolio-desc"><?= htmlspecialchars($row['deskripsi']) ?></p>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="py-5" style="background: rgba(0,0,0,0.2);">
        <div class="container py-4 text-center">
            <h2 class="mb-5" style="color: #00ffff; text-shadow: 0 0 10px rgba(0,255,255,0.5);">CONTACT US</h2>
            <div class="row justify-content-center g-4">
                <div class="col-md-4">
                    <div class="cyber-card py-4" style="border-color: rgba(0,255,255,0.15);">
                        <h4 class="mb-3" style="color: #00ffff; font-size: 18px; font-weight: bold; letter-spacing: 1px;">EMAIL</h4>
                        <p class="text-light m-0">contact@hmpsk.org</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cyber-card py-4" style="border-color: rgba(0,255,255,0.15);">
                        <h4 class="mb-3" style="color: #00ffff; font-size: 18px; font-weight: bold; letter-spacing: 1px;">INSTAGRAM</h4>
                        <p class="text-light m-0">@hmpsistemkomputer</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="cyber-card py-4" style="border-color: rgba(0,255,255,0.15);">
                        <h4 class="mb-3" style="color: #00ffff; font-size: 18px; font-weight: bold; letter-spacing: 1px;">SECRETARIAT</h4>
                        <p class="text-light m-0">Gedung Kemahasiswaan Lt. 2</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Category Filter JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterButtons = document.querySelectorAll('.portfolio-filter button');
            const portfolioItems = document.querySelectorAll('.portfolio-item');

            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    filterButtons.forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');

                    const filterValue = button.getAttribute('data-filter');

                    portfolioItems.forEach(item => {
                        item.style.animation = 'none';
                        item.offsetHeight; // trigger reflow
                        item.style.animation = null;

                        const itemCategory = item.getAttribute('data-category');

                        if (filterValue === 'all' || itemCategory === filterValue) {
                            item.style.display = 'flex';
                            item.classList.add('fade-in');
                        } else {
                            item.style.display = 'none';
                            item.classList.remove('fade-in');
                        }
                    });
                });
            });
        });
    </script>

    <!-- Particles Background -->
    <div id="particles-js"></div>
    <script src="https://cdn.jsdelivr.net/npm/particles.js"></script>
    <script>
        particlesJS("particles-js", {
            particles: {
                number: {
                    value: 80,
                    density: {
                        enable: true,
                        value_area: 800
                    }
                },
                color: {
                    value: ["#00ffff", "#3b82f6"]
                },
                shape: {
                    type: "circle"
                },
                opacity: {
                    value: 0.3,
                    random: true
                },
                size: {
                    value: 3,
                    random: true
                },
                line_linked: {
                    enable: true,
                    distance: 150,
                    color: "#00ffff",
                    opacity: 0.15,
                    width: 1
                },
                move: {
                    enable: true,
                    speed: 1.5,
                    direction: "none",
                    random: true,
                    straight: false,
                    out_mode: "out",
                    bounce: false
                }
            },
            interactivity: {
                detect_on: "window",
                events: {
                    onhover: {
                        enable: true,
                        mode: "grab"
                    },
                    onclick: {
                        enable: true,
                        mode: "push"
                    },
                    resize: true
                },
                modes: {
                    grab: {
                        distance: 140,
                        line_linked: {
                            opacity: 0.5
                        }
                    },
                    push: {
                        particles_nb: 4
                    }
                }
            },
            retina_detect: true
        });
    </script>
</body>
</html>