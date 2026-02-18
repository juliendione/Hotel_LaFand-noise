<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "hotel_management";
$port = 3306; // port par défaut de XAMPP

try {
    // PDO avec localhost et port explicite
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
    
    // Gestion des erreurs et mode de fetch
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Test optionnel pour confirmer la connexion
    // echo "Connexion PDO réussie !";

} catch(PDOException $e){
    // Journalisation de l'erreur pour debug
    error_log("Erreur de connexion BD: " . $e->getMessage());

    // Affichage JSON pour les appels AJAX
    if (php_sapi_name() !== 'cli') {
        header('Content-Type: application/json');
        die(json_encode([
            "status" => "error",
            "message" => "Erreur de connexion à la base de données"
        ]));
    } else {
        die("Erreur de connexion à la base de données: " . $e->getMessage());
    }
}
?>
