<?php
include 'connect.php';

// Secret key to secure your endpoint
$secret = "pass_yayni";

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Invalid request method");
}

// Verify secret key
if (!isset($_POST['key']) || $_POST['key'] !== $secret) {
    http_response_code(401);
    exit("Unauthorized");
}

// Get POST data
$total_bottled = $_POST['total_bottled'] ?? null;
$total_gallons = $_POST['total_gallons'] ?? null;
$small  = $_POST['small'] ?? null;
$medium = $_POST['medium'] ?? null;
$large  = $_POST['large'] ?? null;

// Check if all required data is present
if ($total_bottled === null || $total_gallons === null ||
    $small === null || $medium === null || $large === null) {
    http_response_code(400);
    exit("Missing required data");
}

try {
    // Insert into dispenser_logs
    $stmt1 = $pdo->prepare("
        INSERT INTO dispenser_logs (total_bottled, total_gallons, collected_at)
        VALUES (:bottled, :gallons, NOW())
    ");
    $stmt1->execute([
        ':bottled' => $total_bottled,
        ':gallons' => $total_gallons
    ]);

    // Insert into category
    $stmt2 = $pdo->prepare("
        INSERT INTO category (small, medium, large, collected_at)
        VALUES (:small, :medium, :large, NOW())
    ");
    $stmt2->execute([
        ':small'  => $small,
        ':medium' => $medium,
        ':large'  => $large
    ]);

    echo "OK";

} catch (PDOException $e) {
    http_response_code(500);
    exit("Database error: " . $e->getMessage());
}
?>
