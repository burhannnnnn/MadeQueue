<?php
include 'config.php';

$s = (int) $_POST['sender'];
$r = (int) $_POST['receiver'];
$m = mysqli_real_escape_string($conn, $_POST['message']);

mysqli_query($conn, "
  INSERT INTO chats (sender_id, receiver_id, message) 
  VALUES ($s, $r, '$m')
");
