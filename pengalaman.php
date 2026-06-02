<?php
$conn = new mysqli("localhost", "root", "", "pungkasdb");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql_exp = "SELECT section, title, periode, description, gambar1 FROM experiences";
$result_exp = $conn->query($sql_exp);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience - Portofolio Pungkas</title>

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
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px 20px 60px 20px;
            display: flex;
            flex-direction: column;
            gap: 25px; /* Jarak antar baris pengalaman */
        }

        /* CARD MODEL BARU: KAMPARAN KE SAMPING (ROW) */
        .pungkas-row-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 51, 153, 0.04);
            border: 1px solid rgba(0, 123, 255, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: row; /* Bikin isi ke samping */
            align-items: flex-start;
            gap: 25px;
            padding: 30px;
            width: 100%;
        }

        .pungkas-row-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0, 51, 153, 0.08);
        }

        .card-photo-wrapper {
            flex-shrink: 0;
        }

        .card-photo-wrapper img {
            width: 110px;         
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            border: 4px solid #e1f0ff;
            box-shadow: 0 4px 12px rgba(0, 123, 255, 0.1);
            background-color: #f0f5fa;
        }

        .card-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: flex-start; /* Teks rata kiri */
            text-align: left;
        }

        .badge-section {
            background-color: #e1f0ff;
            color: #007bff;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .pungkas-row-card h3 {
            font-size: 1.3rem;
            color: #003399;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 4px;
        }

        .periode-text {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .description-text {
            font-size: 0.95rem;
            color: #444;
            line-height: 1.7;
            width: 100%;
        }

        footer {
            text-align: center;
            padding: 40px 20px;
            color: #666;
            font-size: 0.9rem;
            background-color: #e6f2ff;
            margin-top: 50px;
        }

        /* Responsive untuk HP biar ga kesempitan */
        @media (max-width: 768px) {
            body {
                padding-top: 140px;
            }

            .pungkas-row-card {
                flex-direction: column; /* Kalau di HP balik ke bawah biar ga maksa */
                align-items: center;
                text-align: center;
                padding: 20px;
            }

            .card-content {
                align-items: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <div class="pungkas-navbar">
        <button onclick="window.location.href='aboutme.php'">About Me</button>
        <button class="active-nav" onclick="window.location.href='pengalaman.php'">Experience</button>
        <button onclick="window.location.href='skill.php'">Projects</button>
    </div>

    <section class="pungkas-project-section">
        <?php
        if ($result_exp && $result_exp->num_rows > 0) {
            while ($exp = $result_exp->fetch_assoc()) {
                $img_exp = !empty($exp['gambar1']) ? "images/" . $exp['gambar1'] : "images/php.png";
        ?>
                <div class="pungkas-row-card">
                    <div class="card-photo-wrapper">
                        <img src="<?php echo htmlspecialchars($img_exp); ?>" alt="Experience Logo">
                    </div>
                    <div class="card-content">
                        <span class="badge-section"><?php echo htmlspecialchars($exp['section']); ?></span>
                        <h3><?php echo htmlspecialchars($exp['title']); ?></h3>
                        <p class="periode-text"><?php echo htmlspecialchars($exp['periode']); ?></p>
                        <div class="description-text">
                            <?php echo nl2br(htmlspecialchars($exp['description'])); ?>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo '<div class="pungkas-row-card" style="justify-content: center;"><p style="color: #666;">Belum ada data pengalaman di database.</p></div>';
        }
        $conn->close();
        ?>
    </section>

    <footer>
        <div class="footer-container" style="max-width: 1100px; margin: 0 auto; display: flex; flex-direction: column; align-items: center; gap: 20px;">
            <div class="footer-contact" style="display: flex; justify-content: center; gap: 25px; flex-wrap: wrap;">
                <a href="mailto:pungkassadelia@gmail.com" style="color: #0056b3; text-decoration: none; font-size: 0.95rem; font-weight: 500; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-envelope"></i> pungkassadelia@gmail.com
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