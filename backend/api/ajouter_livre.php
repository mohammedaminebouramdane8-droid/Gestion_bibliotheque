<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(204);
    exit;
}

require_once "../config/database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    $titre = trim($data["titre"] ?? "");
    $auteur = trim($data["auteur"] ?? "");
    $quantite = $data["quantite"] ?? null;

    if ($titre === "" || $auteur === "" || $quantite === null) {
        http_response_code(400);
        echo json_encode([
            "message" => "Tous les champs sont obligatoires"
        ]);
        exit;
    }

    if (!is_numeric($quantite) || (int)$quantite < 0) {
        http_response_code(400);
        echo json_encode([
            "message" => "Quantité invalide"
        ]);
        exit;
    }

    try {

        $sql = "INSERT INTO livres (titre, auteur, quantite)
                VALUES (:titre, :auteur, :quantite)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":titre" => $titre,
            ":auteur" => $auteur,
            ":quantite" => (int)$quantite
        ]);

        http_response_code(201);

        echo json_encode([
            "message" => "Livre ajouté avec succès",
            "id" => $pdo->lastInsertId()
        ]);

    } catch (PDOException $e) {

        http_response_code(500);

        echo json_encode([
            "message" => "Erreur lors de l'ajout du livre"
        ]);
    }

} else {

    http_response_code(405);

    echo json_encode([
        "message" => "Méthode non autorisée"
    ]);
}