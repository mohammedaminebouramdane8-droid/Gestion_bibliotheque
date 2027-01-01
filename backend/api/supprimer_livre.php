
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "DELETE") {

    $data = json_decode(file_get_contents("php://input"), true);

    $id = $data["id"] ?? null;

    if (!$id || !filter_var($id, FILTER_VALIDATE_INT)) {
        http_response_code(400);
        echo json_encode([
            "message" => "ID invalide"
        ]);
        exit;
    }

    try {

        $sql = "DELETE FROM livres WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            http_response_code(404);
            echo json_encode([
                "message" => "Livre introuvable"
            ]);
            exit;
        }

        echo json_encode([
            "message" => "Livre supprimé avec succès"
        ]);

    } catch (PDOException $e) {

        http_response_code(500);
        echo json_encode([
            "message" => "Impossible de supprimer ce livre. Vérifiez ses emprunts."
        ]);
    }
}
