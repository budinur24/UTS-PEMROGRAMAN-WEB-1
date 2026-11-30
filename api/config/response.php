
<?php

// Mengatur format response menjadi JSON
header("Content-Type: application/json; charset=UTF-8");

// Mengizinkan request dari frontend atau aplikasi lain
header("Access-Control-Allow-Origin: *");

// Mengizinkan metode HTTP
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Mengizinkan header tertentu
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Menangani preflight request
if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

// Fungsi response JSON
function responseJSON($status, $message, $data = null, $code = 200)
{
    http_response_code($code);

    echo json_encode([
        "status" => $status,
        "message" => $message,
        "data" => $data
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    exit;
}
