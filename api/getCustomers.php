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

    $sql = "
        SELECT 
            c.id AS customer_id, 
            c.name, 
            c.points,
            c.wallet, 
            t.date, 
            t.points_earned, 
            t.points_redeemed 
        FROM 
            customers c 
        LEFT JOIN 
            transactions t 
        ON 
            c.id = t.customer_id
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $customers = array();  

    foreach ($result as $row) {
        $customerId = $row['customer_id'];

        if (!isset($customers[$customerId])) {
            $customers[$customerId] = array(
                "id" => $customerId,
                "name" => $row['name'],
                "points" => $row['points'],
                "wallet" => $row['wallet'],
                "transactions" => array()  
            );
        }

        if ($row['date']) {
            $customers[$customerId]["transactions"][] = array(
                "date" => $row['date'],
                "pointsEarned" => $row['points_earned'],
                "pointsRedeemed" => $row['points_redeemed']
            );
        }
    }

    echo json_encode(array_values($customers));  

} catch (PDOException $e) {
    echo json_encode(array("error" => $e->getMessage())); 
}
?>
