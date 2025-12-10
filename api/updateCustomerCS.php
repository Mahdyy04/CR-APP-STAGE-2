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
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $id = isset($_POST['id']) ? $_POST['id'] : null;
    $name = isset($_POST['name']) ? $_POST['name'] : null;
    $email = isset($_POST['email']) ? $_POST['email'] : null;
    $password = isset($_POST['password']) ? $_POST['password'] : null;

    if (!$id || !$name || !$email) {
        throw new Exception('Missing required fields: id, name, or email.');
    }

    $pdo->beginTransaction();

    $sql = "UPDATE customers SET name = :name, email = :email";
    $params = array(':name' => $name, ':email' => $email);

    if ($password) {
        $sql .= ", password = :password";
        $params[':password'] = $password ;
    }

    // Add WHERE clause
    $sql .= " WHERE id = :id";
    $params[':id'] = $id;

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->rowCount() > 0) {
        $pdo->commit();
        echo json_encode(array(
            "success" => true,
            "message" => "Profile updated successfully."
        ));
    } else {
        throw new Exception("No changes made or customer not found.");
    }
} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo json_encode(array(
        "success" => false,
        "message" => $e->getMessage()
    ));
}
?>