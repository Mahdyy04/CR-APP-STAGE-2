<?php
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: POST, OPTIONS"); 
header("Access-Control-Allow-Headers: Content-Type"); 
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require 'db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['id'], $data['name'], $data['points'], $data['wallet'])) {
        $customerId = $data['id'];
        $customerName = $data['name'];
        $customerPoints = $data['points'];
        $wallet = $data['wallet'];

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("UPDATE customers SET name = ?, points = ?, wallet = ? WHERE id = ?");
        $stmt->execute(array($customerName, $customerPoints, $wallet, $customerId));

        // Check if update was successful
        if ($stmt->rowCount() > 0) {
            // Commit transaction if the update was successful
            $pdo->commit();
            echo json_encode(array(
                "success" => true,
                "message" => "Customer updated successfully."
            ));
        } else {
            // Rollback transaction if no rows were affected
            $pdo->rollBack();
            echo json_encode(array(
                "success" => false,
                "message" => "No changes made or customer not found."
            ));
        }
    } else {
        echo json_encode(array(
            "success" => false,
            "message" => "Missing required fields: id, name, points, or wallet."
        ));
    }
} catch (PDOException $e) {
    $pdo->rollBack();
    echo json_encode(array(
        "success" => false,
        "error" => $e->getMessage()
    ));
}
?>
