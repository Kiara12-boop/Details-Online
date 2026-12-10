<?php
session_start();

$kode     = trim($_GET['kode'] ?? 'test1');

try {
    header('Location: payin.php?order_id=' . urlencode(1));
    exit;
} 
catch (Throwable $e) {
    http_response_code(500);
    echo 'Gagal membuat order: ' . htmlspecialchars($e->getMessage());
}