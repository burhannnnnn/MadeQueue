<?php
include 'config.php';
cekLogin('ADMIN');

$my_id = $_SESSION['user']['id'];

// --- LOGIKA CRUD USER (Tetap) ---
// --- LOGIKA CRUD USER ---
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    if ($id != $my_id) {
        mysqli_query($conn, "DELETE FROM appointments WHERE patient_id=$id OR doctor_id=$id");
        mysqli_query($conn, "DELETE FROM users WHERE id=$id");
        header("Location: admin.php?pesan=dihapus");
    }
    exit();
}

// LOGIKA TAMBAH USER
if (isset($_POST['tambah_user'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password']; 
    $role = $_POST['role'];
    $spec = mysqli_real_escape_string($conn, $_POST['specialization']);
    
    $start = ($role == 'DOCTOR') ? $_POST['start_time'] : NULL;
    $end = ($role == 'DOCTOR') ? $_POST['end_time'] : NULL;
    $work_days = ($role == 'DOCTOR' && isset($_POST['work_days'])) ? implode(', ', $_POST['work_days']) : NULL;
    
    $query = "INSERT INTO users (name, email, password, role, specialization, start_time, end_time, work_days) 
              VALUES ('$name', '$email', '$password', '$role', '$spec', '$start', '$end', '$work_days')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: admin.php?pesan=berhasil");
    }
    exit();
} // <-- KURUNG TUTUP TAMBAH USER HARUS DI SINI

// LOGIKA UPDATE USER (Pindahkan ke luar agar berdiri sendiri)
if (isset($_POST['update_user'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = $_POST['role'];
    
    $spec = ($role == 'DOCTOR') ? mysqli_real_escape_string($conn, $_POST['specialization']) : NULL;
    $start = ($role == 'DOCTOR' && !empty($_POST['start_time'])) ? $_POST['start_time'] : NULL;
    $end = ($role == 'DOCTOR' && !empty($_POST['end_time'])) ? $_POST['end_time'] : NULL;
    $work_days = ($role == 'DOCTOR' && isset($_POST['work_days'])) ? implode(', ', $_POST['work_days']) : NULL;

    $query = "UPDATE users SET 
                name = '$name', 
                email = '$email', 
                role = '$role', 
                specialization = " . ($spec ? "'$spec'" : "NULL") . ", 
                start_time = " . ($start ? "'$start'" : "NULL") . ", 
                end_time = " . ($end ? "'$end'" : "NULL") . ", 
                work_days = " . ($work_days ? "'$work_days'" : "NULL");

    if (!empty($_POST['password'])) {
        $pass = $_POST['password'];
        $query .= ", password = '$pass'";
    }

    $query .= " WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='admin.php?tab=user';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
    exit();
}


// --- LOGIKA CHAT PRIVAT ---
$active_patient = isset($_GET['patient_id']) ? mysqli_real_escape_string($conn, $_GET['patient_id']) : null;

if ($active_patient) {
    mysqli_query($conn, "UPDATE chats SET is_read = 1 
                         WHERE sender_id = '$active_patient' AND receiver_id = '$my_id' AND is_read = 0");
}

if (isset($_POST['send_chat'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    $to_id = mysqli_real_escape_string($conn, $_POST['receiver_id']);
    
    if(!empty($msg) && !empty($to_id)) {
        mysqli_query($conn, "INSERT INTO chats (sender_id, receiver_id, message, is_read) VALUES ('$my_id', '$to_id', '$msg', 0)");
    }
    header("Location: admin.php?tab=chat&patient_id=" . $to_id); 
    exit();
}

// Data Pendukung
$users = mysqli_query($conn, "SELECT * FROM users ORDER BY role ASC, name ASC");

$rekap = mysqli_query($conn, "SELECT a.*, p.name as patient_name, d.name as doctor_name 
                              FROM appointments a 
                              JOIN users p ON a.patient_id = p.id 
                              JOIN users d ON a.doctor_id = d.id 
                              WHERE a.status = 'COMPLETED' 
                              ORDER BY a.date DESC");

// --- LOGIKA DAFTAR CHAT ---
$contact_list = mysqli_query($conn, "
    SELECT u.id, u.name, u.image, u.role,
    (SELECT COUNT(*) FROM chats WHERE sender_id = u.id AND receiver_id = '$my_id' AND is_read = 0) as unread 
    FROM users u 
    WHERE u.id != '$my_id' 
    ORDER BY unread DESC, role ASC, name ASC");

$chats = null;
if ($active_patient) {
    $chats = mysqli_query($conn, "SELECT c.*, u.name as sender_name, u.image as sender_image 
                                  FROM chats c 
                                  JOIN users u ON c.sender_id = u.id 
                                  WHERE (sender_id = '$my_id' AND receiver_id = '$active_patient') 
                                     OR (sender_id = '$active_patient' AND receiver_id = '$my_id') 
                                  ORDER BY c.created_at ASC");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | MADEQUEUE</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style-admin.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --bg-biru: #e0f2fe;
            --biru-utama: #0ea5e9;
            --biru-gelap: #0c4a6e;
            --accent: #0ea5e9;
            --wa-hijau: #22c55e;
        }

        body { background-color: var(--bg-biru); }

        /* --- STYLE JADWAL DOKTER --- */
        #doctor_fields {
            background: #f8fafc;
            padding: 20px;
            border-radius: 15px;
            margin-top: 15px;
            border: 1px solid #e2e8f0;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .schedule-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--biru-gelap);
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
        }

        .days-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .day-item { position: relative; }

        .day-item input[type="checkbox"] {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0; width: 0;
        }

        .day-name {
            display: inline-block;
            padding: 8px 14px;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            font-size: 0.8rem;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
        }

        .day-item input[type="checkbox"]:checked + .day-name {
            background: var(--biru-utama);
            color: #fff;
            border-color: var(--biru-utama);
            box-shadow: 0 4px 6px -1px rgba(14, 165, 233, 0.4);
        }

        .time-picker-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .time-group label {
            font-size: 0.7rem;
            color: #64748b;
            margin-bottom: 5px;
            display: block;
        }

        .time-group input[type="time"] {
            border: 1px solid #cbd5e1;
            padding: 8px;
            border-radius: 8px;
            font-family: inherit;
        }

        /* --- PERBAIKAN LAYOUT CHAT (MENGATASI OVERFLOW) --- */
        .chat-layout { 
            display: grid; 
            grid-template-columns: 320px 1fr; 
            height: 700px; 
            background: rgba(255, 255, 255, 0.7); 
            backdrop-filter: blur(15px); 
            border-radius: 20px; 
            overflow: hidden; 
            box-shadow: 0 10px 30px rgba(12, 74, 110, 0.1); 
            border: 1px solid rgba(255, 255, 255, 0.5); 
        }

        .chat-sidebar { 
            background: rgba(248, 250, 252, 0.8); 
            border-right: 1px solid #e2e8f0; 
            overflow-y: auto; 
        }

        .chat-main { 
            display: flex; 
            flex-direction: column; 
            height: 100%; /* Kunci tinggi agar tidak memanjang kebawah */
            background-color: #e5ddd5; 
            background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); 
            background-blend-mode: overlay; 
        }

        .chat-box { 
            flex: 1; /* Biarkan area ini mengambil ruang sisa */
            padding: 25px; 
            overflow-y: auto; /* Scroll hanya di sini */
            display: flex; 
            flex-direction: column; 
            gap: 10px; 
        }

        .chat-footer {
            padding: 15px 25px; 
            background: #fff; 
            border-top: 1px solid #e2e8f0;
            flex-shrink: 0; /* Cegah footer terdorong/mengecil */
        }

        .patient-item { padding: 15px 20px; display: flex; align-items: center; gap: 15px; cursor: pointer; border-bottom: 1px solid rgba(226, 232, 240, 0.5); transition: 0.3s; text-decoration: none; color: inherit; }
        .patient-item.active { background: #fff; border-left: 5px solid var(--biru-utama); }
        .unread-badge { background-color: var(--wa-hijau); color: white; font-size: 0.7rem; padding: 2px 6px; border-radius: 10px; min-width: 18px; text-align: center; }
        .chat-header { padding: 15px 25px; background: #fff; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; gap: 12px; font-weight: 700; flex-shrink: 0; }
        .chat-bubble { max-width: 70%; padding: 10px 15px; border-radius: 15px; font-size: 0.92rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .chat-me { align-self: flex-end; background: #dcf8c6; border-bottom-right-radius: 2px; }
        .chat-other { align-self: flex-start; background: #ffffff; border-bottom-left-radius: 2px; }
        .avatar-circle { width: 45px; height: 45px; border-radius: 50%; overflow: hidden; background: var(--biru-utama); display: flex; align-items: center; justify-content: center; border: 2px solid #fff; flex-shrink: 0; }
        .avatar-circle img { width: 100%; height: 100%; object-fit: cover; }
    </style>
</head>
<body style="overflow-y:auto; min-height:100vh;">
    <div style="display:flex; min-height:100vh; overflow-y:auto; width:100%;">
        <nav class="sidebar">

        <div class="sidebar-brand">MADE<span>QUEUE</span></div>
        <div class="sidebar-menu">
            <div class="menu-link active" onclick="showTab('tab-user', this)">
                <i data-lucide="users"></i> Manajemen User
            </div>
            <div class="menu-link" onclick="showTab('tab-rekap', this)">
                <i data-lucide="file-text"></i> Rekap Medis
            </div>
            <div class="menu-link" onclick="showTab('tab-chat', this)">
                <i data-lucide="message-square"></i> Live Chat
            </div>
        </div>
        <div style="padding: 30px; margin-top: auto;">
            <a href="logout.php" class="btn" style="color: #ef4444; text-decoration: none; display: flex; align-items: center; gap: 8px; font-weight: 600;">
                <i data-lucide="log-out"></i> Keluar
            </a>
        </div>
    </nav>

    <div class="main-wrapper">
        <header class="header">
            <h2 style="font-weight: 700; font-size: 1.25rem;">Administrator System</h2>
            <div style="text-align: right;">
                <div style="font-size: 0.8rem; color: #64748b;"><?= date('l, d F Y') ?></div>
                <div style="font-size: 0.9rem;">Aktif: <b style="color: var(--accent);"><?= $_SESSION['user']['name'] ?></b></div>
            </div>
        </header>
<div class="content" style="overflow-y:auto; min-height:100vh;">

            <div id="tab-user" class="tab-content active">
                <div style="display: grid; grid-template-columns: 350px 1fr; gap: 30px;">
                    <div class="card">
                        <h3 style="margin-top:0; margin-bottom: 20px;">Tambah Akun Baru</h3>
                        <form method="POST">
                            <label style="font-size: 0.8rem; font-weight: 600;">Nama Lengkap</label>
                            <input type="text" name="name" required placeholder="Contoh: Dr. Budi">
                            
                            <label style="font-size: 0.8rem; font-weight: 600;">Email Login</label>
                            <input type="email" name="email" required placeholder="email@klinik.com">
                            
                            <label style="font-size: 0.8rem; font-weight: 600;">Password</label>
                            <input type="password" name="password" required>
                            
                            <label style="font-size: 0.8rem; font-weight: 600;">Hak Akses / Role</label>
                            <select name="role" id="roleSelect" onchange="toggleDoctorFields()">
                                <option value="PATIENT">PASIEN</option>
                                <option value="DOCTOR">DOKTER</option>
                                <option value="ADMIN">ADMIN</option>
                            </select>

                            <div id="doctor_fields" style="display: none;">
                                <div class="schedule-label"><i data-lucide="stethoscope" style="width:14px;"></i> Informasi Medis</div>
                                <label style="font-size: 0.8rem; font-weight: 600;">Spesialisasi</label>
                                <input type="text" name="specialization" placeholder="Misal: Spesialis Anak">

                                <div class="schedule-label" style="margin-top: 15px;"><i data-lucide="calendar" style="width:14px;"></i> Pilih Hari Praktek</div>
                                <div class="days-grid">
                                    <?php 
                                    $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']; 
                                    foreach($days as $index => $d): ?>
                                        <div class="day-item">
                                            <input type="checkbox" name="work_days[]" value="<?= $d ?>" id="day-<?= $index ?>">
                                            <label for="day-<?= $index ?>" class="day-name"><?= $d ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="schedule-label"><i data-lucide="clock" style="width:14px;"></i> Jam Operasional</div>
                                <div class="time-picker-row">
                                    <div class="time-group">
                                        <label>Jam Mulai</label>
                                        <input type="time" name="start_time" style="width:100%;">
                                    </div>
                                    <div class="time-group">
                                        <label>Jam Selesai</label>
                                        <input type="time" name="end_time" style="width:100%;">
                                    </div>
                                </div>
                            </div>

                            <button type="submit" name="tambah_user" class="btn btn-primary" style="width:100%; margin-top:20px;">Buat Akun Sekarang</button>
                        </form>
                    </div>

                    <div class="card">
    <h3 style="margin-top:0; padding-top: 25px; position: sticky; top: 0; background: white; z-index: 11;">
        Daftar Pengguna Sistem
    </h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Identitas</th>
                                    <th>Role & Jadwal</th>
                                    <th style="text-align: right;">Aksi</th>
                                </tr>
                            </thead>
                           <tbody>
    <?php mysqli_data_seek($users, 0); while($u = mysqli_fetch_assoc($users)): ?>
    <tr>
        <td>
            <div style="font-weight: 600;"><?= $u['name'] ?></div>
            <div style="font-size: 0.75rem; color: #94a3b8;"><?= $u['email'] ?></div>
        </td>
        <td>
            <?php if($u['role'] == 'DOCTOR'): ?>
                <span style="background:#e0f2fe; color:#0369a1; padding:2px 8px; border-radius:10px; font-size:10px; font-weight:700;">DOKTER</span>
                <div style="font-size: 11px; color: var(--biru-gelap); font-weight: 600; margin-top: 5px;">
                    <?= $u['specialization'] ?>
                </div>
                <div style="font-size: 10px; color: #64748b; margin-top: 4px; display: flex; flex-direction: column; gap: 2px;">
                    <div style="display: flex; align-items: center; gap: 4px;">
                        <i data-lucide="calendar" style="width: 10px;"></i> 
                        <?= $u['work_days'] ?: '-' ?>
                    </div>
                    <div style="display: flex; align-items: center; gap: 4px;">
                        <i data-lucide="clock" style="width: 10px;"></i> 
                        <?= ($u['start_time'] && $u['end_time']) ? substr($u['start_time'],0,5) . " - " . substr($u['end_time'],0,5) : '-' ?>
                    </div>
                </div>
            <?php else: ?>
                <span style="background:#f1f5f9; color:#475569; padding:2px 8px; border-radius:10px; font-size:10px; font-weight:700;"><?= $u['role'] ?></span>
            <?php endif; ?>
        </td>
       <td style="text-align: right; display: flex; justify-content: flex-end; gap: 10px;">
    <a href="javascript:void(0)" 
       onclick="editUser(<?= htmlspecialchars(json_encode($u)) ?>)" 
       style="color: var(--biru-utama);">
        <i data-lucide="edit-3" style="width: 18px;"></i>
    </a>
    
    <a href="admin.php?hapus=<?= $u['id'] ?>" onclick="return confirm('Hapus user ini?')" style="color:#f87171;">
        <i data-lucide="trash-2" style="width: 18px;"></i>
    </a>
</td>
<div id="modalEdit" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center; overflow-y: auto; padding: 20px;">
    <div class="card" style="width: 450px; background:#fff;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="margin:0;">Edit Data Pengguna</h3>
            <button onclick="closeModal()" style="border:none; background:none; cursor:pointer;"><i data-lucide="x"></i></button>
        </div>
        <form method="POST">
            <input type="hidden" name="id" id="edit_id">
            
            <label style="font-size: 0.8rem; font-weight: 600;">Nama Lengkap</label>
            <input type="text" name="name" id="edit_name" required>
            
            <label style="font-size: 0.8rem; font-weight: 600;">Email Login</label>
            <input type="email" name="email" id="edit_email" required>
            
            <label style="font-size: 0.8rem; font-weight: 600;">Password (Kosongkan jika tidak diubah)</label>
            <input type="password" name="password">
            
            <label style="font-size: 0.8rem; font-weight: 600;">Role</label>
            <select name="role" id="edit_role" onchange="toggleEditDoctorFields()">
                <option value="PATIENT">PASIEN</option>
                <option value="DOCTOR">DOKTER</option>
                <option value="ADMIN">ADMIN</option>
            </select>

            <div id="edit_doctor_fields" style="display: none;">
                <div class="schedule-label" style="margin-top:15px;"><i data-lucide="stethoscope" style="width:14px;"></i> Informasi Medis</div>
                <input type="text" name="specialization" id="edit_spec" placeholder="Spesialisasi">

                <div class="schedule-label" style="margin-top: 15px;"><i data-lucide="calendar" style="width:14px;"></i> Hari Praktek</div>
                <div class="days-grid">
                    <?php foreach($days as $index => $d): ?>
                        <div class="day-item">
                            <input type="checkbox" name="work_days[]" value="<?= $d ?>" class="edit_days" id="edit-day-<?= $index ?>">
                            <label for="edit-day-<?= $index ?>" class="day-name"><?= $d ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="time-picker-row">
                    <div class="time-group">
                        <label>Jam Mulai</label>
                        <input type="time" name="start_time" id="edit_start" style="width:100%;">
                    </div>
                    <div class="time-group">
                        <label>Jam Selesai</label>
                        <input type="time" name="end_time" id="edit_end" style="width:100%;">
                    </div>
                </div>
            </div>

            <button type="submit" name="update_user" class="btn btn-primary" style="width:100%; margin-top:20px;">Simpan Perubahan</button>
        </form>
    </div>
</div>
    </tr>
    <?php endwhile; ?>
</tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div id="tab-rekap" class="tab-content">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0;">Arsip Pemeriksaan Pasien</h3>
            <a href="cetak_pdf.php?all=true" target="_blank" class="btn" style="background: #ef4444; color: white; font-size: 0.8rem; display: flex; align-items: center; gap: 8px;">
                <i data-lucide="file-text" style="width: 16px;"></i> Cetak Semua Rekap
            </a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Diagnosa</th>
                    <th style="text-align: center;">Status</th>
                    <th style="text-align: center;">Opsi</th> </tr>
            </thead>
            <tbody>
                <?php while($r = mysqli_fetch_assoc($rekap)): ?>
                <tr>
                    <td><b><?= date('d M Y', strtotime($r['date'])) ?></b></td>
                    <td><?= $r['patient_name'] ?></td>
                    <td><?= $r['doctor_name'] ?></td>
                    <td><i><?= $r['diagnosis'] ?></i></td>
                    <td style="text-align: center;"><span style="color: #166534; font-weight: bold; font-size: 11px;">✓ SELESAI</span></td>
                    <td style="text-align: center;">
                        <a href="cetak_pdf.php?id=<?= $r['id'] ?>" target="_blank" title="Cetak PDF" style="color: #ef4444; transition: 0.3s;">
                            <i data-lucide="printer" style="width: 20px;"></i>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>


           <div id="tab-chat" class="tab-content" style="padding: 0; min-height: 800px; display:flex; flex-direction:column;">

    <div class="chat-layout" style="
  display: grid; 
  grid-template-columns: 320px 1fr; 
  flex:1; 
  min-height: 500px;
  max-height: calc(100vh - 180px);  /* 🔒 KUNCI TINGGI */
  overflow: hidden;
  ...">

        <div class="chat-sidebar" style="display: flex; flex-direction: column; height: 100%; border-right: 1px solid #e2e8f0; background: #fff;">
            <div style="padding: 20px; flex-shrink: 0; border-bottom: 1px solid #e2e8f0;">
                <h3 style="margin:0; color: #1e293b; font-size: 1.1rem;">Kontak Sistem</h3>
                <p style="font-size: 0.7rem; color: #64748b; margin: 5px 0 0 0;">Pilih kontak untuk membalas</p>
            </div>
            
            <div style="flex: 1; overflow-y: scroll; background: #fff;">
                <?php mysqli_data_seek($contact_list, 0); ?>
                <?php while($p = mysqli_fetch_assoc($contact_list)): ?>
                    <a href="admin.php?tab=chat&patient_id=<?= $p['id'] ?>" class="patient-item <?= ($active_patient == $p['id']) ? 'active' : '' ?>" style="display: flex; align-items: center; padding: 15px; gap: 12px; border-bottom: 1px solid #f8fafc; text-decoration: none; color: inherit; transition: 0.2s;">
                        <div class="avatar-circle" style="flex-shrink: 0; width: 40px; height: 40px; border-radius: 50%; background: #0ea5e9; display: flex; align-items: center; justify-content: center; color: #fff;">
                            <?php if(!empty($p['image'])): ?>
                                <img src="uploads/<?= $p['image'] ?>" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                                <i data-lucide="user" style="width: 20px;"></i>
                            <?php endif; ?>
                        </div>
                        <div style="flex: 1; min-width: 0;">
                            <div style="font-weight: 700; font-size: 0.9rem; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?= $p['name'] ?></div>
                            <span style="font-size: 0.65rem; padding: 1px 6px; border-radius: 4px; background: #f1f5f9; color: #475569; font-weight: 600;">
                                <?= $p['role'] ?>
                            </span>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="chat-main" style="
  display: flex; 
  flex-direction: column; 
  flex:1;
  min-height: 0;              /* 🔥 BARIS PALING PENTING */
  overflow: hidden;
  ...">

            <?php if($active_patient): 
                $res_active = mysqli_query($conn, "SELECT name, role FROM users WHERE id = '$active_patient'");
                $active_data = mysqli_fetch_assoc($res_active);
            ?>
                <div style="padding: 15px 20px; background: #fff; border-bottom: 1px solid #e2e8f0; flex-shrink: 0; display: flex; align-items: center; gap: 10px;">
                    <div style="width: 10px; height: 10px; background: #22c55e; border-radius: 50%;"></div>
                    <span style="font-weight: 700; color: #1e293b;"><?= $active_data['name'] ?></span>
                </div>

               <div id="chatBox" style="
  flex: 1; 
  min-height: 0;              /* 🔥 WAJIB */
  overflow-y: auto;           /* 🔥 SCROLL KHUSUS CHAT */
  padding: 25px; 
  display: flex; 
  flex-direction: column; 
  gap: 12px;
  ...">


                    <?php if($chats): while($c = mysqli_fetch_assoc($chats)): $isMe = ($c['sender_id'] == $my_id); ?>
                        <div style="display: flex; flex-direction: column; <?= $isMe ? 'align-items: flex-end;' : 'align-items: flex-start;' ?>">
                            <div style="max-width: 75%; padding: 12px 16px; border-radius: 12px; font-size: 0.95rem; box-shadow: 0 1px 2px rgba(0,0,0,0.1); 
                                <?= $isMe ? 'background: #dcf8c6; border-bottom-right-radius: 2px;' : 'background: #fff; border-bottom-left-radius: 2px;' ?>">
                                <div style="word-wrap: break-word;"><?= htmlspecialchars($c['message']) ?></div>
                                <div style="font-size: 0.65rem; color: #667781; text-align: right; margin-top: 4px;">
                                    <?= date('H:i', strtotime($c['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; endif; ?>
                </div>

                <div style="padding: 20px; background: #fff; border-top: 1px solid #e2e8f0; flex-shrink: 0;">

                    <form method="POST" style="display: flex; gap: 12px; margin: 0;">
                        <input type="hidden" name="receiver_id" value="<?= $active_patient ?>">
                        <input type="text" name="message" placeholder="Ketik pesan..." required autocomplete="off" 
                               style="flex: 1; padding: 12px 20px; border-radius: 25px; border: 1px solid #e2e8f0; background: #f8fafc; outline: none;">
                        <button type="submit" name="send_chat" style="width: 45px; height: 45px; background: #0ea5e9; color: #fff; border: none; border-radius: 50%; cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <i data-lucide="send" style="width: 18px;"></i>
                        </button>
                    </form>
                </div>

            <?php else: ?>
                <div style="flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #94a3b8; background: #f8fafc;">
                    <i data-lucide="message-square" style="width: 50px; height: 50px; opacity: 0.2; margin-bottom: 10px;"></i>
                    <p>Pilih kontak untuk mulai chat</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    // 1. Inisialisasi Icon
    lucide.createIcons();

    // 2. Fungsi Utama pindah Tab
    function showTab(tabId) {
        // Sembunyikan semua konten tab
        document.querySelectorAll('.tab-content').forEach(t => {
            t.classList.remove('active');
            t.style.display = 'none'; // Memastikan benar-benar hilang
        });
        
        // Matikan semua status active di menu
        document.querySelectorAll('.menu-link').forEach(m => m.classList.remove('active'));
        
        // Tampilkan tab yang dipilih
        const targetTab = document.getElementById(tabId);
        if(targetTab) {
            targetTab.classList.add('active');
            targetTab.style.display = 'block';
        }

        // Aktifkan menu yang sesuai (mencari link yang punya onclick ke tabId tersebut)
        const activeMenu = document.querySelector(`[onclick*="${tabId}"]`);
        if(activeMenu) activeMenu.classList.add('active');
    }

    // 3. LOGIKA OTOMATIS SAAT REFRESH / KLIK KONTAK
    window.addEventListener('DOMContentLoaded', (event) => {
        const urlParams = new URLSearchParams(window.location.search);
        const currentTab = urlParams.get('tab');
        const hasPatient = urlParams.get('patient_id');

        // Jika ada 'patient_id' ATAU tab='chat', langsung buka tab chat
        if (hasPatient || currentTab === 'chat') {
            showTab('tab-chat');
            
            // Scroll chat ke bawah
            const chatBox = document.getElementById('chatBox');
            if(chatBox) chatBox.scrollTop = chatBox.scrollHeight;
        } else {
            // Default ke manajemen user jika tidak ada parameter khusus
            showTab('tab-user'); 
        }
    });

    function editUser(user) {
    // Isi data dasar
    document.getElementById('edit_id').value = user.id;
    document.getElementById('edit_name').value = user.name;
    document.getElementById('edit_email').value = user.email;
    document.getElementById('edit_role').value = user.role;
    
    // Reset dan isi data Dokter jika ada
    const docFields = document.getElementById('edit_doctor_fields');
    if(user.role === 'DOCTOR') {
        docFields.style.display = 'block';
        document.getElementById('edit_spec').value = user.specialization || '';
        document.getElementById('edit_start').value = user.start_time || '';
        document.getElementById('edit_end').value = user.end_time || '';
        
        // Reset semua checkbox hari
        const checkboxes = document.querySelectorAll('.edit_days');
        checkboxes.forEach(cb => cb.checked = false);
        
        // Ceklis hari yang sesuai
        if(user.work_days) {
            const daysArr = user.work_days.split(', ');
            checkboxes.forEach(cb => {
                if(daysArr.includes(cb.value)) cb.checked = true;
            });
        }
    } else {
        docFields.style.display = 'none';
    }
    
    document.getElementById('modalEdit').style.display = 'flex';
}

function closeModal() {
    document.getElementById('modalEdit').style.display = 'none';
}

function toggleEditDoctorFields() {
    const role = document.getElementById('edit_role').value;
    document.getElementById('edit_doctor_fields').style.display = (role === 'DOCTOR') ? 'block' : 'none';
}

// Fungsi toggle untuk form tambah (pastikan ID roleSelect sesuai)
function toggleDoctorFields() {
    const role = document.getElementById('roleSelect').value;
    document.getElementById('doctor_fields').style.display = (role === 'DOCTOR') ? 'block' : 'none';
}

function scrollChatToBottom() {
  const chatBox = document.getElementById("chatBox");
  if (chatBox) {
    chatBox.scrollTop = chatBox.scrollHeight;
  }
}

// Panggil saat load halaman
window.addEventListener("load", scrollChatToBottom);

</script>