<?php
$conn = new mysqli("localhost", "root", "", "pungkasdb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql_web = "SELECT judul, foto, keterangan FROM webdev_projects";
$result_web = $conn->query($sql_web);

$sql_ml = "SELECT judul, gambar, deskripsi FROM ml_projects";
$result_ml = $conn->query($sql_ml);

$sql_cert = "SELECT nama_sertif, asal_sertif, gambar FROM certificates";
$result_cert = $conn->query($sql_cert);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects & Certificates - Portofolio Pungkas</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            color: #333;
            background-color: #f4f9ff;
            padding-top: 110px;
        }

        .pungkas-navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            display: flex;
            justify-content: center;
            gap: 15px;
            padding: 15px 20px;
            z-index: 1000;
            background: rgba(244, 249, 255, 0.85);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 123, 255, 0.1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
        }

        .pungkas-navbar button {
            padding: 10px 22px;
            border: 1px solid rgba(0, 123, 255, 0.2);
            border-radius: 30px;
            background: white;
            color: #0056b3;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .pungkas-navbar button:hover {
            background: #e1f0ff;
            color: #007bff;
            transform: translateY(-2px);
        }

        .active-nav {
            background: #007bff !important;
            color: white !important;
            border-color: #007bff !important;
        }

        .pungkas-project-section {
            max-width: 1150px;
            margin: 0 auto;
            padding: 20px 40px 60px 40px;
        }

        .pungkas-project-section h2 {
            font-size: 1.5rem;
            color: #007bff;
            margin: 40px 0 20px 0;
            position: relative;
            padding-left: 15px;
        }

        .pungkas-project-section h2::before {
            content: '';
            position: absolute;
            left: 0;
            top: 4px;
            width: 5px;
            height: 24px;
            background-color: #003399;
            border-radius: 3px;
        }

        .carousel-wrapper {
            position: relative;
            width: 100%;
        }

        .swiper {
            width: 100%;
            padding: 15px 10px 45px 10px !important;
        }

        .swiper-slide {
            height: auto !important;
            display: flex;
        }

        .pungkas-card,
        .pungkas-certificate-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 51, 153, 0.04);
            border: 1px solid rgba(0, 123, 255, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 100%;
        }

        .pungkas-card:hover,
        .pungkas-certificate-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 51, 153, 0.08);
        }

        .pungkas-card img,
        .pungkas-certificate-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-bottom: 1px solid #e6f2ff;
            background-color: #f0f5fa;
        }

        .pungkas-card h3,
        .pungkas-certificate-card h3 {
            font-size: 1.15rem;
            color: #003399;
            padding: 20px 20px 5px 20px;
            font-weight: 700;
            line-height: 1.4;
        }

        .pungkas-card p {
            font-size: 0.95rem;
            color: #444;
            padding: 0 20px 25px 20px;
            line-height: 1.6;
            flex-grow: 1;
            text-align: left;
        }

        .pungkas-certificate-card p {
            font-size: 0.95rem;
            color: #007bff;
            font-weight: 500;
            padding: 0 20px 25px 20px;
            flex-grow: 1;
        }

        .swiper-button-next,
        .swiper-button-prev {
            color: #007bff !important;
            background: white;
            width: 45px !important;
            height: 45px !important;
            border-radius: 50%;
            box-shadow: 0 4px 12px rgba(0, 86, 179, 0.15);
            border: 1px solid rgba(0, 123, 255, 0.1);
        }

        .swiper-button-next:hover,
        .swiper-button-prev:hover {
            background: #007bff;
            color: white !important;
            transform: scale(1.1);
        }

        .swiper-button-next::after,
        .swiper-button-prev::after {
            font-size: 18px !important;
            font-weight: bold;
        }

        .swiper-button-prev {
            left: -30px !important;
        }

        .swiper-button-next {
            right: -30px !important;
        }

        .swiper-pagination-bullet-active {
            background: #007bff !important;
            width: 20px !important;
            border-radius: 5px !important;
        }

        footer {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            font-size: 0.9rem;
            background-color: #e6f2ff;
            margin-top: 50px;
        }

        @media (max-width: 768px) {
            body {
                padding-top: 140px;
            }

            .pungkas-project-section {
                padding: 20px 20px 60px 20px;
            }

            .swiper-button-next,
            .swiper-button-prev {
                display: none !important;
            }
        }

        .intro-photo, 
        .card-photo-wrapper {
            flex-shrink: 0; 
        }

        .intro-photo img, 
        .card-photo-wrapper img {
            width: 120px;         
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            border: 4px solid #e1f0ff;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.1);
        }

        .deskripsi-proyek { 
            text-align: left; /* Wajib ganti ke rata kiri agar mata ga pusing */
            white-space: pre-line; /* Trik sakti: Otomatis membaca enter/baris baru dari database */
            line-height: 1.6;
            color: #444;
        }
    </style>
