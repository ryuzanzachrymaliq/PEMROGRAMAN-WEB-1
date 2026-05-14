<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    .contact-section {
        font-family: 'Outfit', sans-serif;
        padding-bottom: 50px;
    }

    .contact-wrapper {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }

    .contact-card {
        background: rgba(255, 255, 255, 0.03) !important;
        border: 1px solid rgba(50, 251, 226, 0.1) !important;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) !important;
        border-radius: 20px !important;
        overflow: hidden;
        min-width: 200px; 
        flex: 1 1 0px; 
    }

    .contact-card:hover {
        transform: translateY(-10px);
        background: rgba(50, 251, 226, 0.08) !important;
        border-color: #32fbe2 !important;
        box-shadow: 0 10px 30px rgba(50, 251, 226, 0.2);
    }

    .social-icon-wrapper {
        font-size: 3.5rem;
        padding-top: 2rem;
        transition: 0.4s;
        display: block;
    }

    .contact-card:hover .social-icon-wrapper {
        transform: scale(1.1);
        filter: drop-shadow(0 0 10px currentColor);
    }

    .card-title, .username-display {
        white-space: nowrap; 
        overflow: hidden;
        text-overflow: ellipsis; 
    }

    .username-display {
        font-size: 0.8rem;
        color: #32fbe2;
        font-weight: 600;
        display: block;
        margin-top: -5px;
        margin-bottom: 10px;
    }

    .btn-contact {
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s;
        border: 1px solid rgba(50, 251, 226, 0.4);
        color: #32fbe2;
        white-space: nowrap;
    }

    .btn-contact:hover {
        background: #32fbe2;
        color: #050112 !important;
        box-shadow: 0 0 20px rgba(50, 251, 226, 0.5);
    }

    /* Colors */
    .color-ig { color: #E1306C; }
    .color-li { color: #0077B5; }
    .color-gh { color: #fff; }
    .color-wa { color: #25D366; }
    .color-sp { color: #1DB954; }

    .text-glow-contact {
        color: #32fbe2;
        text-shadow: 0 0 15px rgba(50, 251, 226, 0.4);
    }
</style>

<div class="container mt-5 contact-section">
    <h2 class="display-5 fw-bold mb-5 text-glow-contact text-center">Connect With Me</h2>

    <div class="contact-wrapper">
        
        <div class="card contact-card text-center">
            <div class="social-icon-wrapper color-wa">
                <i class="bi bi-whatsapp"></i>
            </div>
            <div class="card-body">
                <h5 class="card-title text-white fw-bold mb-1">WhatsApp</h5>
                <span class="username-display">+62 895-3463-30906</span>
                <p class="card-text small text-white-50">Quick Response</p>
                <a href="https://wa.me/62895346330906" target="_blank" class="btn btn-sm btn-contact px-3">Chat Me</a>
            </div>
        </div>

        <div class="card contact-card text-center">
            <div class="social-icon-wrapper color-ig">
                <i class="bi bi-instagram"></i>
            </div>
            <div class="card-body">
                <h5 class="card-title text-white fw-bold mb-1">Instagram</h5>
                <span class="username-display">@ryldzpn</span>
                <p class="card-text small text-white-50">Life & Creative</p>
                <a href="https://www.instagram.com/ryldzpn/" target="_blank" class="btn btn-sm btn-contact px-3">Follow</a>
            </div>
        </div>

        <div class="card contact-card text-center">
            <div class="social-icon-wrapper color-li">
                <i class="bi bi-linkedin"></i>
            </div>
            <div class="card-body">
                <h5 class="card-title text-white fw-bold mb-1">LinkedIn</h5>
                <span class="username-display">Ryuzan Zachry Maliq</span>
                <p class="card-text small text-white-50">Professional</p>
                <a href="https://www.linkedin.com/in/ryuzan-zachry-maliq-522b2b334" target="_blank" class="btn btn-sm btn-contact px-3">Connect</a>
            </div>
        </div>

        <div class="card contact-card text-center">
            <div class="social-icon-wrapper color-gh">
                <i class="bi bi-github"></i>
            </div>
            <div class="card-body">
                <h5 class="card-title text-white fw-bold mb-1">GitHub</h5>
                <span class="username-display">ryuzanzachrymaliq</span>
                <p class="card-text small text-white-50">Repositories</p>
                <a href="https://github.com/ryuzanzachrymaliq" target="_blank" class="btn btn-sm btn-contact px-3">Explore</a>
            </div>
        </div>

        <div class="card contact-card text-center">
            <div class="social-icon-wrapper color-sp">
                <i class="bi bi-spotify"></i>
            </div>
            <div class="card-body">
                <h5 class="card-title text-white fw-bold mb-1">Spotify</h5>
                <span class="username-display">Ryznnn</span>
                <p class="card-text small text-white-50">Daily Mix</p>
                <a href="https://open.spotify.com/user/0" target="_blank" class="btn btn-sm btn-contact px-3">Listen</a>
            </div>
        </div>
    </div>
</div>