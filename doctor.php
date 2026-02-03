<?php
include 'config.php';
cekLogin('DOCTOR');

$doc_id = $_SESSION['user']['id'];
$today  = date('Y-m-d');
// ================== CHAT DOCTOR ↔ ADMIN ==================
$admin_id  = 1; // ganti kalau ID admin beda
$messages  = [];

// Ambil pesan
$qMsg = mysqli_query($conn, "
  SELECT * FROM chat_messages 
  WHERE 
    (sender_id = '$doc_id' AND receiver_id = '$admin_id')
    OR
    (sender_id = '$admin_id' AND receiver_id = '$doc_id')
  ORDER BY created_at ASC
");

if ($qMsg) {
  while ($row = mysqli_fetch_assoc($qMsg)) {
    $messages[] = $row;
  }
}

// Kirim pesan
if (isset($_POST['send_chat'])) {
  $msg = trim($_POST['message']);

  if ($msg !== '') {
    $msg = mysqli_real_escape_string($conn, $msg);

    mysqli_query($conn, "
      INSERT INTO chat_messages 
(sender_id, receiver_id, sender_role, receiver_role, message, is_read, created_at)
VALUES 
('$doc_id', '$admin_id', 'doctor', 'admin', '$msg', 0, NOW())");
  }

  header("Location: doctor.php");
  exit();
}

// --- LOGIKA DATABASE ---
$sql_user = "SELECT * FROM users WHERE id = $doc_id";
$res_user = mysqli_query($conn, $sql_user);
$user_data = mysqli_fetch_assoc($res_user);

$my_work_days  = $user_data['work_days'] ?: 'Belum diatur';
$my_start_time = $user_data['start_time'] ? date('H:i', strtotime($user_data['start_time'])) : '--:--';
$my_end_time   = $user_data['end_time'] ? date('H:i', strtotime($user_data['end_time'])) : '--:--';

if (isset($_POST['simpan_periksa'])) {
    $appt_id = mysqli_real_escape_string($conn, $_POST['appt_id']);
    $diag = mysqli_real_escape_string($conn, $_POST['diagnosis']);
    $pres = mysqli_real_escape_string($conn, $_POST['prescription']);
    mysqli_query($conn, "UPDATE appointments SET diagnosis='$diag', prescription='$pres', status='COMPLETED' WHERE id=$appt_id");
    header("Location: doctor.php?msg=success");
    exit();
}

if (isset($_GET['hapus'])) {
    $id_hapus = mysqli_real_escape_string($conn, $_GET['hapus']);
    mysqli_query($conn, "DELETE FROM appointments WHERE id=$id_hapus AND doctor_id=$doc_id");
    header("Location: doctor.php?msg=deleted");
    exit();
}

if (isset($_POST['hapus_semua'])) {
    mysqli_query($conn, "DELETE FROM appointments WHERE doctor_id=$doc_id AND status='COMPLETED'");
    header("Location: doctor.php?msg=all_deleted");
    exit();
}

// LOGIKA FILTER RIWAYAT
$filter_query = "";
$f_tgl = $_GET['f_tgl'] ?? '';
$f_bln = $_GET['f_bln'] ?? '';
$f_thn = $_GET['f_thn'] ?? '';
if($f_tgl) $filter_query .= " AND a.date = '$f_tgl'";
if($f_bln) $filter_query .= " AND MONTH(a.date) = '$f_bln'";
if($f_thn) $filter_query .= " AND YEAR(a.date) = '$f_thn'";

// 1. QUERY ANTRIAN SEKARANG (HARI INI)
$q_now = mysqli_query($conn, "SELECT a.*, u.name as patient_name FROM appointments a 
          JOIN users u ON a.patient_id = u.id 
          WHERE a.doctor_id = $doc_id AND a.date = '$today' AND a.status = 'PENDING' 
          ORDER BY a.queue_number ASC LIMIT 1");
$current = mysqli_fetch_assoc($q_now);

$next_no = "-";
if ($current) {
    $curr_no = $current['queue_number'];
    $q_next = mysqli_query($conn, "SELECT queue_number FROM appointments 
              WHERE doctor_id = $doc_id AND date = '$today' AND status = 'PENDING' AND queue_number > $curr_no 
              ORDER BY queue_number ASC LIMIT 1");
    $data_next = mysqli_fetch_assoc($q_next);
    $next_no = $data_next['queue_number'] ?? "Habis";
}

// 2. FITUR BARU: QUERY DAFTAR BOOKING MENDATANG (BESOK DAN SETERUSNYA)
$q_future = mysqli_query($conn, "SELECT a.*, u.name as patient_name FROM appointments a 
            JOIN users u ON a.patient_id = u.id 
            WHERE a.doctor_id = $doc_id AND a.date > '$today' AND a.status = 'PENDING' 
            ORDER BY a.date ASC, a.queue_number ASC");

// 3. QUERY RIWAYAT
$riwayat = mysqli_query($conn, "SELECT a.*, u.name as patient_name 
                               FROM appointments a 
                               JOIN users u ON a.patient_id = u.id 
                               WHERE a.doctor_id = $doc_id AND a.status = 'COMPLETED' $filter_query
                               ORDER BY a.date DESC, a.queue_number DESC");

$unread_q = mysqli_query($conn, "
  SELECT COUNT(*) as total 
  FROM chat_messages 
  WHERE receiver_id = '$doc_id' 
    AND receiver_role = 'doctor'
    AND is_read = 0
");
$unread = mysqli_fetch_assoc($unread_q)['total'] ?? 0;
    

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Dokter | Madequeue</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style-doctor.css?v=1.1">                     
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

<nav class="navbar">
    <div class="brand">
    MADE<span>QUEUE</span>
</div>
    <div style="display: flex; align-items: center; gap: 1.5rem;">
        <a href="profile_doctor.php" style="color: var(--primary-dark); text-decoration: none; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 0.8rem;">
            <img src="uploads/<?= $user_data['profile_pic'] ?: 'default.png' ?>" 
                 style="width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary);">
            Profil Saya
        </a>
        
        <div style="text-align: right; border-left: 1px solid #e2e8f0; padding-left: 1.5rem;">
            <div style="font-size: 0.85rem; font-weight: 700;">Dr. <?= $user_data['name'] ?></div>
            <div style="font-size: 0.75rem; color: var(--secondary);"><?= $user_data['specialization'] ?></div>
        </div>
        
      <a href="bantuan.php" 
   id="helpBtn"
   style="position: relative; color: var(--primary); text-decoration: none; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 0.3rem;">
    <i data-lucide="help-circle" style="width: 18px;"></i> Bantuan

    <?php if($unread > 0): ?>
      <span id="helpBadge"
            style="position:absolute; top:-6px; right:-10px; 
                   background:#ef4444; color:white; 
                   font-size:0.65rem; padding:2px 6px; 
                   border-radius:999px;">
        <?= $unread ?>
      </span>
    <?php endif; ?>
</a>


    <?php if($unread > 0): ?>
      <span id="helpBadge"
            style="position:absolute; top:-6px; right:-10px; 
                   background:#ef4444; color:white; 
                   font-size:0.65rem; padding:2px 6px; 
                   border-radius:999px;">
        <?= $unread ?>
      </span>
    <?php endif; ?>
</a>


<a href="logout.php" 
   style="color: var(--danger); text-decoration: none; font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 0.3rem;">
    <i data-lucide="log-out" style="width: 18px;"></i> Keluar
</a>

    </div>
</nav>

<div class="container">
    <div class="schedule-banner">
        <div style="background: white; padding: 0.6rem; border-radius: 0.75rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
            <i data-lucide="calendar-check" style="color: var(--primary); width: 28px; height: 28px;"></i>
        </div>
        <div>
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--primary-dark); text-transform: uppercase;">Jadwal Praktik Saya</div>
            <div style="font-size: 1rem; font-weight: 600; color: #0f172a;">
                <?= $my_work_days ?> <span style="color: #cbd5e1; margin: 0 0.5rem;">|</span> Jam: <?= $my_start_time ?> - <?= $my_end_time ?>
            </div>
        </div>
    </div>

    <div class="dashboard-stats">
        <div class="stat-card now">
            <span class="stat-label">Pemeriksaan Aktif</span>
            <span class="stat-value">#<?= $current['queue_number'] ?? '0' ?></span>
            <span class="stat-sub"><?= $current['patient_name'] ?? 'Tidak Ada Pasien' ?></span>
            <i data-lucide="user" style="position: absolute; right: -10px; bottom: -10px; width: 100px; height: 100px; opacity: 0.15;"></i>
        </div>
        <div class="stat-card next">
            <span class="stat-label">Antrian Berikutnya</span>
            <span class="stat-value">#<?= $next_no ?></span>
            <span class="stat-sub">Harap bersiap</span>
            <i data-lucide="users" style="position: absolute; right: -10px; bottom: -10px; width: 100px; height: 100px; opacity: 0.15;"></i>
        </div>
    </div>

    <div class="content-layout with-chat">

        <section>
            <div class="card">
                <div class="card-title"><i data-lucide="clipboard-edit" style="color: var(--primary);"></i> Form Pemeriksaan</div>
                <?php if($current): ?>
                    <div class="patient-hint">
                        <label style="color: var(--primary); margin-bottom: 0.2rem;">Keluhan Utama:</label>
                        <div style="font-size: 0.9rem; color: #334155; font-style: italic;">"<?= htmlspecialchars($current['complaint']) ?>"</div>
                    </div>
                    <form method="POST">
                        <input type="hidden" name="appt_id" value="<?= $current['id'] ?>">
                        <div class="form-group">
                            <label>Diagnosa Penyakit</label>
                            <textarea name="diagnosis" rows="3" required placeholder="Tulis diagnosa klinis..."></textarea>
                        </div>
                        <div class="form-group">
                            <label>Resep & Instruksi Medis</label>
                            <textarea name="prescription" rows="4" required placeholder="Dosis, aturan pakai, dan jenis obat..."></textarea>
                        </div>
                        <button type="submit" name="simpan_periksa" class="btn btn-primary">
                            <i data-lucide="check-circle"></i> Selesaikan Pemeriksaan
                        </button>
                    </form>
                <?php else: ?>
                    <div style="text-align: center; padding: 2rem 0; color: var(--secondary);">
                        <i data-lucide="coffee" style="width: 48px; height: 48px; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <p>Belum ada pasien dalam antrian hari ini.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="table-wrapper" style="margin-top: 2rem;">
                <div style="padding: 1.5rem; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="margin: 0; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i data-lucide="calendar-days" style="color: var(--warning);"></i> Jadwal Booking Mendatang
                    </h3>
                    <p style="font-size: 0.8rem; color: var(--secondary); margin: 0.5rem 0 0 0;">Pasien yang sudah mendaftar untuk hari-hari berikutnya.</p>
                </div>
                <div style="padding: 1rem; max-height: 400px; overflow-y: auto;">
                    <table style="font-size: 0.85rem;">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>No</th>
                                <th>Nama Pasien</th>
                                <th>Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(mysqli_num_rows($q_future) > 0): ?>
                                <?php while($f = mysqli_fetch_assoc($q_future)): ?>
                                <tr>
                                    <td><b><?= date('d M Y', strtotime($f['date'])) ?></b></td>
                                    <td><span class="badge-q" style="background: #d9f2ff; color: #000000;">#<?= $f['queue_number'] ?></span></td>
                                    <td><?= htmlspecialchars($f['patient_name']) ?></td>
                                    <td><?= $f['time'] ?></td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr><td colspan="4" style="text-align: center; color: #94a3b8; padding: 1.5rem;">Tidak ada booking mendatang.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section>
            <div class="table-wrapper">
                <div style="padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0;">
                    <h3 style="margin: 0; font-size: 1.1rem; display: flex; align-items: center; gap: 0.5rem;">
                        <i data-lucide="history" style="color: var(--primary);"></i> Riwayat Pemeriksaan
                    </h3>
                    <form method="POST" onsubmit="return confirm('Hapus semua riwayat permanen?');">
                        <button type="submit" name="hapus_semua" class="btn btn-danger-outline">
                            <i data-lucide="trash-2" style="width: 14px;"></i> Bersihkan Semua
                        </button>
                    </form>
                </div>

                <div style="padding: 1.5rem;">
                    <form method="GET" class="filter-section">
                        <div class="filter-item">
                            <label>Tanggal</label>
                            <input type="date" name="f_tgl" value="<?= $f_tgl ?>">
                        </div>
                        <div class="filter-item">
                            <label>Bulan</label>
                            <select name="f_bln">
                                <option value="">Semua Bulan</option>
                                <?php for($m=1; $m<=12; $m++): ?>
                                    <option value="<?= $m ?>" <?= ($f_bln == $m) ? 'selected' : '' ?>><?= date('F', mktime(0,0,0,$m,1)) ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-search"><i data-lucide="search" style="width: 16px;"></i></button>
                        <a href="doctor.php" style="font-size: 0.8rem; color: var(--secondary); margin-bottom: 0.5rem;">Reset</a>
                    </form>

                    <table>
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Data Pasien</th>
                                <th>Hasil Medis</th>
                                <th style="text-align: center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($r = mysqli_fetch_assoc($riwayat)): ?>
                            <tr>
                                <td style="width: 120px;">
                                    <div style="font-weight: 700;"><?= date('d M Y', strtotime($r['date'])) ?></div>
                                    <div style="color: var(--secondary); font-size: 0.8rem;"><?= $r['time'] ?></div>
                                </td>
                                <td style="width: 200px;">
                                    <span class="badge-q">#<?= $r['queue_number'] ?></span>
                                    <div style="font-weight: 600; margin-top: 0.4rem;"><?= htmlspecialchars($r['patient_name']) ?></div>
                                </td>
                                <td>
                                    <div style="margin-bottom: 0.5rem;">
                                        <b style="color: var(--primary); font-size: 0.7rem; text-transform: uppercase;">Diagnosa</b>
                                        <div style="color: #475569;"><?= htmlspecialchars($r['diagnosis']) ?></div>
                                    </div>
                                    <div>
                                        <b style="color: var(--warning); font-size: 0.7rem; text-transform: uppercase;">Resep</b>
                                        <div style="color: #475569;"><?= htmlspecialchars($r['prescription']) ?></div>
                                    </div>
                                </td>
                                <td style="text-align: center; width: 80px;">
                                    <a href="doctor.php?hapus=<?= $r['id'] ?>" 
                                       style="color: #cbd5e1;" 
                                       onclick="return confirm('Hapus riwayat ini?')">
                                         <i data-lucide="trash-2" style="width: 18px;"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
</div>
<!-- <section class="chat-panel" id="chatPanel">

  <div class="chat-wrapper">

    <div class="chat-header">
  <div class="chat-user">
    <span class="online-dot"></span>
    <span class="chat-username">Admin</span>
  </div>

  <div class="chat-close" id="closeChat">
    <i data-lucide="x"></i>
  </div>
</div>


    <div class="chat-body" id="chatMessages">
      <?php if (!empty($messages)): ?>
        <?php foreach ($messages as $msg): ?>
          <div class="chat-row <?= $msg['sender_role'] === 'doctor' ? 'right' : 'left' ?>">
            <div class="chat-bubble <?= $msg['sender_role'] === 'doctor' ? 'bubble-right' : 'bubble-left' ?>">
              <div class="chat-text"><?= htmlspecialchars($msg['message']) ?></div>
              <div class="chat-time"><?= date('H:i', strtotime($msg['created_at'])) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div style="text-align:center;color:#94a3b8;margin-top:2rem;">
          Belum ada pesan dengan admin.
        </div>
      <?php endif; ?>
    </div>

    <form class="chat-input-bar" method="POST" id="chatForm">
      <input 
        type="text" 
        name="message" 
        id="chatInput" 
        placeholder="Ketik pesan ke admin..." 
        autocomplete="off"
        required>

      <button type="submit" name="send_chat" class="send-btn">
        <i data-lucide="send"></i>
      </button>
    </form>

  </div>
</section> -->


</body>
</html>