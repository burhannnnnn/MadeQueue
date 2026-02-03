<?php
include 'config.php';
cekLogin('PATIENT');
$p_id = $_SESSION['user']['id'];

// Ambil data user untuk sidebar
$u_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$p_id'");
$u = mysqli_fetch_assoc($u_query);

// --- FITUR TAMBAHAN: HITUNG NOTIFIKASI CHAT DARI ADMIN (MENGGUNAKAN TABEL CHATS) ---
// Kita menghitung pesan di mana receiver_id adalah Pasien dan sender_id adalah Admin
$unread_q = mysqli_query($conn, "SELECT COUNT(*) as total FROM chats WHERE receiver_id = '$p_id' AND is_read = 0");
$unread_data = mysqli_fetch_assoc($unread_q);
$unread_count = $unread_data['total'];
// ----------------------------------------------------------------------------------

// Logika Daftar Berobat
// Logika Daftar Berobat dengan Proteksi Jadwal
// Logika Daftar Berobat dengan Proteksi Hari & Jam Kerja
if (isset($_POST['book'])) {
    $d_id = mysqli_real_escape_string($conn, $_POST['doctor_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $time = mysqli_real_escape_string($conn, $_POST['time']); // Jam yang dipilih pasien
    $comp = mysqli_real_escape_string($conn, $_POST['complaint']);
    
    // 1. Ambil data jadwal dokter tersebut (Nama, Hari Kerja, Jam Mulai, Jam Selesai)
    $d_query = mysqli_query($conn, "SELECT name, work_days, start_time, end_time FROM users WHERE id = '$d_id'");
    $d_data = mysqli_fetch_assoc($d_query);
    
    $hari_kerja = $d_data['work_days'];
    $jam_mulai  = $d_data['start_time']; // Format di DB: 08:00:00
    $jam_selesai = $d_data['end_time'];   // Format di DB: 15:00:00

    // 2. Validasi Hari (Sudah kita buat sebelumnya)
    $day_en = date('l', strtotime($date));
    $days_map = [
        'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
    ];
    $hari_pilihan = $days_map[$day_en];

    if (strpos($hari_kerja, $hari_pilihan) === false) {
        echo "<script>
                alert('Gagal! Dr. {$d_data['name']} tidak praktik di hari $hari_pilihan. Jadwal beliau: $hari_kerja');
                window.location='patient.php';
              </script>";
        exit();
    }

    // 3. TAMBAHAN: Validasi Jam Kerja
    // Mengubah jam input dan jam kerja ke format timestamp untuk dibandingkan
    $input_time_ts = strtotime($time);
    $start_time_ts = strtotime($jam_mulai);
    $end_time_ts   = strtotime($jam_selesai);

    if ($input_time_ts < $start_time_ts || $input_time_ts > $end_time_ts) {
        $jam_mulai_f = date('H:i', $start_time_ts);
        $jam_selesai_f = date('H:i', $end_time_ts);
        echo "<script>
                alert('Gagal! Jam operasional Dr. {$d_data['name']} adalah $jam_mulai_f sampai $jam_selesai_f. Silakan pilih jam di rentang tersebut.');
                window.location='patient.php';
              </script>";
        exit();
    }

    // 4. Jika Hari dan Jam valid, lanjutkan simpan ke database
    $check_q = mysqli_query($conn, "SELECT MAX(queue_number) as last FROM appointments WHERE doctor_id = '$d_id' AND date = '$date'");
    $data_q = mysqli_fetch_assoc($check_q);
    $next_q = ($data_q['last'] ?? 0) + 1;

    $query = "INSERT INTO appointments (patient_id, doctor_id, date, time, complaint, queue_number, status) 
              VALUES ('$p_id', '$d_id', '$date', '$time', '$comp', '$next_q', 'PENDING')";
    
    if(mysqli_query($conn, $query)) {
        header("Location: patient.php?status=success&no=" . $next_q);
        exit();
    }
}
$doctors = mysqli_query($conn, "SELECT * FROM users WHERE role='DOCTOR'");
$history = mysqli_query($conn, "SELECT a.*, d.name as doctor_name, d.specialization as doc_spec 
                               FROM appointments a 
                               JOIN users d ON a.doctor_id = d.id 
                               WHERE a.patient_id = $p_id 
                               ORDER BY a.date DESC, a.time DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pasien | MADEQUEUE</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        function toggleTheme() {
            const body = document.body;
            const icon = document.getElementById('theme-icon');
            
            body.classList.toggle('dark-mode');
            
            if (body.classList.contains('dark-mode')) {
                icon.setAttribute('data-lucide', 'moon');
                localStorage.setItem('theme', 'dark');
            } else {
                icon.setAttribute('data-lucide', 'sun');
                localStorage.setItem('theme', 'light');
            }
            lucide.createIcons(); // Re-render icon
        }

        window.onload = function() {
            const savedTheme = localStorage.getItem('theme');
            if (savedTheme === 'dark') {
                document.body.classList.add('dark-mode');
                const icon = document.getElementById('theme-icon');
                if(icon) icon.setAttribute('data-lucide', 'moon');
                lucide.createIcons();
            }
        }
    </script>
   <style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

    :root {
        --bg-body: #e0f2fe;
        --bg-sidebar: #ffffff;
        --bg-card: #ffffff;
        --text-main: #0c4a6e;
        --text-sub: #64748b;
        --p-blue: #0ea5e9;
        --p-blue-soft: #bae6fd;
        --border-color: rgba(14, 165, 233, 0.1);
        --shadow: 0 10px 25px -5px rgba(14, 165, 233, 0.15);
        --glass: rgba(255, 255, 255, 0.7);
    }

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
        --glass: rgba(15, 23, 42, 0.8);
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
    }

    /* GAYA NOTIFIKASI ANGKA */
    .nav-badge {
        background: #ef4444;
        color: white;
        font-size: 0.7rem;
        padding: 2px 8px;
        border-radius: 20px;
        margin-left: auto;
        font-weight: 700;
        box-shadow: 0 2px 4px rgba(239, 68, 68, 0.3);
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

    .sb-img { width: 45px; height: 45px; border-radius: 15px; object-fit: cover; border: 2px solid #fff; }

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

    .nav-link:hover:not(.active) { background: var(--p-blue-soft); color: var(--p-blue); }

    .main { flex: 1; overflow-y: auto; padding: 40px; }

    .welcome-card { 
        background: linear-gradient(135deg, #0284c7, #0ea5e9); 
        color: white; 
        padding: 35px; 
        border-radius: 25px; 
        margin-bottom: 30px; 
        box-shadow: var(--shadow);
        position: relative;
    }

    .card-table { 
        background: var(--bg-card); 
        border-radius: 25px; 
        padding: 30px; 
        box-shadow: var(--shadow); 
        border: 1px solid var(--border-color);
    }

    .history-table { width: 100%; border-collapse: collapse; }
    .history-table th { 
        padding: 15px; 
        text-align: left; 
        color: var(--text-sub); 
        font-size: 0.75rem; 
        text-transform: uppercase; 
        border-bottom: 2px solid var(--bg-body); 
    }
    .history-table td { padding: 20px 15px; border-bottom: 1px solid var(--border-color); font-size: 0.95rem; color: var(--text-main); }

    .btn-main { 
        background: var(--p-blue); 
        color: white; 
        border: none; 
        padding: 12px 25px; 
        border-radius: 14px; 
        font-weight: 700; 
        cursor: pointer; 
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
    }

    .status-pill { padding: 6px 14px; border-radius: 100px; font-size: 0.75rem; font-weight: 700; }
    .status-menunggu { background: #fffbeb; color: #92400e; }
    .status-selesaiD { background: #f0fdf4; color: #166534; }

    .modal { 
        display: none; 
        position: fixed; 
        z-index: 1000; 
        left: 0; top: 0; width: 100%; height: 100%; 
        background: rgba(0, 0, 0, 0.3); 
        backdrop-filter: blur(8px); 
    }

    .modal-content { 
        background: var(--bg-card); 
        width: 450px; 
        margin: 80px auto; 
        padding: 35px; 
        border-radius: 30px; 
        box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        color: var(--text-main);
    }

    input, select, textarea {
        background: var(--bg-body);
        border: 1px solid var(--border-color);
        color: var(--text-main);
        padding: 12px;
        border-radius: 12px;
        width: 100%;
        box-sizing: border-box;
    }
</style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">MADEQUEUE</div>
    
    <div class="sb-profile">
        <img src="uploads/<?= $u['profile_pic'] ?: 'default.png' ?>" class="sb-img" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['name']) ?>'">
        <div style="overflow: hidden;">
            <div style="font-weight: 700; font-size: 0.9rem; color: var(--text-main); white-space: nowrap; text-overflow: ellipsis;"><?= $u['name'] ?></div>
            <div style="font-size: 0.75rem; color: var(--text-sub);">Pasien</div>
        </div>
    </div>

    <nav style="flex: 1;">
        <a href="patient.php" class="nav-link active">
            <i data-lucide="layout-dashboard"></i> Halaman Utama
        </a>
        <a href="schedule.php" class="nav-link">
            <i data-lucide="calendar"></i> Jadwal Dokter
        </a>
        <a href="profile.php" class="nav-link"> 
            <i data-lucide="user"></i> Profil Saya 
        </a>
        
        <a href="help.php" class="nav-link">
            <i data-lucide="help-circle"></i> <span>Bantuan</span>
            <?php if($unread_count > 0): ?>
                <span class="nav-badge"><?= $unread_count ?></span>
            <?php endif; ?>
        </a>

        <a href="health_education.php" class="nav-link"> <i data-lucide="bot"></i> Berita Kesehatan </a>
    </nav>

    <div style="border-top: 1px solid var(--border-color); padding-top: 20px;">
        <a href="logout.php" class="nav-link" style="color: #ef4444;">
            <i data-lucide="log-out"></i> Keluar
        </a>
    </div>
</aside>

<main class="main">
    <div class="header-flex" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <div>
            <h2 style="margin: 0; color: var(--text-main);">Halo, <?= explode(' ', $u['name'])[0] ?>!</h2>
            <p style="color: var(--text-sub); margin: 5px 0 0 0;">Riwayat dan pendaftaran pemeriksaan Anda.</p>
        </div>
        <button class="btn-main" onclick="openModal()">
            <i data-lucide="plus-circle"></i> Daftar Periksa
        </button>
    </div>

    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="welcome-card" style="background: #10b981; padding: 20px; margin-bottom: 20px;">
            <b>Pendaftaran Berhasil!</b> Nomor antrian Anda: #<?= $_GET['no'] ?>
        </div>
    <?php endif; ?>

    <div class="card-table">
        <table class="history-table">
            <thead>
                <tr>
                    <th>Antrian</th>
                    <th>Dokter</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Hasil Diagnosa</th>
                </tr>
            </thead>
            <tbody>
                <?php if(mysqli_num_rows($history) > 0): ?>
                    <?php while($h = mysqli_fetch_assoc($history)): ?>
                    <tr>
                        <td><b>#<?= $h['queue_number'] ?></b></td>
                        <td>
                            <div style="font-weight: 700;">Dr. <?= htmlspecialchars($h['doctor_name']) ?></div>
                            <div style="font-size: 0.75rem; color: var(--p-blue);"><?= $h['doc_spec'] ?></div>
                        </td>
                        <td>
                            <div><?= date('d M Y', strtotime($h['date'])) ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-sub);"><?= $h['time'] ?> WIB</div>
                        </td>
                        <td><span class="status-pill status-<?= $h['status'] ?>"><?= $h['status'] ?></span></td>
                        <td>
                            <div style="max-width: 200px; font-size: 0.85rem; color: var(--text-sub);">
                                <?= $h['diagnosis'] ?: '<i>Belum ada hasil</i>' ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" style="text-align:center; color:#94a3b8; padding:40px;">Belum ada riwayat pemeriksaan.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

<div id="bookingModal" class="modal">
    <div class="modal-content">
        <h3 style="margin-top: 0;">Form Pendaftaran</h3>
        <form method="POST">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem;">Pilih Dokter</label>
                <select name="doctor_id" required>
                    <?php mysqli_data_seek($doctors, 0); while($d = mysqli_fetch_assoc($doctors)): ?>
                        <option value="<?= $d['id'] ?>"><?= $d['name'] ?> (<?= $d['specialization'] ?>)</option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem;">Tanggal & Jam</label>
                <div style="display: flex; gap: 10px;">
                    <input type="date" name="date" required min="<?= date('Y-m-d') ?>">
                    <input type="time" name="time" required>
                </div>
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-size: 0.9rem;">Keluhan</label>
                <textarea name="complaint" rows="3" required placeholder="Apa yang Anda rasakan?"></textarea>
            </div>
            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" name="book" class="btn-main" style="flex: 1; justify-content: center;">Kirim Pendaftaran</button>
                <button type="button" onclick="closeModal()" class="btn-main" style="background: #e2e8f0; color: #64748b; box-shadow: none;">Batal</button>
            </div>
        </form>
    </div>
</div>

<script>
    lucide.createIcons();
    const modal = document.getElementById("bookingModal");
    function openModal() { modal.style.display = "block"; }
    function closeModal() { modal.style.display = "none"; }
    
    window.onclick = function(event) {
        if (event.target == modal) closeModal();
    }
</script>

</body>
</html>