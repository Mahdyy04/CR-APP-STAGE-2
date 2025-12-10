<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require 'db.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['name']) && isset($data['points']) && isset($data['wallet']) 
    && isset($data['email']) && isset($data['password'])) 
{
        $name = $data['name'];
        $points = $data['points'];
        $wallet = $data['wallet'];
        $email = $data['email'];
        $password = $data['password']; 
        
        $stmt = $pdo->prepare("INSERT INTO customers (name, points, wallet, email, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute(array($name, $points, $wallet, $email, $password));

        if ($stmt->rowCount() > 0) {
            echo json_encode(array(
                "success" => true,
                "message" => "Customer added successfully.",
                "newCustomerId" => $pdo->lastInsertId()
            ));
        } else {
            echo json_encode(array(
                "success" => false,
                "message" => "Failed to add customer."
            ));
        }
    } else {
        echo json_encode(array(
            "success" => false,
            "message" => "Invalid input data."
        ));
    }
} catch (PDOException $e) {
    echo json_encode(array(
        "success" => false,
        "error" => $e->getMessage()
    ));
}
