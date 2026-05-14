<style>
    :root {
        --neon-cyan: #32fbe2;
        --glass-bg: rgba(5, 1, 18, 0.6);
        --glass-border: rgba(50, 251, 226, 0.1);
    }

    .sidebar-card {
        background: var(--glass-bg);
        border: 1px solid var(--glass-border);
        border-radius: 15px;
        backdrop-filter: blur(10px);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .sidebar-spacer {
        margin-top: 30px; 
    }

    .profile-header-box {
        padding: 25px 15px;
        text-align: center;
        background: linear-gradient(180deg, rgba(50, 251, 226, 0.05) 0%, transparent 100%);
    }

    .profile-img {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--neon-cyan);
        padding: 3px;
        box-shadow: 0 0 15px rgba(50, 251, 226, 0.2);
        margin-bottom: 15px;
    }

    .profile-name {
        font-family: 'Space Grotesk', sans-serif;
        color: var(--neon-cyan);
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .profile-role {
        font-size: 0.75rem;
        color: #fff;
        opacity: 0.7;
        letter-spacing: 2px;
    }

    .custom-list .list-group-item {
        background: transparent !important;
        border: none;
        border-bottom: 1px solid rgba(50, 251, 226, 0.05);
        padding: 12px 20px;
        color: #fff;
        font-size: 0.85rem;
    }

    .custom-list .list-group-item:last-child {
        border-bottom: none;
    }

    .list-label {
        display: block;
        color: var(--neon-cyan);
        font-size: 0.65rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 3px;
    }

    .section-divider {
        background: rgba(50, 251, 226, 0.1);
        color: var(--neon-cyan);
        font-size: 0.7rem;
        font-weight: 800;
        padding: 8px 20px;
        letter-spacing: 2px;
    }
</style>

<div class="sidebar-wrapper">

    <!-- BOX 1: HEADER PROFILE -->
    <div class="sidebar-card shadow-lg">
        <div class="profile-header-box">
            <div class="profile-img-container">
                <img src="assets/5.png" class="profile-img" alt="Ryuzan Profile">
            </div>
            <h5 class="profile-name">Ryuzan Zachry Maliq</h5>
            <p class="profile-role">WEB DEVELOPER</p>
        </div>
    </div>

    <!-- BOX 2: QUICK INFO -->
    <div class="sidebar-card shadow-lg">
        <div class="section-divider text-uppercase">--- Quick Info ---</div>
        <div class="list-group custom-list">
            <div class="list-group-item">
                <span class="list-label">Education</span>
                <span>🎓 Informatics Engineering</span>
            </div>
            <div class="list-group-item">
                <span class="list-label">Status</span>
                <span class="text-warning fw-bold">🚀 Open to Internship</span>
            </div>
            <div class="list-group-item">
                <span class="list-label">Location</span>
                <span>📍 Jakarta, Indonesia</span>
            </div>
            <div class="list-group-item">
                <span class="list-label">University</span>
                <span>🏛️ STT Terpadu Nurul Fikri</span>
            </div>
            <div class="list-group-item">
                <span class="list-label">System Role</span>
                <?php 
                    $role_sidebar = $_SESSION['user']['role'] ?? '';
                    $bg_sidebar = ($role_sidebar == 'admin') ? 'danger' : 'success';
                    $teks_sidebar = !empty($role_sidebar) ? $role_sidebar : 'USER';
                ?>
                <span class="badge bg-<?= $bg_sidebar ?> shadow-sm">
                    <?= strtoupper($teks_sidebar) ?>
                </span>
            </div>
        </div>
    </div>

    <!-- BOX 3: SKILLS -->
    <div class="sidebar-card shadow-lg">
        <div class="section-divider text-uppercase">--- Skills ---</div>
        <div class="list-group custom-list">
            <div class="list-group-item">
                <span class="list-label">Primary Stack</span>
                <span>Django, PHP, MySQL</span>
            </div>
            <div class="list-group-item">
                <span class="list-label">Frontend</span>
                <span>Tailwind CSS, Bootstrap</span>
            </div>
            <div class="list-group-item">
                <span class="list-label">Design Tools</span>
                <span>Figma, Photoshop, AI</span>
            </div>
        </div>
    </div>

    <!-- BOX 4: FOCUS & STATS -->
    <div class="sidebar-card shadow-lg">
        <div class="section-divider text-uppercase">--- Current Focus ---</div>
        <div class="list-group custom-list">
            <div class="list-group-item">
                <span class="list-label">Project</span>
                <span>Ryuzan Archives Dashboard</span>
            </div>
            <div class="list-group-item border-bottom-0">
                <span class="list-label">Learning</span>
                <span>3D Modeling (Blender)</span>
            </div>
        </div>
    </div>

    <!-- STATS BOX -->
    <div class="sidebar-card shadow-lg sidebar-spacer">
        <div class="section-divider text-uppercase">--- Stats ---</div>
        <div class="p-3">
            <div class="row g-2">
                <div class="col-6">
                    <div class="stat-box py-2" style="background: rgba(50, 251, 226, 0.05); border: 1px solid rgba(50, 251, 226, 0.1); border-radius: 8px; text-align: center;">
                        <span class="d-block fw-bold text-info">12+</span>
                        <small style="font-size: 0.6rem; color: #fff; opacity: 0.6;">PROJECTS</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-box py-2" style="background: rgba(50, 251, 226, 0.05); border: 1px solid rgba(50, 251, 226, 0.1); border-radius: 8px; text-align: center;">
                        <span class="d-block fw-bold text-info">5+</span>
                        <small style="font-size: 0.6rem; color: #fff; opacity: 0.6;">CLIENTS</small>
                    </div>
                </div>
                <div class="col-12 mt-2">
                    <div class="stat-box py-2 d-flex justify-content-around align-items-center" style="background: rgba(50, 251, 226, 0.1); border: 1px solid var(--neon-cyan); border-radius: 8px;">
                        <div class="text-center">
                            <span class="d-block fw-bold text-white">A+</span>
                            <small style="font-size: 0.55rem; color: var(--neon-cyan); font-weight: bold;">TECH SCORE</small>
                        </div>
                        <div style="width: 1px; height: 20px; background: rgba(50, 251, 226, 0.3);"></div>
                        <div class="text-center">
                            <span class="d-block fw-bold text-white">99%</span>
                            <small style="font-size: 0.55rem; color: var(--neon-cyan); font-weight: bold;">UPTIME</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>