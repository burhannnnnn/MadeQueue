<?php
include 'config.php';

$me   = (int)($_GET['me'] ?? 0);
$with = (int)($_GET['with'] ?? 0);

$messages = [];

$q = mysqli_query($conn, "
  SELECT * FROM chat_messages
  WHERE 
    (sender_id = '$me' AND receiver_id = '$with')
    OR
    (sender_id = '$with' AND receiver_id = '$me')
  ORDER BY created_at ASC
");

while ($row = mysqli_fetch_assoc($q)) {
  $messages[] = $row;
}

foreach ($messages as $msg):
?>
  <div class="chat-row <?= $msg['sender_id'] == $me ? 'right' : 'left' ?>">
    <div class="chat-bubble <?= $msg['sender_id'] == $me ? 'bubble-right' : 'bubble-left' ?>">
      <div><?= htmlspecialchars($msg['message']) ?></div>
      <div class="chat-time"><?= date('H:i', strtotime($msg['created_at'])) ?></div>
    </div>
  </div>
<?php endforeach; ?>
