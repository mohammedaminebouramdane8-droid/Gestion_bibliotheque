
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "PUT") {

    $data = json_decode(file_get_contents("php://input"), true);

    $id = $data["id"] ?? null;
    $titre = trim($data["titre"] ?? "");
    $auteur = trim($data["auteur"] ?? "");
    $quantite = $data["quantite"] ?? null;

    if (!$id || $titre === "" || $auteur === "" || $quantite === null) {
        http_response_code(400);
        echo json_encode([
            "message" => "Tous les champs sont obligatoires"
        ]);
        exit;
    }

    if (!filter_var($id, FILTER_VALIDATE_INT) ||
        !filter_var($quantite, FILTER_VALIDATE_INT) ||
        $quantite < 0) {

        http_response_code(400);
        echo json_encode([
            "message" => "ID ou quantité invalide"
        ]);
        exit;
    }

    try {

        $sql = "UPDATE livres
                SET titre = :titre,
                    auteur = :auteur,
                    quantite = :quantite
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":titre" => $titre,
            ":auteur" => $auteur,
            ":quantite" => $quantite,
            ":id" => $id
        ]);

        if ($stmt->rowCount() === 0) {
            $check = $pdo->prepare("SELECT id FROM livres WHERE id = ?");
            $check->execute([$id]);

            if (!$check->fetch()) {
                http_response_code(404);
                echo json_encode([
                    "message" => "Livre introuvable"
                ]);
                exit;
            }
        }

        echo json_encode([
            "message" => "Livre modifié avec succès"
        ]);

    } catch (PDOException $e) {

        http_response_code(500);
        echo json_encode([
            "message" => "Erreur lors de la modification"
        ]);
    }
}
