<?php
header("Access-Control-Allow-Origin: *");  
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");  
header("Access-Control-Allow-Headers: Content-Type");  

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

header("Content-Type: application/json; charset=UTF-8");

require 'db.php';

try {
    $customerId = isset($_GET['customerId']) ? (int)$_GET['customerId'] : null;

    if (!$customerId) {
        echo json_encode(array("error" => "Customer ID is required"));
        exit();
    }

    $sql = "
        SELECT 
            c.id AS customer_id, 
            c.name, 
            c.points,
            c.wallet, 
            c.email, 
            t.date, 
        COALESCE(t.points_earned, 0) AS points_earned, 
        COALESCE(t.points_redeemed, 0) AS points_redeemed 
        FROM 
            customers c 
        LEFT JOIN 
            transactions t 
        ON 
            c.id = t.customer_id
        WHERE 
            c.id = :customerId
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(array('customerId' => $customerId));

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($result) > 0) {
        $customer = array(
            "id" => $result[0]['customer_id'],
            "name" => $result[0]['name'],
            "email" => $result[0]['email'],
            "points" => $result[0]['points'],
            "wallet" => $result[0]['wallet'],
            "transactions" => array()
        );

        foreach ($result as $row) {
            if ($row['date']) {
                $customer["transactions"][] = array(
                    "date" => $row['date'],
                    "pointsEarned" => $row['points_earned'],
                    "pointsRedeemed" => $row['points_redeemed']
                );
            }
        }

        echo json_encode($customer);
    } else {
        echo json_encode(array("error" => "Customer not found"));
    }
} catch (PDOException $e) {
    echo json_encode(array("error" => $e->getMessage())); 
}
?>
