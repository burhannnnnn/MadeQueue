<?php
include 'config.php';
cekLogin('DOCTOR');

$doc_id   = $_SESSION['user']['id'];
$admin_id = 1;

// Ambil pesan
$messages = [];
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
      ('$doc_id', '$admin_id', 'doctor', 'admin', '$msg', 0, NOW())
    ");
  }

  header("Location: bantuan.php");
  exit();
}

// Mark read
mysqli_query($conn, "
  UPDATE chat_messages 
  SET is_read = 1 
  WHERE receiver_id = '$doc_id' 
    AND receiver_role = 'doctor'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Bantuan Admin | Madequeue</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style-doctor.css">
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    .chat-page {
      max-width: 900px;
      margin: 2rem auto;
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      display: flex;
      flex-direction: column;
      height: 80vh;
      overflow: hidden;
    }

    .chat-header {
      background: var(--primary);
      color: white;
      padding: 1rem 1.5rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .chat-header .left {
      display: flex;
      align-items: center;
      gap: 0.6rem;
      font-weight: 600;
    }

    .chat-body {
      flex: 1;
      padding: 1rem;
      overflow-y: auto;
      background: #f8fafc;
    }

    .chat-input-bar {
      display: flex;
      gap: 0.5rem;
      padding: 1rem;
      border-top: 1px solid #e2e8f0;
    }

    .chat-input-bar input {
      flex: 1;
      border-radius: 999px;
      border: 1px solid #e2e8f0;
      padding: 0.6rem 1rem;
      outline: none;
    }

    .send-btn {
      background: var(--primary);
      color: white;
      border: none;
      border-radius: 999px;
      padding: 0.6rem 1.2rem;
      cursor: pointer;
    }

    .chat-row {
      display: flex;
      margin-bottom: 0.6rem;
    }

    .chat-row.left {
      justify-content: flex-start;
    }

    .chat-row.right {
      justify-content: flex-end;
    }

    .chat-bubble {
      max-width: 70%;
      padding: 0.6rem 0.9rem;
      border-radius: 1rem;
      font-size: 0.85rem;
      line-height: 1.4;
    }

    .bubble-left {
      background: #e5f2ff;
      color: #1e3a8a;
      border-bottom-left-radius: 0.3rem;
    }

    .bubble-right {
      background: var(--primary);
      color: white;
      border-bottom-right-radius: 0.3rem;
    }

    .chat-time {
      font-size: 0.65rem;
      opacity: 0.6;
      margin-top: 0.2rem;
      text-align: right;
    }
  </style>
</head>
<body>

<div class="chat-page">

  <div class="chat-header">
    <div class="left">
      <i data-lucide="help-circle"></i>
      Chat dengan Admin
    </div>

    <a href="doctor.php" style="color:white;text-decoration:none;font-size:0.85rem;">
      ← Kembali
    </a>
  </div>

  <div class="chat-body" id="chatMessages">
    <?php if (!empty($messages)): ?>
      <?php foreach ($messages as $msg): ?>
        <div class="chat-row <?= $msg['sender_role'] === 'doctor' ? 'right' : 'left' ?>">
          <div class="chat-bubble <?= $msg['sender_role'] === 'doctor' ? 'bubble-right' : 'bubble-left' ?>">
            <div><?= htmlspecialchars($msg['message']) ?></div>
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

  <form class="chat-input-bar" method="POST">
    <input type="text" name="message" placeholder="Ketik pesan ke admin..." required>
    <button type="submit" name="send_chat" class="send-btn">
      Kirim
    </button>
  </form>

</div>

<script>
const box = document.getElementById("chatMessages");
box.scrollTop = box.scrollHeight;
lucide.createIcons();
</script>

</body>
</html>
