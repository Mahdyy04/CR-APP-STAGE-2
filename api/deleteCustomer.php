<?php
header("Access-Control-Allow-Origin: *");  // Allow any origin
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");  // Allow specific methods
header("Access-Control-Allow-Headers: Content-Type");  // Allow custom headers

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}
header("Content-Type: application/json; charset=UTF-8");
require 'db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!empty($data['id'])) {
        $customerId = $data['id'];

        $stmt = $pdo->prepare("DELETE FROM customers WHERE id = ?");
        $stmt->execute(array($customerId));

        if ($stmt->rowCount() > 0) {
            echo json_encode(array("success" => true, "message" => "Customer deleted successfully."));
        } else {
            echo json_encode(array("success" => false, "message" => "Customer not found."));
        }
    } else {
        echo json_encode(array("success" => false, "message" => "Customer ID not provided."));
    }
} catch (PDOException $e) {
    echo json_encode(array("success" => false, "error" => $e->getMessage()));
}
