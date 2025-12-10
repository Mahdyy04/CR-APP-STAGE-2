<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS"); 
header("Access-Control-Allow-Headers: Content-Type"); 
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

session_start();

require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['username']) && isset($data['password'])) {
        $username = $data['username'];
        $password = $data['password'];

        // Admin login
        if ($username === 'admin' && $password === 'admin') {
            $_SESSION['user'] = array(
                'role' => 'admin',
                'username' => $username,
            );
            echo json_encode(array(
                "success" => true,
                "message" => "Admin logged in successfully.",
                "role" => "admin",
            ));
            exit();
        }

        // Customer login
        $stmt = $pdo->prepare("SELECT id, name, points, wallet, email, password FROM customers WHERE name = ?");
        $stmt->execute(array($username));
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($customer && $customer['password'] === $password) { 
            $_SESSION['user'] = array(
                'role' => 'customer',
                'id' => $customer['id'],
                'username' => $customer['name'],
            );
            echo json_encode(array(
                "success" => true,
                "message" => "Customer logged in successfully.",
                "role" => "customer",
                "customerId" => $customer['id'],
            ));
        } else {
            echo json_encode(array(
                "success" => false,
                "message" => "Invalid username or password.",
            ));
        }
    } else {
        echo json_encode(array(
            "success" => false,
            "message" => "Username and password are required.",
        ));
    }
} else {
    echo json_encode(array(
        "success" => false,
        "message" => "Invalid request method.",
    ));
}
?>
