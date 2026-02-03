<?php
include 'config.php';
cekLogin('PATIENT');

$my_id = $_SESSION['user']['id'];
// Ambil data user login untuk sidebar
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$my_id'");
$u = mysqli_fetch_assoc($user_query);

// Ambil semua data dokter yang memiliki jadwal
$doctors = mysqli_query($conn, "SELECT name, specialization, work_days, start_time, end_time 
                                FROM users 
                                WHERE role='DOCTOR' 
                                ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Dokter | MADEQUEUE</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        /* Mode Terang (Default) */
        --bg-body: #e0f2fe; 
        --bg-sidebar: #ffffff;
        --bg-card: #ffffff;
        --text-main: #0c4a6e;
        --text-sub: #64748b;
        --p-blue: #0ea5e9;
        --p-blue-soft: #bae6fd;
        --border-color: rgba(14, 165, 233, 0.1);
        --shadow: 0 10px 25px -5px rgba(14, 165, 233, 0.15);
    }

    /* Class untuk Dark Mode */
    body.dark-mode {
        --bg-body: #082f49; 
        --bg-sidebar: #0c4a6e;
        --bg-card: #0f172a;
        --text-main: #f0f9ff;
        --text-sub: #94a3b8;
        --p-blue: #38bdf8;
        --p-blue-soft: rgba(56, 189, 248, 0.1);
        --border-color: rgba(255, 255, 255, 0.1);
        --shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    body { 
        margin: 0; 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        background: var(--bg-body); 
        display: flex; 
        height: 100vh; 
        transition: all 0.4s ease;
        color: var(--text-main);
    }

    /* Sidebar - Samakan dengan patient.php */
    .sidebar { 
        width: 270px; 
        background: var(--bg-sidebar); 
        padding: 35px 20px; 
        display: flex; 
        flex-direction: column; 
        border-right: 1px solid var(--border-color);
        transition: all 0.4s ease;
    }

    .brand { 
        font-size: 1.6rem; 
        font-weight: 800; 
        color: var(--p-blue); 
        margin-bottom: 30px; 
        display: flex; 
        align-items: center; 
        gap: 10px;
        letter-spacing: -1px;
    }

    .theme-toggle {
        background: var(--p-blue-soft);
        border: none;
        padding: 10px;
        border-radius: 12px;
        cursor: pointer;
        color: var(--p-blue);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: 0.3s;
    }

    .sb-profile { 
        padding: 15px; 
        background: var(--p-blue-soft); 
        border-radius: 20px; 
        margin-bottom: 25px; 
        display: flex; 
        align-items: center; 
        gap: 12px;
    }

    .sb-img { width: 45px; height: 45px; border-radius: 12px; object-fit: cover; border: 2px solid #fff; }

    .nav-link { 
        padding: 12px 15px; 
        text-decoration: none; 
        color: var(--text-sub); 
        border-radius: 14px; 
        display: flex; 
        align-items: center; 
        gap: 12px; 
        transition: 0.3s; 
        margin-bottom: 5px;
        font-weight: 500;
    }

    .nav-link.active { 
        background: var(--p-blue); 
        color: white; 
        box-shadow: 0 8px 15px rgba(14, 165, 233, 0.3);
    }

    .nav-link:hover:not(.active) { background: var(--p-blue-soft); color: var(--p-blue); transform: translateX(5px); }

    /* Main Area */
    .main { flex: 1; overflow-y: auto; padding: 40px; }

    .schedule-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); 
        gap: 25px; 
        margin-top: 25px; 
    }

    /* Card Jadwal - Dibuat lebih Cantik */
    .schedule-card { 
        background: var(--bg-card); 
        border-radius: 28px; 
        padding: 25px; 
        border: 1px solid var(--border-color); 
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        display: flex; 
        flex-direction: column; 
        gap: 18px;
        box-shadow: var(--shadow);
    }

    .schedule-card:hover { 
        transform: translateY(-10px); 
        box-shadow: 0 20px 30px rgba(14, 165, 233, 0.2); 
    }
    
    .doc-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .doc-info h3 { margin: 0; color: var(--text-main); font-size: 1.2rem; font-weight: 800; }
    .doc-info span { 
        color: var(--p-blue); 
        font-size: 0.85rem; 
        font-weight: 700; 
        text-transform: uppercase; 
        letter-spacing: 1px;
    }
    
    /* Box Waktu */
    .time-box { 
        background: var(--bg-body); 
        padding: 15px; 
        border-radius: 18px; 
        display: flex; 
        align-items: center; 
        gap: 12px; 
        border: 1px solid var(--border-color);
    }

    .day-label { font-size: 0.95rem; font-weight: 800; color: var(--text-main); }
    .hour-label { font-size: 0.9rem; color: var(--text-sub); font-weight: 500; }
    
    /* Tombol Booking */
    .btn-book { 
        background: var(--p-blue); 
        color: white; 
        border: none; 
        padding: 14px; 
        border-radius: 16px; 
        text-decoration: none; 
        text-align: center; 
        font-size: 0.95rem; 
        font-weight: 700; 
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
    }

    .btn-book:hover { 
        background: var(--p-blue-hover, #0284c7); 
        box-shadow: 0 6px 20px rgba(14, 165, 233, 0.4);
    }
</style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">MADEQUEUE.</div>
    
    <div class="sb-profile">
        <img src="uploads/<?= $u['profile_pic'] ?? 'default.png' ?>" class="sb-img" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['name']) ?>&background=14b8a6&color=fff'">
        <div style="overflow: hidden;">
            <div style="font-weight: 700; font-size: 0.9rem; color: var(--p-dark); white-space: nowrap; text-overflow: ellipsis;"><?= $u['name'] ?></div>
            <div style="font-size: 0.75rem; color: var(--p-slate);">Pasien</div>
        </div>
    </div>

    <nav style="flex: 1;">
        <a href="patient.php" class="nav-link">
            <i data-lucide="layout-dashboard"></i> Dashboard
        </a>
        <a href="schedule.php" class="nav-link active">
            <i data-lucide="calendar"></i> Jadwal Dokter
        </a>
        <a href="profile.php" class="nav-link"><i data-lucide="user"></i> Profil Saya </a>
        <a href="help.php" class="nav-link">
            <i data-lucide="message-circle"></i> Bantuan
        </a>
        <a href="health_education.php" class="nav-link"> <i data-lucide="bot"></i> Tanya AI Kesehatan </a>
    </nav>

    <div style="border-top: 1px solid #f1f5f9; padding-top: 20px;">
        <a href="logout.php" class="nav-link" style="color: #ef4444;">
            <i data-lucide="log-out"></i> Keluar
        </a>
    </div>
