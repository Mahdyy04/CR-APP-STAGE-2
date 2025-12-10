<?php

session_start();  


header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

require 'db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    $customerId = $data['customerId'];
    $pointsRedeemed = $data['pointsRedeemed'];

    $_SESSION["redeemed_points_$customerId"] = $pointsRedeemed;

    echo json_encode(array("status" => "success", "message" => "Points redeemed successfully. The transaction will be recorded upon purchase."));
} catch (PDOException $e) {
    echo json_encode(array("status" => "error", "message" => "Points redemption failed: " . $e->getMessage()));
}
?>
