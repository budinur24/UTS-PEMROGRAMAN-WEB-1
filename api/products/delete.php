
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "DELETE") {
    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);

    exit;
}

require_once "../../config/database.php";

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "ID produk tidak valid"
    ]);

    exit;
}

try {
    $check = $pdo->prepare(
        "SELECT id, name FROM products WHERE id = :id"
    );

    $check->execute([
        ":id" => $id
    ]);

    $product = $check->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Produk tidak ditemukan"
        ]);

        exit;
    }

    $stmt = $pdo->prepare(
        "DELETE FROM products WHERE id = :id"
    );

    $stmt->execute([
        ":id" => $id
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Produk berhasil dihapus",
        "data" => [
            "id" => $product["id"],
            "name" => $product["name"]
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Terjadi kesalahan pada server"
    ]);
}
