<style>
    .about-section {
        font-family: 'Outfit', sans-serif;
        color: #fff;
    }

    .accordion-item {
        background: rgba(255, 255, 255, 0.02) !important;
        border: 1px solid rgba(50, 251, 226, 0.1) !important;
        margin-bottom: 10px;
        border-radius: 15px !important;
        overflow: hidden;
    }

    .accordion-button {
        background: transparent !important;
        color: #32fbe2 !important;
        font-weight: 600;
        box-shadow: none !important;
        padding: 1.25rem;
    }

    .accordion-button:not(.collapsed) {
        background: rgba(50, 251, 226, 0.05) !important;
        color: #32fbe2 !important;
        border-bottom: 1px solid rgba(50, 251, 226, 0.2);
    }

    .accordion-button::after {
        filter: invert(80%) sepia(50%) saturate(1000%) hue-rotate(120deg);
    }

    .accordion-body {
        color: rgba(255, 255, 255, 0.8);
        line-height: 1.7;
        text-align: justify;
    }

    .text-glow-info {
        color: #32fbe2;
        text-shadow: 0 0 10px rgba(50, 251, 226, 0.3);
    }

    .list-custom li {
        margin-bottom: 8px;
        list-style-type: '▹ ';
        padding-left: 10px;
    }
</style>

<div class="about-section container mt-5">
    <h2 class="display-5 fw-bold mb-4 text-glow-info">About Me</h2>
    
    <div class="accordion" id="accordionAbout">
        
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#bgOne">
                    <i class="bi bi-person-badge me-2"></i> Personal Background
                </button>
            </h2>
            <div id="bgOne" class="accordion-collapse collapse show" data-bs-parent="#accordionAbout">
                <div class="accordion-body">
                    Halo! Saya <strong>Ryuzan Zachry Maliq</strong>, seorang mahasiswa Teknik Informatika yang memiliki antusiasme tinggi dalam mengintegrasikan logika pemrograman dengan estetika visual. Memiliki latar belakang pendidikan dari SMK jurusan Rekayasa Perangkat Lunak (RPL), saya terus mengembangkan diri dalam ekosistem pengembangan web modern dan solusi digital inovatif.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#bgTwo">
                    <i class="bi bi-music-note-beamed me-2"></i> Hobbies & Interests
                </button>
            </h2>
            <div id="bgTwo" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                <div class="accordion-body">
                    Musik adalah bagian besar dari hidup saya; saya senang memainkan alat musik dan menyelam jauh ke dalam genre <strong>Rock</strong>, meskipun saat ini saya mulai mengeksplorasi berbagai genre lainnya. Di waktu luang, saya sering menghabiskan waktu untuk <strong>bermain billiard</strong> atau sekadar jalan-jalan dan berkumpul bersama teman-teman untuk menjaga keseimbangan antara produktivitas dan kehidupan sosial.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#bgThree">
                    <i class="bi bi-people me-2"></i> Organizational Experience
                </button>
            </h2>
            <div id="bgThree" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                <div class="accordion-body">
                    <p>Aktif berkontribusi dalam lingkungan organisasi baik di dalam maupun di luar kampus:</p>
                    <ul class="list-custom list-unstyled">
                        <li><strong>HIMATI (Himpunan Mahasiswa Teknik Informatika):</strong> Sebagai Staf Media & Kreatif. Bertanggung jawab atas desain visual, produksi videografi & fotografi, pengelolaan arsip dokumentasi, serta publikasi konten digital.</li>
                        <li><strong>Karang Taruna:</strong> Aktif dalam merancang dan mengeksekusi berbagai event kemasyarakatan untuk membangun dampak positif di lingkungan sekitar.</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#bgFour">
                    <i class="bi bi-briefcase me-2"></i> Learning Journey & Work Experience
                </button>
            </h2>
            <div id="bgFour" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                <div class="accordion-body">
                    Saya memiliki pengalaman profesional yang berharga di <strong>PT Aridhita Mega Kencana</strong>, sebuah perusahaan konsultan geografi tambang. Di sana, saya dipercaya untuk:
                    <ul class="list-custom list-unstyled mt-2">
                        <li>Melakukan pembuatan peta pemetaan teknis menggunakan tools <strong>ArcGIS</strong>.</li>
                        <li>Bekerja dalam proyek-proyek besar yang melibatkan mitra industri raksasa seperti <strong>Pertamina, Chevron Geothermal, dan Shell</strong>.</li>
                    </ul>
                    Pengalaman ini mengasah ketelitian saya dalam menangani data kompleks dan pemetaan digital berskala industri.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#bgFive">
                    <i class="bi bi-rocket-takeoff me-2"></i> Goals & Aspirations
                </button>
            </h2>
            <div id="bgFive" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                <div class="accordion-body">
                    Cita-cita saya adalah menjadi seorang <strong>Full-stack Developer</strong> yang mampu menciptakan sistem yang tidak hanya kuat secara fungsional, tetapi juga memberikan pengalaman pengguna yang luar biasa. Saya bertekad untuk terus menjembatani celah antara kebutuhan industri spesifik (seperti konsultan geografi) dengan solusi teknologi informasi yang efisien.
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#bgSix">
                    <i class="bi bi-egg-fried me-2"></i> Makanan Favorite
                </button>
            </h2>
            <div id="bgSix" class="accordion-collapse collapse" data-bs-parent="#accordionAbout">
                <div class="accordion-body">
                    <p>Sektor kuliner favorit saya cukup spesifik dan tidak bisa diganggu gugat:</p>
                    <ul class="list-custom list-unstyled">
                        <li><strong>Ketoprak:</strong> Perpaduan bumbu kacang, tahu, tauge, dan lontongnya benar-benar juara.</li>
                        <li><strong>Cuanki:</strong> Apalagi kalau dicampur mie instan, enak nya jadi naik berkali-kali lipat.</li>
                        <li><strong>Mie Ayam:</strong> Menu klasik yang selalu menjadi pilihan utama saya di segala kondisi.</li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>