<?php
include 'config.php';

if (isset($_POST['login_staf'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' AND password='$password' AND role != 'PATIENT'");
    
    if ($user = mysqli_fetch_assoc($result)) {
        $_SESSION['user'] = $user;
        if ($user['role'] == 'ADMIN') header('Location: admin.php');
        else header('Location: doctor.php');
        exit();
    } else {
        $error = "Otoritas ditolak. Periksa kembali kredensial Anda.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Portal | MADEQUEUE</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-blue: #0ea5e9; 
            --accent-blue: #000000;  
            --slate-gray: #64748b;   
            --light-bg: #f1f5f9;     
            --glass: rgba(255, 255, 255, 0.95);
        }

        * { box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }

        body {
            margin: 0; padding: 0;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh;
            background: var(--light-bg);
            background-image: 
                linear-gradient(rgba(30, 41, 59, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(30, 41, 59, 0.03) 1px, transparent 1px);
            background-size: 30px 30px;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: ""; position: absolute; width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.08) 0%, transparent 70%);
            top: -150px; right: -150px; z-index: -1;
        }

        .login-container {
            width: 100%; max-width: 440px; padding: 20px;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid #e2e8f0;
            padding: 3rem 2.5rem;
            border-radius: 2rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            text-align: center;
        }

        .logo-wrapper {
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: center;
        }

        .logo-circle {
            width: 80px; height: 80px;
            background: white;
            border: 4px solid var(--light-bg);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .logo-circle img {
            width: 70%; height: auto;
            object-fit: contain;
        }

        .brand { font-size: 1.8rem; font-weight: 800; color: var(--primary-blue); margin: 0; letter-spacing: -1px; }
        .brand span { color: var(--accent-blue); }
        .tagline { font-size: 0.75rem; color: var(--slate-gray); font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 2rem; display: block; }

        .form-group { text-align: left; margin-bottom: 1.25rem; }
        
        /* 1. Label ID Medis & Kata Sandi jadi HITAM */
        .form-group label {
            font-size: 0.85rem; font-weight: 700; 
            color: #000000; 
            margin-left: 0.4rem; margin-bottom: 0.5rem; display: block;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute; left: 1.1rem; top: 50%; transform: translateY(-50%);
            color: var(--slate-gray); transition: 0.3s;
        }

        /* 2. Warna teks saat INPUT jadi HITAM */
        .input-wrapper input {
            width: 100%; padding: 0.9rem 1rem 0.9rem 3.2rem;
            background: #f8fafc; border: 1.5px solid #e2e8f0;
            border-radius: 1rem; font-size: 1rem; 
            color: #000000; 
            transition: all 0.3s ease;
        }

        .input-wrapper input:focus {
            outline: none; border-color: var(--primary-blue);
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .input-wrapper input:focus + i { color: var(--primary-blue); }

        .btn-medical {
            width: 100%; padding: 1rem; background: var(--primary-blue);
            color: white; border: none; border-radius: 1rem;
            font-size: 1rem; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 0.8rem;
            transition: 0.3s; margin-top: 1rem;
        }

        .btn-medical:hover {
            background: #0f172a;
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(30, 41, 59, 0.2);
        }

        .error-card {
            background: #fef2f2; color: #991b1b; padding: 0.8rem;
            border-radius: 0.75rem; font-size: 0.85rem; font-weight: 600;
            margin-bottom: 1.5rem; border: 1px solid #fee2e2;
            display: flex; align-items: center; gap: 0.5rem; justify-content: center;
        }

        .footer { margin-top: 2rem; border-top: 1px solid #f1f5f9; padding-top: 1.5rem; }
        .footer a {
            text-decoration: none; color: var(--slate-gray); font-size: 0.85rem;
            font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; transition: 0.2s;
        }
        .footer a:hover { color: var(--primary-blue); }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="glass-card">
            <div class="logo-wrapper">
                <div class="logo-circle">
                    <img src="logo.png" alt="Logo">
                </div>
            </div>
            
            <h1 class="brand">MADE<span>QUEUE</span></h1>
            <span class="tagline">Staff Only</span>

            <?php if(isset($error)): ?>
                <div class="error-card">
                    <i data-lucide="shield-x" size="18"></i>
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label>ID Medis / Email</label>
                    <div class="input-wrapper">
                        <i data-lucide="user-check"></i>
                        <input type="email" name="email" placeholder="staf@madequeue.com" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Kata Sandi</label>
                    <div class="input-wrapper">
                        <i data-lucide="lock"></i>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" name="login_staf" class="btn-medical">
                    Masuk Panel <i data-lucide="chevron-right" size="20"></i>
                </button>
            </form>

            <div class="footer">
                <a href="index.php">
                    <i data-lucide="arrow-left" size="16"></i> Kembali ke Login Pasien
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>