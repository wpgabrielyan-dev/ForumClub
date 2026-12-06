
<?php

session_start();

require_once "../db.php";

header("Content-Type: application/json; charset=UTF-8");

// Ստուգում ենք՝ արդյոք օգտատերը մուտք գործած է
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);

    echo json_encode([
        "error" => "Please log in first."
    ]);

    exit;
}

// Ստանում ենք մեկնաբանության ID-ն
$commentId = filter_input(INPUT_POST, "comment_id", FILTER_VALIDATE_INT);

if (!$commentId) {
    http_response_code(400);

    echo json_encode([
        "error" => "Invalid comment ID."
    ]);

    exit;
}

try {
    // Ստուգում ենք՝ արդյոք մեկնաբանությունը պատկանում է օգտատիրոջը
    $sql = "
        SELECT id
        FROM comments
        WHERE id = :id AND user_id = :user_id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $commentId,
        ":user_id" => $_SESSION["user_id"]
    ]);

    if (!$stmt->fetch()) {
        http_response_code(403);

        echo json_encode([
            "error" => "You cannot delete this comment."
        ]);

        exit;
    }

    // Ջնջում ենք մեկնաբանությունը
    // Նրա պատասխաններն էլ կջնջվեն ON DELETE CASCADE-ի շնորհիվ
    $sql = "DELETE FROM comments WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $commentId
    ]);

    echo json_encode([
        "success" => true,
        "id" => $commentId
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "error" => "Could not delete comment."
    ]);
}

?>
