<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

require 'db.php';

try {
    $username = isset($_GET['username']) ? $_GET['username'] : null;
    $email = isset($_GET['email']) ? $_GET['email'] : null;

    if (!$username && !$email) {
        echo json_encode(array("error" => "Aucun paramètre fourni"));
        exit();
    }

    $sql = "SELECT COUNT(*) AS count FROM customers WHERE ";
    $sql .= $username ? "name = :value" : "email = :value";
    
    
    $stmt = $pdo->prepare($sql);

    $value = $username ? $username : $email;
    $stmt->execute(array('value' => $value));

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode(array("exists" => $result['count'] > 0));
} catch (PDOException $e) {
    echo json_encode(array("error" => "Erreur de base de données : " . $e->getMessage()));
}
?>
