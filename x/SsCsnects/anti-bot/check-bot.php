<?php
// Array of blocked IPs (can be extended with more IPs or loaded from a file)
$blocked_ips = ['209.99.169.67', '66.249.66.1', '64.233.160.0', '185.199.108.0', '207.46.13.10'];

// Check if the visitor's IP matches any blocked IP
if (in_array($_SERVER['REMOTE_ADDR'], $blocked_ips)) {
    header("HTTP/1.0 403 Forbidden");
    echo "You are blocked.";
    exit;
}

// If the IP is not blocked, allow access
echo "You are allowed.";
?>
