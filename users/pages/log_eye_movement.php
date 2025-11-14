<?php
$status = $_POST['status'] ?? 'unknown';
$time = $_POST['time'] ?? date('Y-m-d H:i:s');
file_put_contents("eye_log.txt", "$status at $time\n", FILE_APPEND);
?>
