<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Me - Portofolio Pungkas</title>
    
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
            padding-top: 100px; 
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
            box-shadow: 0 2px 8px rgba(0, 123, 255, 0.05);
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
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3) !important;
        }

        .hero {
            position: relative;
            height: 100vh;
            background-image: linear-gradient(rgba(0, 51, 153, 0.5), rgba(0, 32, 96, 0.7)), url('images/BG.jpg');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
            color: white;
            margin-top: -100px;
        }

        .hero h1 {
            font-size: 3.8rem;
            letter-spacing: 2px;
            margin-bottom: 15px;
            text-transform: uppercase;
            text-shadow: 3px 5px 15px rgba(0, 0, 0, 0.4);
            animation: bounceIn 1s ease;
        }

        .hero p {
            font-size: 1.3rem;
            opacity: 0.9;
            font-weight: 300;
            margin-bottom: 30px;
        }

        .scroll-arrow {
            position: absolute;
            bottom: 30px;
            font-size: 1rem;
            animation: float 2s infinite;
            opacity: 0.8;
        }

        .info-section {
            max-width: 950px;
            margin: 0 auto;
            padding: 60px 20px;
        }

        .intro-container {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
            background: white;
            padding: 35px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 51, 153, 0.05);
            border: 1px solid rgba(0, 123, 255, 0.05);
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

        .intro-text {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #444;
            text-align: left;
        }

        .intro-text span {
            font-weight: bold;
            color: #007bff;
        }

        .pungkas-data-box {
            background: white;
            padding: 10px 40px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 51, 153, 0.05);
            border: 1px solid rgba(0, 123, 255, 0.05);
        }

        .pungkas-about-row {
            display: flex;
            align-items: center;
            padding: 25px 0;
            border-bottom: 1px solid #e6f2ff;
        }

        .pungkas-about-row:last-child {
            border-bottom: none;
        }

        .pungkas-about-label {
            width: 30%;
            color: #003399;
            font-size: 1.15rem;
            font-weight: bold;
        }

        .pungkas-about-value {
            width: 70%;
            color: #444;
            font-size: 1.15rem;
        }

        .badge-edu {
            background-color: #e1f0ff;
            color: #007bff;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: bold;
            display: inline-block;
            text-transform: uppercase;
        }

        footer {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            font-size: 0.9rem;
            background-color: #e6f2ff;
            margin-top: 50px;
        }

        @keyframes bounceIn {
            0% { transform: translateY(-30px); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @media (max-width: 768px) {
            body { padding-top: 140px; }
            .hero h1 { font-size: 2.2rem; }
            .hero p { font-size: 1rem; }
            .info-section { padding: 30px 15px; }
            
            .intro-container { flex-direction: column; text-align: center; padding: 25px 20px; gap: 20px; }
            .intro-text { text-align: center; font-size: 1rem; }
            
            .pungkas-data-box { padding: 10px 20px; }
            .pungkas-about-row { flex-direction: column; align-items: flex-start; gap: 5px; padding: 15px 0; }
            .pungkas-about-label { width: 100%; font-size: 1rem; }
            .pungkas-about-value { width: 100%; font-size: 1rem; }
            
            .pungkas-project-section {
                padding: 20px 20px 60px 20px;
            }

            .swiper-button-next,
            .swiper-button-prev {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="pungkas-navbar">
        <button class="active-nav" onclick="window.location.href='aboutme.php'">About Me</button>
        <button onclick="window.location.href='pengalaman.php'">Experience</button>
        <button onclick="window.location.href='skill.php'">Projects</button>
    </div>

    <section class="hero">
        <h1>🐟 Welcome to My Portofolio 🐠</h1>
        <p>Hi!👋🏻 Saya, Adelia Pungkasari Taufik</p>
        
        <div class="scroll-arrow">
            <p>Scroll ke bawah untuk informasi &darr;</p>
        </div>
    </section>

    <main class="info-section">
        
        <div class="intro-container">
            <div class="intro-photo">
                <img src="images/foto adelia.jpg" alt="Foto Pungkas">
            </div>
            <div class="intro-text">
                <p>Halo, saya Adelia. Saya mahasiswa Informatika di Universitas Pembangunan Jaya yang senang belajar hal baru dan terbiasa bekerja sama dengan orang lain.</p>
            </div>
        </div>

        <div class="pungkas-data-box">
            
            <div class="pungkas-about-row">
                <div class="pungkas-about-label">Nama</div>
                <div class="pungkas-about-value">Adelia Pungkasari Taufik</div>
            </div>

            <div class="pungkas-about-row">
                <div class="pungkas-about-label">Email</div>
                <div class="pungkas-about-value">pungkassadelia@gmail.com</div>
            </div>

            <div class="pungkas-about-row">
                <div class="pungkas-about-label">No Telp</div>
                <div class="pungkas-about-value">0857-1925-2499</div>
            </div>

            <div class="pungkas-about-row">
                <div class="pungkas-about-label">Pendidikan</div>
                <div class="pungkas-about-value">
                    <span class="badge-edu">Informatika</span>
                    <div class="pungkas-about-value">Universitas Pembangunan Jaya</div>
                </div>
            </div>

        </div>

    </main>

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

</body>
</html>