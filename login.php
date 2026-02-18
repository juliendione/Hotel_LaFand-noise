<?php
session_start();

// Gestion des CORS pour les requêtes cross-domain
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
header('Content-Type: application/json');

// Gestion des requêtes OPTIONS (preflight)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require __DIR__ . '/db.php';

if (!isset($pdo)) {
    die(json_encode([
        "status" => "error",
        "message" => "PDO non initialisé !"
    ]));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['userType'] ?? '');

    if (empty($email) || empty($password) || empty($role)) {
        echo json_encode(["status" => "error", "message" => "Veuillez remplir tous les champs."]);
        exit;
    }

    try {
        // Sélection de l'utilisateur avec ses permissions via JOIN
        $stmt = $pdo->prepare("
            SELECT u.id, u.full_name, u.email, u.password, u.role, r.permissions
            FROM users u
            LEFT JOIN roles_permissions r ON u.role = r.role_name
            WHERE u.email = ? AND u.role = ?
        ");
        $stmt->execute([$email, $role]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Vérification du mot de passe en clair
            if ($password === $user['password']) {
                $_SESSION['user'] = [
                    "id" => $user['id'],
                    "fullName" => $user['full_name'], // Utiliser full_name de la DB
                    "email" => $user['email'],
                    "role" => $user['role'],
                    "permissions" => isset($user['permissions']) ? json_decode($user['permissions'], true) : []
                ];

                echo json_encode([
                    "status" => "success",
                    "message" => "Connexion réussie",
                    "user" => [
                        "id" => $user['id'],
                        "fullName" => $user['full_name'], // Correction ici
                        "full_name" => $user['full_name'], // Ajout pour compatibilité
                        "email" => $user['email'],
                        "role" => $user['role'],
                        "permissions" => isset($user['permissions']) ? json_decode($user['permissions'], true) : []
                    ]
                ]);
            } else {
                echo json_encode(["status" => "error", "message" => "Mot de passe incorrect"]);
            }
        } else {
            echo json_encode(["status" => "error", "message" => "Utilisateur introuvable ou rôle incorrect"]);
        }
    } catch (PDOException $e) {
        error_log("Erreur login: " . $e->getMessage());
        echo json_encode(["status" => "error", "message" => "Erreur serveur"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Méthode non autorisée"]);
}
?>