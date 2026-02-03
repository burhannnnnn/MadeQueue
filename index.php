<?php
include 'config.php';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    // Query khusus mencari role PATIENT
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password' AND role='PATIENT'");
    
    if ($user = mysqli_fetch_assoc($result)) {
        $_SESSION['user'] = $user;
        header('Location: patient.php');
        exit();
    } else {
        $error = "Email/Sandi salah atau Anda belum terdaftar sebagai pasien.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pasien | MADEQUEUE</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-blue: #0ea5e9; /* Biru MADE */
            --dark-black: #000000;   /* Hitam QUEUE */
            --slate-gray: #64748b;   
            --light-bg: #f8fafc;     
            --glass: rgba(255, 255, 255, 0.98);
        }

        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            margin: 0; padding: 0;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh;
            background: var(--light-bg);
            position: relative;
            overflow: hidden;
        }

        /* Pola background medis halus */
        .bg-grid {
            position: absolute; width: 100%; height: 100%;
            background-image: radial-gradient(var(--slate-gray) 0.5px, transparent 0.5px);
            background-size: 20px 20px;
            opacity: 0.1;
            z-index: -1;
        }

        .login-container {
            width: 100%; max-width: 420px; padding: 20px;
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass-card {
            background: var(--glass);
            border: 1px solid #e2e8f0;
            padding: 3.5rem 2.5rem;
            border-radius: 2.5rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .logo-wrapper {
            margin-bottom: 1.5rem;
            display: flex; justify-content: center;
        }

        .logo-circle {
            width: 85px; height: 85px;
            background: white;
            border: 1px solid #f1f5f9;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }

        .logo-circle img { width: 65%; height: auto; }

        /* Style Nama Brand */
        .brand { font-size: 2rem; font-weight: 800; margin: 0; letter-spacing: -1.5px; }
        .brand .made { color: var(--primary-blue); }
        .brand .queue { color: var(--dark-black); }
        
        .tagline { 
            font-size: 0.75rem; 
            color: var(--slate-gray); 
            font-weight: 700; 
            text-transform: uppercase; 
            letter-spacing: 3px; 
            margin-bottom: 2.5rem; 
            display: block; 
        }

        .form-group { text-align: left; margin-bottom: 1.5rem; }
        .form-group label {
            font-size: 0.85rem; font-weight: 700; color: #334155;
            margin-left: 0.5rem; margin-bottom: 0.6rem; display: block;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%);
            color: #cbd5e1; transition: 0.3s;
        }

        .input-wrapper input {
            width: 100%; padding: 1rem 1rem 1rem 3.5rem;
            background: #ffffff; border: 2px solid #f1f5f9;
            border-radius: 1.25rem; font-size: 1rem; color: #1e293b;
            transition: all 0.3s ease;
        }

        /* Input Fokus Warna Biru */
        .input-wrapper input:focus {
            outline: none; 
            border-color: var(--primary-blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        }

        .input-wrapper input:focus + i { color: var(--primary-blue); }

        .btn-login {
            width: 100%; padding: 1.1rem; background: var(--primary-blue);
            color: white; border: none; border-radius: 1.25rem;
            font-size: 1rem; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 0.8rem;
            transition: 0.3s; margin-top: 1rem;
        }

        .btn-login:hover {
            background: var(--accent-blue);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(14, 165, 233, 0.3);
        }

        .error-card {
            background: #fff1f2; color: #991b1b; padding: 0.9rem;
            border-radius: 1rem; font-size: 0.85rem; font-weight: 600;
            margin-bottom: 1.5rem; border: 1px solid #fee2e2;
            display: flex; align-items: center; gap: 0.6rem; justify-content: center;
        }

        .footer { margin-top: 2.5rem; border-top: 1px solid #f1f5f9; padding-top: 1.5rem; }
        .footer p { font-size: 0.9rem; color: var(--slate-gray); margin-bottom: 1rem; }
        .footer a { color: var(--primary-blue); text-decoration: none; font-weight: 700; }
        
        .staf-link {
            display: inline-flex; align-items: center; gap: 0.5rem;
            font-size: 0.8rem; color: #94a3b8; text-decoration: none;
            margin-top: 15px; transition: 0.3s;
        }
        .staf-link:hover { color: var(--primary-blue); }
    </style>
</head>
<body>

    <div class="bg-grid"></div>

    <div class="login-container">
        <div class="glass-card">
            <div class="logo-wrapper">
                <div class="logo-circle">
                    <img src="logo.png" alt="Logo">
                </div>
            </div>
            
            <h1 class="brand"><span class="made">MADE</span><span class="queue">QUEUE</span></h1>
            <span class="tagline">Portal Pasien</span>

            <?php if(isset($error)): ?>
                <div class="error-card">
                    <i data-lucide="alert-circle" size="18"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>Email Pasien</label>
                    <div class="input-wrapper">
                        <i data-lucide="mail"></i>
                        <input type="email" name="email" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kata Sandi</label>
                    <div class="input-wrapper">
                        <i data-lucide="lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" name="login" class="btn-login">
                    Masuk <i data-lucide="arrow-right" size="18"></i>
                </button>
            </form>

            <div class="footer">
                <p>Belum punya akun? <a href="register.php">Daftar Sekarang</a></p>
                <a href="staf.php" class="staf-link">
                    <i data-lucide="user-cog" size="14"></i> Login Staf/Dokter
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>