</aside>

<main class="main">
    <div style="margin-bottom: 30px;">
        <h2 style="margin: 0; color: var(--p-dark);">Jadwal Praktik Dokter</h2>
        <p style="color: var(--p-slate);">Lihat ketersediaan dokter sebelum melakukan pendaftaran.</p>
    </div>

    <div class="schedule-grid">
        <?php while($d = mysqli_fetch_assoc($doctors)): ?>
        <div class="schedule-card">
            <div class="doc-info">
                <h3>Dr. <?= htmlspecialchars($d['name']) ?></h3>
                <span><?= htmlspecialchars($d['specialization']) ?></span>
            </div>
            
            <div class="time-box">
                <i data-lucide="calendar-days" style="color: var(--p-teal); width: 20px;"></i>
                <div>
                    <div class="day-label"><?= $d['work_days'] ?: 'Belum ada jadwal' ?></div>
                    <div class="hour-label">
                        <?= $d['start_time'] ? date('H:i', strtotime($d['start_time'])) : '--' ?> - 
                        <?= $d['end_time'] ? date('H:i', strtotime($d['end_time'])) : '--' ?> WIB
                    </div>
                </div>
            </div>

            <a href="patient.php" class="btn-book">Daftar Sekarang</a>
        </div>
        <?php endwhile; ?>
    </div>
</main>

<script>lucide.createIcons();</script>
</body>
</html>