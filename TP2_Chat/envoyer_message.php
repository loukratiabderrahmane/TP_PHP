<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

if (!isset($_SESSION["user_id"])) {

    http_response_code(401);

    echo json_encode([
        "error" => "Utilisateur non connecte."
    ]);

    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "error" => "Methode non autorisee."
    ]);

    exit;
}

// Verification du token CSRF
$token = $_POST["csrf_token"] ?? "";

if (!is_string($token)
    || !isset($_SESSION["csrf_token"])
    || !hash_equals($_SESSION["csrf_token"], $token)) {

    http_response_code(403);

    echo json_encode([
        "error" => "Requête non autorisee."
    ]);

    exit;
}

require_once "database.php";

$user_id = $_SESSION["user_id"];
$message = $_POST["message"] ?? "";

if (!is_string($message)) {

    http_response_code(400);

    echo json_encode([
        "error" => "Message invalide."
    ]);

    exit;
}

$message = trim($message);

if ($message === "" || mb_strlen($message) > 1000) {

    http_response_code(400);

    echo json_encode([
        "error" => "Message vide ou trop long."
    ]);

    exit;
}

try {

    $sql = "INSERT INTO messages (user_id, message)
            VALUES (?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $user_id,
        $message
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Message envoye."
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Erreur lors de l'envoi."
    ]);
}