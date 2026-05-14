<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ryuzan Zachry Maliq | Portfolio</title>
    <link rel="stylesheet" href="https://bootswatch.com/5/vapor/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-glow: #32fbe2;
            --secondary-glow: #ff00ff;
            --text-silver: #e0e0e0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #050112; 
            color: var(--text-silver);
            overflow-x: hidden;
        }

        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: radial-gradient(circle at top right, rgba(255, 0, 255, 0.08), transparent 400px),
                        radial-gradient(circle at bottom left, rgba(50, 251, 226, 0.08), transparent 400px);
        }

        .full-name {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 800;
            line-height: 0.9;
            letter-spacing: -4px;
            color: #ffffff;
            font-size: clamp(3rem, 8vw, 6rem);
            margin-bottom: 1.5rem;
        }

        .surname {
            background: linear-gradient(90deg, #fff, var(--primary-glow));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .description-text {
            font-size: 0.95rem;
            line-height: 1.8;
            max-width: 550px;
            color: rgba(224, 224, 224, 0.7);
            text-align: justify;
            margin-bottom: 2.5rem;
            border-left: 2px solid var(--primary-glow);
            padding-left: 20px;
        }

        .photo-container {
            position: relative;
            padding: 20px;
        }

        .main-photo {
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            filter: grayscale(20%) contrast(110%);
            transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .photo-container:hover .main-photo {
            filter: grayscale(0%);
            transform: scale(1.02);
            border-color: var(--primary-glow);
            box-shadow: 0 0 40px rgba(50, 251, 226, 0.2);
        }

        .btn-main {
            padding: 14px 40px;
            border-radius: 8px;
            font-weight: 600;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            font-size: 0.85rem;
        }

        .btn-login {
            background: var(--primary-glow);
            color: #000;
            border: none;
        }

        .btn-login:hover {
            background: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(50, 251, 226, 0.3);
        }

        .btn-register {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff;
            margin-left: 15px;
        }

        .btn-register:hover {
            border-color: var(--primary-glow);
            color: var(--primary-glow);
            background: rgba(50, 251, 226, 0.05);
        }
    </style>
</head>
<body>

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 px-4">
                <div class="mb-4">
                    <span class="badge rounded-pill bg-dark border border-secondary text-primary px-3 py-2 mb-3">
                        STT Terpadu Nurul Fikri | Informatika Engineering
                    </span>
                    <h1 class="full-name">
                        RYUZAN ZACHRY <br> <span class="surname">MALIQ.</span>
                    </h1>
                </div>

                <div class="description-text">
                    Mahasiswa Teknik Informatika yang berdedikasi tinggi dengan fokus pada pengembangan ekosistem web modern[cite: 1]. Aktif sebagai <strong>Project Supervisor Media & Kreatif di HIMATI</strong>, mengelola inisiatif strategis seperti Monthly Recap dan digital archiving yang sistematis[cite: 1]. Memiliki keahlian teknis dalam Django Framework, Tailwind CSS, dan UI/UX design untuk menciptakan solusi digital yang fungsional sekaligus estetik.
                </div>

                <div class="d-flex">
                    <a href="index.php?hal=login" class="btn btn-main btn-login">Get Started</a>
                    <a href="index.php?hal=daftar" class="btn btn-main btn-register">Create Account</a>
                </div>
            </div>

            <div class="col-lg-5 text-center d-none d-lg-block">
                <div class="photo-container">
                    <img src="assets/5.png" alt="Ryuzan Maliq" class="main-photo shadow-lg">
                    <div style="position: absolute; bottom: 0; right: 0; width: 100px; height: 100px; border-right: 2px solid var(--primary-glow); border-bottom: 2px solid var(--primary-glow); border-radius: 0 0 20px 0; opacity: 0.5;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>