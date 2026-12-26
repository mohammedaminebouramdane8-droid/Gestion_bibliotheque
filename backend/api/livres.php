<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");

require_once "../config/database.php";

try {
    $sql = "SELECT * FROM livres ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $livres = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($livres);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "message" => $e->getMessage()
    ]);
}
?>