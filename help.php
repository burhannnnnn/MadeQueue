<?php
include 'config.php';
cekLogin('PATIENT');

$my_id = $_SESSION['user']['id'];
$admin_id = 1; 

// Ambil data user login untuk sidebar
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$my_id'");
$u = mysqli_fetch_assoc($user_query);

// Kirim Pesan
if (isset($_POST['send'])) {
    $msg = mysqli_real_escape_string($conn, $_POST['message']);
    if (!empty($msg)) {
        mysqli_query($conn, "INSERT INTO chats (sender_id, receiver_id, message) VALUES ('$my_id', '$admin_id', '$msg')");
        header("Location: help.php");
        exit();
    }
}

// Ambil Riwayat Chat
$chat_query = mysqli_query($conn, "SELECT * FROM chats 
    WHERE (sender_id = '$my_id' AND receiver_id = '$admin_id') 
    OR (sender_id = '$admin_id' AND receiver_id = '$my_id') 
    ORDER BY created_at ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan | MADEQUEUE</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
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
            
            /* Chat Style */
            --chat-wall: #f0f9ff; 
            --wa-blue-light: #bae6fd; 
        }

        /* Class Dark Mode (Jika Anda ingin mengaktifkannya nanti) */
        body.dark-mode {
            --bg-body: #082f49; 
            --bg-sidebar: #0c4a6e;
            --text-main: #f0f9ff;
            --text-sub: #94a3b8;
            --chat-wall: #0c4a6e;
            --wa-blue-light: #0ea5e9;
            --border-color: rgba(255, 255, 255, 0.1);
        }

        body { 
            margin: 0; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            display: flex; 
            height: 100vh; 
            background: var(--bg-body); 
            overflow: hidden; 
        }
        
        /* Sidebar */
        .sidebar { 
            width: 270px; 
            background: var(--bg-sidebar); 
            border-right: 1px solid var(--border-color); 
            padding: 35px 20px; 
            display: flex; 
            flex-direction: column; 
        }

        .brand { 
            font-size: 1.6rem; 
            font-weight: 800; 
            color: var(--p-blue); 
            margin-bottom: 35px; 
            letter-spacing: -1px;
        }
        
        .sb-profile { 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            padding: 15px; 
            background: var(--p-blue-soft); 
            border-radius: 18px; 
            margin-bottom: 30px; 
        }

        .sb-img { 
            width: 42px; 
            height: 42px; 
            border-radius: 12px; 
            object-fit: cover; 
            border: 2px solid white; 
        }

        .nav-link { 
            padding: 12px 15px; 
            text-decoration: none; 
            color: var(--text-sub); 
            border-radius: 12px; 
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

        .nav-link:hover:not(.active) { 
            background: var(--p-blue-soft); 
            color: var(--p-blue); 
        }

       /* Main Chat Area - Perubahan Latar Belakang WhatsApp */
        .main-chat { 
            flex: 1; 
            display: flex; 
            flex-direction: column; 
            position: relative; 
            /* Warna dasar latar belakang WhatsApp (biru-keabuan khas) */
            background-color: #efeae2; 
        }

        .chat-header { 
            padding: 15px 25px; 
            background: var(--bg-sidebar); 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            border-bottom: 1px solid var(--border-color); 
            z-index: 10; 
        }

        .avatar-admin { 
            width: 45px; 
            height: 45px; 
            background: var(--p-blue); 
            border-radius: 14px; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            color: white; 
        }

        .chat-messages { 
            flex: 1; 
            padding: 20px 7%; 
            overflow-y: auto; 
            display: flex; 
            flex-direction: column; 
            gap: 8px;
            /* Gambar pola ikon WhatsApp dengan opacity yang pas agar mirip aslinya */
            background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png');
            background-repeat: repeat;
            background-attachment: fixed;
            /* Menggunakan mode multiply agar pola menyatu dengan warna background #efeae2 */
            background-blend-mode: multiply;
            opacity: 0.9;
        }
        
        .msg-wrapper { display: flex; width: 100%; margin-bottom: 2px; }
        .msg-wrapper.me { justify-content: flex-end; }
        .msg-wrapper.admin { justify-content: flex-start; }

        .msg { 
            max-width: 65%; 
            padding: 10px 15px; 
            font-size: 0.92rem; 
            position: relative; 
            box-shadow: 0 1px 2px rgba(0,0,0,0.1); 
            line-height: 1.5;
        }

        .msg.me { 
            background: var(--wa-blue-light); 
            color: var(--text-main); 
            border-radius: 15px 0 15px 15px; 
        }

        .msg.admin { 
            background: var(--bg-sidebar); 
            color: var(--text-main); 
            border-radius: 0 15px 15px 15px; 
        }
        
        .msg-time { 
            font-size: 0.65rem; 
            color: var(--text-sub); 
            margin-left: 10px; 
            float: right; 
            margin-top: 5px; 
            display: flex; 
            align-items: center; 
            gap: 3px; 
        }

        /* Input Area */
        .chat-input-area { 
            padding: 15px 25px; 
            background: var(--bg-sidebar); 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            border-top: 1px solid var(--border-color); 
        }

        .chat-input-area input[type="text"] { 
            flex: 1; 
            padding: 14px 20px; 
            border: 1px solid var(--border-color); 
            background: var(--bg-body); 
            border-radius: 25px; 
            outline: none; 
            font-size: 0.95rem; 
            color: var(--text-main);
        }

        .btn-icon { 
            background: transparent; 
            color: var(--text-sub); 
            border: none; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            transition: 0.2s; 
        }

        .btn-icon:hover { color: var(--p-blue); transform: scale(1.1); }

        .btn-send-main { 
            background: var(--p-blue); 
            color: white; 
            border: none; 
            width: 48px; 
            height: 48px; 
            border-radius: 50%; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3); 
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
        <a href="patient.php" class="nav-link"> <i data-lucide="layout-dashboard"></i> Dashboard </a>
        <a href="schedule.php" class="nav-link"> <i data-lucide="calendar"></i> Jadwal Dokter </a>
        <a href="profile.php" class="nav-link"><i data-lucide="user"></i> Profil Saya </a>
        <a href="help.php" class="nav-link active"> <i data-lucide="message-circle"></i> Bantuan </a>
        <a href="health_education.php" class="nav-link"> <i data-lucide="bot"></i> Tanya AI Kesehatan </a>
    </nav>

    <div style="border-top: 1px solid var(--border-color); padding-top: 20px;">
        <a href="logout.php" class="nav-link" style="color: #ef4444;">
            <i data-lucide="log-out"></i> Keluar
        </a>
    </div>
</aside>

<main class="main-chat">
    <div class="chat-header">
        <div class="avatar-admin"><i data-lucide="headphones"></i></div>
        <div>
            <h4 style="margin:0; font-size: 0.95rem; color: var(--text-main);">Customer Service Klinik</h4>
            <small style="color: #22c55e; font-weight: 600;">● Online</small>
        </div>
    </div>

    <div class="chat-messages" id="chatBox">
        <?php while($c = mysqli_fetch_assoc($chat_query)): 
            $isMe = ($c['sender_id'] == $my_id);
        ?>
            <div class="msg-wrapper <?= $isMe ? 'me' : 'admin' ?>">
                <div class="msg <?= $isMe ? 'me' : 'admin' ?>">
                    <?= htmlspecialchars($c['message']) ?>
                    <span class="msg-time">
                        <?= date('H:i', strtotime($c['created_at'])) ?>
                        <?php if($isMe): ?>
                            <i data-lucide="check-check" style="width: 14px; color: #0ea5e9;"></i>
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <form class="chat-input-area" method="POST" enctype="multipart/form-data">
        <input type="file" id="fileInput" name="attachment" style="display: none;" onchange="alert('File siap diunggah: ' + this.files[0].name)">
        
        <!-- <button type="button" class="btn-icon" onclick="document.getElementById('fileInput').click()">
            <i data-lucide="plus-circle" style="width: 28px; height: 28px;"></i>
        </button> -->

        <input type="text" name="message" placeholder="Ketik pesan..." required autocomplete="off">
        
        <button type="submit" name="send" class="btn-send-main">
            <i data-lucide="send-horizontal" style="width: 24px; height: 24px;"></i>
        </button>
    </form>
</main>

<script>
    lucide.createIcons();
    const chatBox = document.getElementById('chatBox');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>
</body>
</html>