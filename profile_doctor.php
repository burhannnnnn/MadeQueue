<?php
include 'config.php';
cekLogin('DOCTOR');
$doc_id = $_SESSION['user']['id'];

$msg = "";

// LOGIKA UPLOAD FOTO
if (isset($_POST['upload_foto'])) {
    $nama_file = $_FILES['foto']['name'];
    $tmp_file  = $_FILES['foto']['tmp_name'];
    $ekstensi  = pathinfo($nama_file, PATHINFO_EXTENSION);
    $nama_baru = "doc_" . $doc_id . "_" . time() . "." . $ekstensi;
    $tujuan    = "uploads/" . $nama_baru;

    if (move_uploaded_file($tmp_file, $tujuan)) {
        mysqli_query($conn, "UPDATE users SET profile_pic = '$nama_baru' WHERE id = $doc_id");
        $msg = "<div style='color: green; margin-bottom: 1rem;'>Foto profil berhasil diperbarui!</div>";
    } else {
        $msg = "<div style='color: red; margin-bottom: 1rem;'>Gagal mengunggah foto.</div>";
    }
}

// Ambil data terbaru setelah update
$res = mysqli_query($conn, "SELECT * FROM users WHERE id = $doc_id");
$u = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Dokter | KlinikPro</title>
    <link rel="stylesheet" href="style-doctor.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        .profile-card { max-width: 600px; margin: 2rem auto; background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center; }
        .avatar-lg { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #e2e8f0; margin-bottom: 1rem; }
        .info-table { text-align: left; margin-top: 1.5rem; width: 100%; border-collapse: collapse; }
        .info-table td { padding: 10px 0; border-bottom: 1px solid #f1f5f9; }
        .label { color: #64748b; font-size: 0.85rem; font-weight: 600; }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="brand">KLINIK<span>PRO</span></div>
    <a href="doctor.php" style="text-decoration: none; color: var(--primary); font-weight: 600;">Kembali ke Dashboard</a>
</nav>

<div class="container">
    <div class="profile-card">
        <?= $msg ?>
        
        <img src="uploads/<?= $u['profile_pic'] ?: 'default.png' ?>" class="avatar-lg">
        
        <form method="POST" enctype="multipart/form-data" style="margin-bottom: 2rem;">
            <input type="file" name="foto" accept="image/*" required style="font-size: 0.8rem;">
            <button type="submit" name="upload_foto" class="btn btn-primary" style="padding: 5px 15px; font-size: 0.8rem;">Ganti Foto</button>
        </form>

        <table class="info-table">
            <tr>
                <td class="label">Nama Lengkap</td>
                <td>Dr. <?= htmlspecialchars($u['name']) ?></td>
            </tr>
            <tr>
                <td class="label">Spesialisasi</td>
                <td><?= htmlspecialchars($u['specialization']) ?></td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td><?= htmlspecialchars($u['email']) ?></td>
            </tr>
        </table>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>