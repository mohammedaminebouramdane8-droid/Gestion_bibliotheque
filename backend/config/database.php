
<?php
$host = "127.0.0.1";
$dbname = "gestion_bibliotheque";
$user = "phpuser";
$password = "Amine2026";

try {
    $pdo = new PDO(
        "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4",
        $user,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
