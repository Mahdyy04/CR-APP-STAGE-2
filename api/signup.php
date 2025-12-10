<?php
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: POST, OPTIONS"); 
header("Access-Control-Allow-Headers: Content-Type, Authorization"); 
header("Content-Type: application/json; charset=UTF-8");

session_start();

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['username'], $data['email'], $data['password'])) {
        $username = $data['username'];
        $email = $data['email'];
        $password = $data['password'];

        // Check if username or email already exists
        $stmt = $pdo->prepare("SELECT id FROM customers WHERE name = ? OR email = ?");
        $stmt->execute(array($username, $email));
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            echo json_encode(array(
                "success" => false,
                "message" => "Username or email already exists.",
            ));
            exit();
        }

        $stmt = $pdo->prepare("INSERT INTO customers (name, email, password) VALUES (?, ?, ?)");
        $result = $stmt->execute(array($username, $email, $password)); 

        if ($result) {
            echo json_encode(array(
                "success" => true,
                "message" => "Sign-up successful. You can now log in.",
            ));
        } else {
            echo json_encode(array(
                "success" => false,
                "message" => "Sign-up failed. Please try again.",
            ));
        }
    } else {
        echo json_encode(array(
            "success" => false,
            "message" => "All fields are required: username, email, and password.",
        ));
    }
} else {
    echo json_encode(array(
        "success" => false,
        "message" => "Invalid request method.",
    ));
}
?>
