<style>
    :root {
        --cyan-neon: #32fbe2;
    }

    .carousel-wrapper {
        padding: 0; 
        background: transparent;
        margin-bottom: 25px;
    }

    .carousel-container {
        width: 100%; 
        border-radius: 15px; 
        overflow: hidden;
        border: 1px solid rgba(50, 251, 226, 0.2);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        position: relative;
    }

    .carousel-item img {
        height: 450px; 
        object-fit: cover;
        filter: brightness(0.5);
        transition: opacity 0.8s ease-in-out;
    }

    .carousel-caption {
        text-align: left;
        left: 30px !important; 
        bottom: 30px !important;
        right: auto !important; 
        padding: 20px;
        background: rgba(0, 0, 0, 0.5); 
        backdrop-filter: blur(5px);
        border-radius: 10px;
        border-left: 4px solid var(--cyan-neon);
        max-width: 450px;
        margin: 0 !important;
    }

    .carousel-caption h2 {
        font-family: 'Space Grotesk', sans-serif;
        color: var(--cyan-neon);
        font-size: 1.6rem;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .carousel-caption p {
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: #e0e0e0;
        margin: 0;
    }

    .carousel-indicators {
        justify-content: flex-end;
        margin-right: 30px;
        margin-bottom: 30px;
    }
</style>

<div class="carousel-wrapper">
    <div class="carousel-container">
        <div id="ryuzanHero" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
            
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#ryuzanHero" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#ryuzanHero" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#ryuzanHero" data-bs-slide-to="2"></button>
            </div>

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="assets/9.jpeg" class="d-block w-100" alt="Informatics">
                    <div class="carousel-caption">
                        <h2>INFORMATICS ENGINEERING</h2>
                        <p>Fokus pada pengembangan ekosistem web modern dan solusi digital inovatif.</p>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="assets/8.jpeg" class="d-block w-100" alt="Creative">
                    <div class="carousel-caption">
                        <h2>MEDIA & KREATIF HIMATI</h2>
                        <p>Memvisualisasi konten digital dan Monthly Recap sebagai Project Supervisor yang inovatif.</p>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="assets/1.jpg" class="d-block w-100" alt="Systems">
                    <div class="carousel-caption">
                        <h2>STRATEGIC LEADERSHIP</h2>
                        <p>Berpengalaman memimpin tim dalam proyek akademik dan orientasi kampus (ORMIK) untuk mencapai target kolektif.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>