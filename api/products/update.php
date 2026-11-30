
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "PUT") {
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

$input = json_decode(file_get_contents("php://input"), true);

if (!is_array($input)) {
    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Format JSON tidak valid"
    ]);

    exit;
}

$name = trim($input["name"] ?? "");
$category = trim($input["category"] ?? "");
$price = $input["price"] ?? null;
$stock = $input["stock"] ?? null;
$image = trim($input["image"] ?? "");
$description = trim($input["description"] ?? "");

if (
    $name === "" ||
    $category === "" ||
    !is_numeric($price) ||
    !is_numeric($stock) ||
    !is_finite((float) $price) ||
    !is_finite((float) $stock) ||
    (float) $price < 0 ||
    (float) $stock < 0 ||
    floor((float) $stock) != (float) $stock
) {
    http_response_code(422);

    echo json_encode([
        "success" => false,
        "message" => "Data produk tidak valid atau belum lengkap"
    ]);

    exit;
}

try {
    $check = $pdo->prepare(
        "SELECT id FROM products WHERE id = :id"
    );

    $check->execute([":id" => $id]);

    if (!$check->fetch()) {
        http_response_code(404);

        echo json_encode([
            "success" => false,
            "message" => "Produk tidak ditemukan"
        ]);

        exit;
    }

    $query = "UPDATE products SET
              name = :name,
              category = :category,
              price = :price,
              stock = :stock,
              image = :image,
              description = :description
              WHERE id = :id";

    $stmt = $pdo->prepare($query);

    $stmt->execute([
        ":name" => $name,
        ":category" => $category,
        ":price" => $price,
        ":stock" => $stock,
        ":image" => $image,
        ":description" => $description,
        ":id" => $id
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Produk berhasil diperbarui",
        "data" => [
            "id" => $id,
            "name" => $name,
            "category" => $category,
            "price" => $price,
            "stock" => $stock,
            "image" => $image,
            "description" => $description
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Terjadi kesalahan pada server"
    ]);
}
