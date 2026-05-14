<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Ryuzan Portal</title>
    <link rel="stylesheet" href="https://bootswatch.com/5/vapor/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #050112 !important;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            background: rgba(255, 255, 255, 0.02); 
            border: 1px solid rgba(50, 251, 226, 0.2); 
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.5);
        }
        .auth-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 2.2rem;
            color: #ffffff;
            letter-spacing: -2px;
            text-align: center;
        }
        .auth-title span { color: #32fbe2; }
        .form-label { color: rgba(255, 255, 255, 0.6); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .form-control {
            background: rgba(0, 0, 0, 0.3) !important;
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff !important;
        }
        .form-control:focus { border-color: #32fbe2; box-shadow: 0 0 8px rgba(50, 251, 226, 0.3); }
        .btn-cyan {
            background-color: #32fbe2 !important;
            color: #000 !important;
            font-weight: 700;
            text-transform: uppercase;
            width: 100%;
            padding: 12px;
            border: none;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-cyan:hover { box-shadow: 0 0 20px #32fbe2; transform: translateY(-2px); }
        .link-auth { color: rgba(50, 251, 226, 0.8); text-decoration: none; font-weight: 600; }
        .link-auth:hover { color: #fff; text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <h2 class="auth-title mb-4">CREATE <span>ACCOUNT.</span></h2>
            
            <div class="auth-card"> 
                <h5 class="text-white text-center mb-4" style="letter-spacing: 2px; font-size: 0.9rem;">SIGN UP</h5>
                
                <form action="proses_daftar.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Your full name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Choose username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Role Access</label>
                        <select name="role" class="form-control" required>
                            <option value="" disabled selected>Select Role</option>
                            <option value="user">Student (User)</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>

                    <button type="submit" name="daftar" class="btn btn-cyan mb-3">Create My Account</button>
                </form>
                
                <div class="text-center mt-3">
                    <p class="small text-white-50 mb-0">Sudah punya akun? <a href="index.php?hal=login" class="link-auth">Login disini</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>