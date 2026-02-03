<?php
include 'config.php';
cekLogin('PATIENT');

$api_key = getEnvKey('NEWS_API_KEY');

// Inisialisasi variabel agar tidak error "Undefined variable"
$error_msg = "";

// Menggunakan filter bahasa Inggris (en) agar data lebih stabil muncul
$url = "https://newsapi.org/v2/top-headlines?category=health&language=en&apiKey=" . $api_key;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'User-Agent: KlinikPro/1.0'
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$result = json_decode($response, true);
curl_close($ch);

// Cek jika ada error dari API
if ($http_code !== 200) {
    $error_msg = "Gagal memuat berita (Status: $http_code). " . ($result['message'] ?? "");
}

$articles = isset($result['articles']) ? $result['articles'] : [];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edukasi Kesehatan | MADEQUEUE</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
    /* Menggunakan skema warna biru yang konsisten dengan dashboard */
    :root {
        --bg-biru-muda: #e0f2fe;
        --biru-utama: #0ea5e9;
        --biru-gelap: #0c4a6e;
        --biru-hover: #0284c7;
        --border-biru: rgba(14, 165, 233, 0.15);
    }

    .news-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
        gap: 2rem; /* Jarak antar kartu diperlebar agar lebih bersih */
        padding: 1rem; 
    }

    .news-card { 
        background: white; 
        border-radius: 20px; /* Sudut lebih melengkung agar modern */
        overflow: hidden; 
        box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.1); 
        display: flex; 
        flex-direction: column; 
        border: 1px solid var(--border-biru); 
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        position: relative;
    }

    /* Efek saat kartu disentuh */
    .news-card:hover { 
        transform: translateY(-10px); 
        box-shadow: 0 20px 25px -5px rgba(14, 165, 233, 0.2);
        border-color: var(--biru-utama);
    }

    .news-img-container {
        position: relative;
        overflow: hidden;
    }

    .news-img { 
        width: 100%; 
        height: 200px; 
        object-fit: cover; 
        background: var(--bg-biru-muda); 
        transition: transform 0.5s ease;
    }

    .news-card:hover .news-img {
        transform: scale(1.1); /* Gambar sedikit nge-zoom saat dihover */
    }

    /* Tambahan Badge agar lebih informatif */
    .news-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: var(--biru-utama);
        color: white;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 700;
        z-index: 2;
    }

    .news-content { 
        padding: 1.5rem; 
        flex-grow: 1; 
        display: flex; 
        flex-direction: column; 
        background: linear-gradient(to bottom, #ffffff, #f0f9ff); /* Gradient tipis ke biru */
    }

    .news-title { 
        font-size: 1.1rem; 
        font-weight: 800; 
        color: var(--biru-gelap); 
        margin-bottom: 0.75rem; 
        display: -webkit-box; 
        -webkit-line-clamp: 2; 
        -webkit-box-orient: vertical; 
        overflow: hidden; 
        line-height: 1.4;
    }

    .news-desc { 
        font-size: 0.9rem; 
        color: #64748b; 
        margin-bottom: 1.5rem; 
        flex-grow: 1; 
        line-height: 1.6;
    }

    .btn-read { 
        display: block; 
        padding: 12px 20px; 
        background: var(--biru-utama); 
        color: white !important; 
        text-decoration: none; 
        border-radius: 12px; 
        font-size: 0.85rem; 
        text-align: center; 
        font-weight: 700; 
        transition: 0.3s;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
    }

    .btn-read:hover { 
        background: var(--biru-hover); 
        box-shadow: 0 6px 15px rgba(14, 165, 233, 0.4);
        letter-spacing: 0.5px; /* Sedikit renggang saat dihover */
    }

    .error-box { 
        background: #f0f9ff; 
        color: var(--biru-utama); 
        padding: 1.5rem; 
        border-radius: 16px; 
        margin: 1rem; 
        border: 1px solid var(--border-biru); 
        text-align: center;
        font-weight: 600;
    }
</style>
</head>
<body style="background: #f8fafc;">

<div class="container" style="max-width: 1100px; margin: auto; padding: 20px;">
    <a href="patient.php" style="text-decoration:none; color:#64748b; font-size:0.9rem; display: flex; align-items: center; gap: 5px;">
        <i data-lucide="arrow-left" style="width: 16px;"></i> Kembali
    </a>
    
    <div style="margin: 1.5rem 0;">
        <h2 style="margin:0; color:#0f172a;">Info Kesehatan Terbaru</h2>
        <p style="color:#64748b; margin:5px 0 0 0;">Saran harian dan edukasi penyakit dari sumber terpercaya.</p>
    </div>

    <?php if (!empty($error_msg)): ?>
        <div class="error-box"><?= $error_msg ?></div>
    <?php endif; ?>

    <div class="news-grid">
        <?php if (empty($articles) && empty($error_msg)): ?>
            <p style="grid-column: 1/-1; text-align: center; color: #64748b; padding: 2rem;">Tidak ada berita yang ditemukan saat ini.</p>
        <?php endif; ?>

        <?php foreach ($articles as $item): ?>
            <div class="news-card">
                <?php $thumb = $item['urlToImage'] ?: 'https://via.placeholder.com/400x200?text=KlinikPro+Health' ?>
                <img src="<?= $thumb ?>" class="news-img" onerror="this.src='https://via.placeholder.com/400x200?text=Health+Info'">
                <div class="news-content">
                    <div class="news-title"><?= htmlspecialchars($item['title']) ?></div>
                    <p class="news-desc"><?= htmlspecialchars(substr($item['description'] ?? 'No description available.', 0, 100)) ?>...</p>
                    <a href="<?= $item['url'] ?>" target="_blank" class="btn-read">Baca Selengkapnya</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>