<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
    .digital-archive-container {
        font-family: 'Outfit', sans-serif;
    }

    .description-text {
        text-align: justify;
        line-height: 1.8;
    }

    .btn-glow-primary {
        transition: all 0.3s ease-in-out;
        border: 1px solid transparent;
    }
    .btn-glow-primary:hover {
        background-color: #32fbe2 !important;
        color: #050112 !important;
        box-shadow: 0 0 20px rgba(50, 251, 226, 0.6), 0 0 40px rgba(50, 251, 226, 0.3);
        border-color: #32fbe2;
        transform: none !important; 
    }

    .btn-glow-outline {
        transition: all 0.3s ease-in-out;
        border: 1px solid rgba(50, 251, 226, 0.5);
        color: #32fbe2 !important;
    }
    .btn-glow-outline:hover {
        background: rgba(50, 251, 226, 0.1);
        box-shadow: 0 0 15px rgba(50, 251, 226, 0.4);
        border-color: #32fbe2;
        text-shadow: 0 0 5px rgba(50, 251, 226, 0.5);
        transform: none !important;
    }

    .skill-badge-glow {
        background: rgba(50, 251, 226, 0.15) !important;
        border: 1px solid rgba(50, 251, 226, 0.3) !important;
        color: #32fbe2 !important;
        transition: all 0.3s ease;
    }
    .skill-badge-glow:hover {
        background: rgba(50, 251, 226, 0.25) !important;
        box-shadow: 0 0 15px rgba(50, 251, 226, 0.5);
        border-color: #32fbe2 !important;
        transform: none !important;
    }

    .hover-card { 
        transition: all 0.4s ease; 
        border: 1px solid rgba(50, 251, 226, 0.1) !important; 
    }
    .hover-card:hover { 
        transform: translateY(-10px); 
        border-color: #32fbe2 !important; 
        background: rgba(50, 251, 226, 0.08) !important; 
        box-shadow: 0 10px 30px rgba(0,0,0,0.5); 
    }
    .icon-box { transition: 0.4s; }
    .hover-card:hover .icon-box { transform: scale(1.1) rotate(5deg); color: #fff !important; }
</style>

<div class="container mt-4 digital-archive-container">
    <div class="row align-items-center mb-5 animate__animated animate__fadeIn">
        <div class="col-lg-12">
            <h5 class="text-info fw-bold mb-0" style="letter-spacing: 3px;">WELCOME TO MY DIGITAL ARCHIVE</h5>
            <h1 class="display-2 fw-bold text-white mb-3" style="letter-spacing: -3px;">
                I'm <span style="color: #32fbe2; text-shadow: 0 0 20px rgba(50, 251, 226, 0.4);">Ryuzan Zachry Maliq</span>
            </h1>
            
            <div class="text-white opacity-75 mb-4 description-text" style="max-width: 950px;">
                <p>
                    Selama menempuh pendidikan di Nurul Fikri, saya telah mendalami berbagai spektrum teknologi digital,
                    mulai dari fundamental pembuatan website menggunakan HTML, JavaScript, dan PHP, hingga pengembangan
                    logika tingkat lanjut dengan Python. Dalam membangun ekosistem digital, saya mahir mengoperasikan
                    framework modern seperti Django, Tailwind CSS, Laravel, dan React. Untuk pengelolaan basis data,
                    saya memiliki preferensi kuat menggunakan JSON dan MariaDB, serta memiliki pemahaman mendalam di bidang Networking.
                </p>
                <p>
                    Di sisi organisasi, saya aktif berkontribusi dalam Himpunan Mahasiswa Teknik Informatika (HIMATI) sebagai
                    staf di divisi Media Kreatif. Peran saya mencakup pembuatan desain visual, publikasi konten, hingga
                    produksi video grafis yang komunikatif. Selain itu, jiwa kepemimpinan saya terasah melalui tanggung
                    jawab sebagai Ketua Kelompok di berbagai mata kuliah maupun aktivitas pengembangan di luar lingkungan kampus.
                </p>
                <p>
                    Pengalaman profesional saya semakin diperkaya dengan rekam jejak bekerja di perusahaan yang bergerak
                    sebagai Konsultan Geografis Tambang dan Perizinan. Pengalaman ini membekali saya kemampuan untuk
                    mengintegrasikan solusi teknologi ke dalam kebutuhan industri yang spesifik dan kompleks.
                </p>
            </div>

            <div class="d-flex gap-3 animate__animated animate__fadeInUp animate__delay-1s">
                <a href="index.php?hal=about" class="btn btn-info btn-glow-primary px-4 py-2 fw-bold text-dark shadow-sm">View About Me</a>
                <a href="#explore" class="btn btn-outline-info btn-glow-outline px-4 py-2 fw-bold">Learn More</a>
            </div>
        </div>
    </div>

    <div id="explore" class="card mb-5 border-0 shadow-lg overflow-hidden animate__animated animate__backInLeft" style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(50, 251, 226, 0.2) !important; border-radius: 25px;">
        <div class="row g-0 align-items-center">
            <div class="col-md-4 p-0">
                <img src="assets/6.png" class="img-fluid h-100" alt="Ryuzan Profile" style="object-fit: cover; min-height: 300px; width: 100%;">
            </div>
            <div class="col-md-8">
                <div class="card-body p-4 p-lg-5">
                    <h3 class="card-title text-info fw-bold mb-3">Digital Craftsmanship</h3>
                    <p class="card-text text-white-50 description-text">
                        Bagi saya, teknologi bukan sekadar baris kode, melainkan medium untuk memecahkan masalah nyata dengan estetika yang presisi. Integrasi antara logika sistem dan desain kreatif adalah standar utama dalam setiap karya yang saya hasilkan.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <span class="btn btn-sm skill-badge-glow rounded-pill px-3 py-1 fw-bold">Precision Logic</span>
                        <span class="btn btn-sm skill-badge-glow rounded-pill px-3 py-1 fw-bold">Creative Vision</span>
                        <span class="btn btn-sm skill-badge-glow rounded-pill px-3 py-1 fw-bold">Adaptability</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0 hover-card" style="background: rgba(255, 255, 255, 0.02); border-radius: 20px;">
                <i class="bi bi-code-square text-info fs-1 mb-3 icon-box"></i>
                <h5 class="text-white fw-bold">Web Development</h5>
                <p class="small text-white-50">Membangun aplikasi web menggunakan Django, Laravel, dan React dengan integrasi database MariaDB.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0 hover-card" style="background: rgba(255, 255, 255, 0.02); border-radius: 20px;">
                <i class="bi bi-palette text-info fs-1 mb-3 icon-box"></i>
                <h5 class="text-white fw-bold">UI/UX Design</h5>
                <p class="small text-white-50">Merancang antarmuka pengguna yang modern dengan Figma dan Tailwind CSS untuk estetika maksimal.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0 hover-card" style="background: rgba(255, 255, 255, 0.02); border-radius: 20px;">
                <i class="bi bi-microsoft-teams text-info fs-1 mb-3 icon-box"></i>
                <h5 class="text-white fw-bold">Team Leadership</h5>
                <p class="small text-white-50">Memimpin berbagai proyek tim baik di lingkungan akademik maupun organisasi eksternal.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0 hover-card" style="background: rgba(255, 255, 255, 0.02); border-radius: 20px;">
                <i class="bi bi-diagram-3 text-info fs-1 mb-3 icon-box"></i>
                <h5 class="text-white fw-bold">Organizational Exp</h5>
                <p class="small text-white-50">Staf Media Kreatif HIMATI yang berfokus pada publikasi digital dan videografi organisasi.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0 hover-card" style="background: rgba(255, 255, 255, 0.02); border-radius: 20px;">
                <i class="bi bi-globe text-info fs-1 mb-3 icon-box"></i>
                <h5 class="text-white fw-bold">Industry Exposure</h5>
                <p class="small text-white-50">Memiliki pengalaman kerja nyata pada sektor konsultan geografis tambang dan perizinan.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 p-4 border-0 hover-card" style="background: rgba(255, 255, 255, 0.02); border-radius: 20px;">
                <i class="bi bi-box-seam text-info fs-1 mb-3 icon-box"></i>
                <h5 class="text-white fw-bold">Networking</h5>
                <p class="small text-white-50">Memahami konsep dasar jaringan komputer untuk mendukung infrastruktur aplikasi web.</p>
            </div>
        </div>
    </div>

    <div class="p-5 text-center text-white" style="background: linear-gradient(135deg, rgba(50, 251, 226, 0.05) 0%, rgba(5, 1, 18, 0.9) 100%); border-radius: 30px; border: 1px solid rgba(50, 251, 226, 0.2); backdrop-filter: blur(10px);">
        <h2 class="fw-bold mb-3">Siap Melihat Perjalanan Saya?</h2>
        <p class="mb-4 opacity-75">Silahkan eksplorasi menu <strong>My Studies</strong> untuk melihat riwayat pendidikan saya secara mendalam.</p>
        <?php if(!isset($_SESSION['user'])): ?>
            <a href="index.php?hal=login" class="btn btn-info btn-glow-primary btn-lg px-5 text-dark fw-bold shadow-sm rounded-pill">Login to Access CRUD</a>
        <?php else: ?>
            <a href="index.php?hal=studies_crud" class="btn btn-info btn-glow-primary btn-lg px-5 text-dark fw-bold shadow-sm rounded-pill">Manage My Data Now</a>
        <?php endif; ?>
    </div>
</div>