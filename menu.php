<style>
    .nav-wrapper {
        padding: 0; 
        background: transparent !important; 
        margin-top: 10px;
        margin-bottom: 20px; 
    }

    .custom-navbar {
        background: rgba(5, 1, 18, 0.9) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(50, 251, 226, 0.2);
        border-radius: 15px;
        padding: 8px 25px;
        width: 100%;
        margin: 0; 
    }

    .nav-link {
        color: rgba(255, 255, 255, 0.8) !important;
        transition: 0.3s;
    }

    .nav-link:hover, .nav-link.active {
        color: #32fbe2 !important;
    }

    .dropdown-menu {
        background-color: #050112 !important;
        border: 1px solid rgba(50, 251, 226, 0.5) !important;
        margin-top: 10px;
    }
    .dropdown-item { 
        color: white !important; 
        transition: 0.3s;
    }
    .dropdown-item:hover { 
        background: rgba(50, 251, 226, 0.2) !important; 
        color: #32fbe2 !important; 
    }

    .btn-logout {
        border: 1px solid #ffc107;
        color: #ffc107;
        background: transparent;
        padding: 4px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 0.85rem;
    }
    .btn-logout:hover { background: #ffc107; color: black; }
</style>

<div class="nav-wrapper">
    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar shadow-lg">
        <div class="container-fluid p-0">
            <a class="navbar-brand fw-bold text-info" href="index.php?hal=home">RYUZAN ARCHIVE</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php $page = isset($_GET['hal']) ? $_GET['hal'] : 'home'; ?>
                    
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'home') ? 'active' : '' ?>" href="index.php?hal=home">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'about') ? 'active' : '' ?>" href="index.php?hal=about">About Me</a>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($page == 'level_crud' || $page == 'studies_crud') ? 'active' : '' ?>" 
                           href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            My Studies
                        </a>
                        <ul class="dropdown-menu shadow" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="index.php?hal=level_crud">Level Pendidikan</a></li>
                            <li><a class="dropdown-item" href="index.php?hal=studies_crud">Riwayat Studi</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'contact') ? 'active' : '' ?>" href="index.php?hal=contact">Contact Me</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center">
                    <?php if (isset($_SESSION['user'])): ?>
                       <div class="user-section me-3 text-light small">
                            Logged in as: <strong class="text-info"><?= $_SESSION['user']['nama_lengkap'] ?? 'Guest' ?></strong> 
                            <?php 
                                // Cek role, jika admin warna merah, selain itu (atau jika kosong) warna hijau
                                $role_sekarang = $_SESSION['user']['role'] ?? ''; 
                                $badge_color = ($role_sekarang == 'admin') ? 'danger' : 'success';
                                // Jika role kosong di DB, tampilkan 'USER'
                                $label_role = !empty($role_sekarang) ? $role_sekarang : 'USER';
                            ?>
                            <span class="badge bg-<?= $badge_color ?> ms-1">
                                <?= strtoupper($label_role) ?>
                            </span>
                        </div>
                        <a href="logout.php" class="btn-logout" onclick="return confirm('Logout?')">Logout</a>
                    <?php else: ?>
                        <a href="index.php?hal=login" class="nav-link">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</div>