</head>
<body>

    <div class="pungkas-navbar">
        <button onclick="window.location.href='aboutme.php'">About Me</button>
        <button onclick="window.location.href='pengalaman.php'">Experience</button>
        <button class="active-nav" onclick="window.location.href='skill.php'">Projects</button>
    </div>

    <section class="pungkas-project-section">

        <h2>Web Development</h2>
        <div class="carousel-wrapper">
            <div class="swiper projectSwiper">
                <div class="swiper-wrapper">

                    <?php
                    if ($result_web && $result_web->num_rows > 0) {
                        while ($web = $result_web->fetch_assoc()) {
                            $img_web = !empty($web['foto']) ? "images/" . $web['foto'] : "images/php.png";
                    ?>
                            <div class="swiper-slide">
                                <div class="pungkas-card">
                                    <img src="<?php echo htmlspecialchars($img_web); ?>" alt="Web Development Project">
                                    <h3><?php echo htmlspecialchars($web['judul']); ?></h3>
                                    <p><?php echo nl2br(htmlspecialchars($web['keterangan'])); ?></p>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo '<div class="swiper-slide"><p style="padding: 20px; color: #666;">Belum ada data Web Development di database.</p></div>';
                    }
                    ?>

                </div>
                <div class="swiper-pagination"></div>
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>

        <h2>Machine Learning</h2>
        <div class="carousel-wrapper">
            <div class="swiper projectSwiper">
                <div class="swiper-wrapper">

                    <?php
                    if ($result_ml && $result_ml->num_rows > 0) {
                        while ($row = $result_ml->fetch_assoc()) {
                            $img_src = !empty($row['gambar']) ? "images/" . $row['gambar'] : "images/php.png";
                    ?>
                            <div class="swiper-slide">
                                <div class="pungkas-card">
                                    <img src="<?php echo htmlspecialchars($img_src); ?>" alt="ML Project">
                                    <h3><?php echo htmlspecialchars($row['judul']); ?></h3>
                                    <p><?php echo nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo '<div class="swiper-slide"><p style="padding: 20px; color: #666;">Belum ada data project Machine Learning di database.</p></div>';
                    }
                    ?>

                </div>
                <div class="swiper-pagination"></div>
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>

        <h2>Certificates</h2>
        <div class="carousel-wrapper">
            <div class="swiper projectSwiper">
                <div class="swiper-wrapper">

                    <?php
                    if ($result_cert && $result_cert->num_rows > 0) {
                        while ($cert = $result_cert->fetch_assoc()) {
                            $img_cert = !empty($cert['gambar']) ? "images/" . $cert['gambar'] : "images/php.png";
                    ?>
                            <div class="swiper-slide">
                                <div class="pungkas-certificate-card">
                                    <img src="<?php echo htmlspecialchars($img_cert); ?>" alt="<?php echo htmlspecialchars($cert['nama_sertif']); ?>">
                                    <h3><?php echo htmlspecialchars($cert['nama_sertif']); ?></h3>
                                    <p><?php echo htmlspecialchars($cert['asal_sertif']); ?></p>
                                </div>
                            </div>
                    <?php
                        }
                    } else {
                        echo '<div class="swiper-slide"><p style="padding: 20px; color: #666;">Belum ada data sertifikat.</p></div>';
                    }

                    $conn->close();
                    ?>

                </div>
                <div class="swiper-pagination"></div>
            </div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>

    </section>

    <footer>
        <div class="footer-container" style="max-width: 1100px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; gap: 20px;">
            
            <div class="footer-contact" style="display: flex; justify-content: center; gap: 25px; flex-wrap: wrap;">
                <a href="mailto:pungkassadelia@gmail.com" style="color: #0056b3; text-decoration: none; font-size: 0.95rem; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-envelope"></i> pungkassadelia@email.com
                </a>
                <a href="https://wa.me/6285719252499" target="_blank" style="color: #0056b3; text-decoration: none; font-size: 0.95rem; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                    <i class="fab fa-whatsapp"></i> +62 857-1925-2499
                </a>
            </div>

            <div class="footer-socials" style="display: flex; justify-content: center; gap: 20px;">
                <a href="https://instagram.com/pungkassadeli.a" target="_blank" style="color: #007bff; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 5px;"><i class="fab fa-instagram"></i> Instagram</a>
                <a href="https://linkedin.com/in/adelia-pungkasari-taufik" target="_blank" style="color: #007bff; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 5px;"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
                <a href="https://universitaspembangu286-my.sharepoint.com/:w:/g/personal/adelia_pungkasaritaufik_student_upj_ac_id/IQCIW-9SMg7LSKWPxp04b83EAbE4OGBQuTcVoOTXlWoqSrg?e=gOWo31" target="_blank" style="color: #007bff; text-decoration: none; font-weight: bold; display: flex; align-items: center; gap: 5px;">
                    <i class="fas fa-file-pdf"></i> View my CV
                </a>
            </div>

        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        const projectSwipers = document.querySelectorAll('.carousel-wrapper');

        projectSwipers.forEach(wrapper => {
            const swiperEl = wrapper.querySelector('.swiper');

            if (swiperEl) {
                new Swiper(swiperEl, {
                    slidesPerView: 1,
                    spaceBetween: 25,
                    grabCursor: true,
                    pagination: {
                        el: swiperEl.querySelector('.swiper-pagination'),
                        clickable: true,
                    },
                    navigation: {
                        nextEl: wrapper.querySelector('.swiper-button-next'),
                        prevEl: wrapper.querySelector('.swiper-button-prev'),
                    },
                    breakpoints: {
                        640: {
                            slidesPerView: 2
                        },
                        1024: {
                            slidesPerView: 3
                        }
                    }
                });
            }
        });
    </script>

</body>
</html>