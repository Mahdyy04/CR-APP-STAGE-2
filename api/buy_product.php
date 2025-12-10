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

    // Check if required fields are present
    if (!isset($data['customerId']) || !isset($data['price'])) {
        echo json_encode(array("status" => "error", "message" => "Missing required fields"));
        exit();
    }

    $customerId = $data['customerId'];
    $price = $data['price'];

    // Use ternary operator to handle default values for optional fields
    $pointsEarned = isset($data['pointsEarned']) ? $data['pointsEarned'] : 0;
   
    $pointsRedeemed = isset($_SESSION["redeemed_points_$customerId"]) ? $_SESSION["redeemed_points_$customerId"] : 0;

    if (!$pointsRedeemed) {
        $pointsRedeemed = isset($data['pointsRedeemed']) ? $data['pointsRedeemed'] : 0;
    }
    
    // Update customer's wallet and points

    $sql = "UPDATE customers SET wallet = wallet - :price, points = points + :pointsEarned - :pointsRedeemed WHERE id = :customerId";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(
        'price' => $price,
        'pointsEarned' => $pointsEarned,
        'pointsRedeemed' => $pointsRedeemed,
        'customerId' => $customerId
    ));

    // Insert transaction record

    if ($pointsEarned > 0 || $pointsRedeemed > 0) {
    $sql = "INSERT INTO transactions (customer_id, date, points_earned, points_redeemed) VALUES (:customerId, NOW(), :pointsEarned, :pointsRedeemed)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(array(
        'customerId' => $customerId,
        'pointsEarned' => $pointsEarned,
        'pointsRedeemed' => $pointsRedeemed
    ));
}

unset($_SESSION["redeemed_points_$customerId"]);


    echo json_encode(array("status" => "success", "message" => "Purchase successful"));
} catch (PDOException $e) {
    echo json_encode(array("status" => "error", "message" => "Purchase failed: " . $e->getMessage()));
}
?>