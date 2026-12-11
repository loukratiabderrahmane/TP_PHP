<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

// Vérifier l'authentification
if (!isset($_SESSION["user_id"])) {

    http_response_code(401);

    echo json_encode([
        "error" => "Utilisateur non connecté."
    ]);

    exit;
}

require_once "database.php";

try {

    $sql = "SELECT messages.id,
                   messages.user_id,
                   users.username,
                   messages.message,
                   messages.created_at

            FROM messages

            INNER JOIN users
            ON messages.user_id = users.id

            ORDER BY messages.id ASC";

    $stmt = $pdo->query($sql);

    $messages = $stmt->fetchAll();

    echo json_encode(
        $messages,
        JSON_UNESCAPED_UNICODE
    );

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Impossible de récupérer les messages."
    ]);
}