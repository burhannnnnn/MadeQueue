<?php
include 'config.php';

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user']['id'];
$role = $_SESSION['user']['role'];

// Ambil data user terbaru
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$u = mysqli_fetch_assoc($query);

// Logika Update
if (isset($_POST['update'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    $foto_name = $u['profile_pic'];
    if ($_FILES['foto']['name'] != "") {
        $file_ext = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $foto_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
        if (!file_exists('uploads')) { mkdir('uploads', 0777, true); }
        move_uploaded_file($_FILES["foto"]["tmp_name"], "uploads/" . $foto_name);
    }

    mysqli_query($conn, "UPDATE users SET name='$name', phone='$phone', address='$address', profile_pic='$foto_name' WHERE id='$user_id'");
    
    // Update session agar nama di sidebar langsung berubah
    $_SESSION['user']['name'] = $name;
    header("Location: profile.php?msg=success");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya | MADEQUEUE</title>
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
        overflow: hidden;
    }

    /* Sidebar - Konsisten dengan halaman lain */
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

    /* Content Area */
    .main-content { flex: 1; padding: 40px; overflow-y: auto; }

    /* Profile Card Modern */
    .profile-card { 
        background: var(--bg-card); 
        border-radius: 30px; 
        border: 1px solid var(--border-color); 
        padding: 40px; 
        max-width: 850px; 
        display: flex; 
        gap: 50px; 
        box-shadow: var(--shadow);
        margin-top: 20px;
        transition: 0.4s;
    }

    .profile-left { 
        text-align: center; 
        width: 220px; 
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .profile-img-big { 
        width: 180px; 
        height: 180px; 
        border-radius: 25%; /* Lebih modern kotak-bulat */
        object-fit: cover; 
        border: 6px solid var(--p-blue-soft); 
        margin-bottom: 20px; 
        box-shadow: 0 15px 30px -10px rgba(14, 165, 233, 0.3); 
    }

    .profile-right { flex: 1; }

    .form-group { margin-bottom: 25px; }
    .form-group label { 
        display: block; 
        font-size: 0.85rem; 
        font-weight: 700; 
        color: var(--text-sub); 
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    input, textarea { 
        width: 100%; 
        padding: 15px; 
        background: var(--bg-body);
        border: 1px solid var(--border-color); 
        border-radius: 16px; 
        font-family: inherit; 
        box-sizing: border-box; 
        color: var(--text-main);
        transition: 0.3s;
    }

    input:focus, textarea:focus { 
        outline: none; 
        border-color: var(--p-blue); 
        box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1); 
    }

    .btn-update { 
        background: var(--p-blue); 
        color: white; 
        border: none; 
        padding: 16px 30px; 
        border-radius: 16px; 
        cursor: pointer; 
        font-weight: 700; 
        font-size: 1rem;
        width: 100%; 
        transition: all 0.3s;
        box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.4);
    }

    .btn-update:hover { 
        background: #0284c7; 
        transform: translateY(-3px);
        box-shadow: 0 15px 25px -5px rgba(14, 165, 233, 0.5);
    }

    .file-input-label {
        font-size: 0.8rem;
        color: var(--p-blue);
        cursor: pointer;
        font-weight: 600;
        text-decoration: underline;
    }
</style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">MADEQUEUE.</div>
    
     <div class="sb-profile">
        <img src="uploads/<?= $u['profile_pic'] ?: 'default.png' ?>" class="sb-img" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['name']) ?>'">
        <div style="overflow: hidden;">
            <div style="font-weight: 700; font-size: 0.9rem; color: var(--p-dark); white-space: nowrap; text-overflow: ellipsis;"><?= $u['name'] ?></div>
            <div style="font-size: 0.75rem; color: var(--p-slate);">Pasien</div>
        </div>
    </div>

    <nav style="flex: 1;">
        <?php if($role == 'PATIENT'): ?>
            <a href="patient.php" class="nav-link"> <i data-lucide="layout-dashboard"></i> Dashboard </a>
            <a href="schedule.php" class="nav-link"> <i data-lucide="calendar"></i> Jadwal Dokter </a>
            <a href="profile.php" class="nav-link active"> <i data-lucide="user"></i> Profil Saya </a>
        <a href="health_education.php" class="menu-link">
            <a href="help.php" class="nav-link"> <i data-lucide="help-circle"></i> Bantuan </a>
        <?php else: ?>
            <a href="doctor.php" class="nav-link"> <i data-lucide="layout-dashboard"></i> Dashboard </a>
        <?php endif; ?>
       <a href="health_education.php" class="nav-link"> <i data-lucide="bot"></i> Tanya AI Kesehatan </a>
</a>
    </nav>

    <div style="border-top: 1px solid #f1f5f9; padding-top: 20px;">
        <a href="logout.php" class="nav-link" style="color: #ef4444;"> <i data-lucide="log-out"></i> Keluar </a>
    </div>
</aside>

<main class="main-content">
    <div style="margin-bottom: 30px;">
        <h2 style="margin:0; color: var(--p-dark);">Pengaturan Profil</h2>
        <p style="color: var(--p-slate);">Kelola informasi pribadi dan foto profil Anda.</p>
    </div>

    <?php if(isset($_GET['msg'])): ?>
        <div style="background: #dcfce7; color: #166534; padding: 15px; border-radius: 10px; margin-bottom: 25px; font-size: 0.9rem; border: 1px solid #bbf7d0;">
            <i data-lucide="check-circle" style="width:16px; vertical-align:middle;"></i> Profil Anda berhasil diperbarui!
        </div>
    <?php endif; ?>

    <form class="profile-card" method="POST" enctype="multipart/form-data">
        <div class="profile-left">
            <img src="uploads/<?= $u['profile_pic'] ?>" class="profile-img-big" id="preview" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['name']) ?>&size=150'">
            <label style="display: inline-block; margin-top: 10px; cursor: pointer; color: var(--p-teal); font-size: 0.85rem; font-weight: 600;">
                <i data-lucide="camera" style="width:14px;"></i> Ganti Foto
                <input type="file" name="foto" hidden onchange="document.getElementById('preview').src = window.URL.createObjectURL(this.files[0])">
            </label>
        </div>

        <div class="profile-right">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" value="<?= htmlspecialchars($u['name']) ?>" required>
            </div>
            <div class="form-group">
                <label>Email (Login)</label>
                <input type="email" value="<?= $u['email'] ?>" disabled style="background: #f1f5f9; cursor: not-allowed; color: #94a3b8;">
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($u['phone'] ?? '') ?>" placeholder="0812xxxx">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="address" rows="3" placeholder="Alamat lengkap..."><?= htmlspecialchars($u['address'] ?? '') ?></textarea>
            </div>
            <button type="submit" name="update" class="btn-update">Simpan Perubahan</button>
        </div>
    </form>
</main>

<script>lucide.createIcons();</script>
</body>
</html>