<?php
include 'config.php';

$me = (int)($_GET['me'] ?? 0);

$q = mysqli_query($conn, "
  SELECT COUNT(*) as total
  FROM chat_messages
  WHERE receiver_id = '$me'
    AND is_read = 0
");

$data = mysqli_fetch_assoc($q);

echo json_encode([
  'total' => (int)($data['total'] ?? 0)
]);
