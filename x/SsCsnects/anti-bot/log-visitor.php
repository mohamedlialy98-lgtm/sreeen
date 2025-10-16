<?php
$log_file = 'access.log'; // Log file path

// Get the visitor's IP and current timestamp
$ip = $_SERVER['REMOTE_ADDR'];
$timestamp = date("Y-m-d H:i:s");

// Log the visitor's access attempt
file_put_contents($log_file, "$ip - - [$timestamp] \"{$_SERVER['REQUEST_METHOD']} {$_SERVER['REQUEST_URI']} HTTP/1.1\"\n", FILE_APPEND);
?>
