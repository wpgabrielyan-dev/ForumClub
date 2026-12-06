
<?php

session_start();

require_once "../db.php";

header("Content-Type: application/json; charset=UTF-8");

// Ստուգում ենք՝ օգտատերը մուտք գործա՞ծ է
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode([
        "error" => "Please log in first."
    ]);
    exit;
}

// Ստանում ենք Topic ID-ն
$topicId = filter_input(INPUT_POST, "topic_id", FILTER_VALIDATE_INT);

if (!$topicId) {
    http_response_code(400);
    echo json_encode([
        "error" => "Invalid topic ID."
    ]);
    exit;
}

try {

    // Ստուգում ենք՝ Topic-ը պատկանում է տվյալ օգտատիրոջը
    $sql = "
        SELECT id
        FROM topics
        WHERE id = :id AND user_id = :user_id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $topicId,
        ":user_id" => $_SESSION["user_id"]
    ]);

    if (!$stmt->fetch()) {
        http_response_code(403);
        echo json_encode([
            "error" => "You cannot delete this topic."
        ]);
        exit;
    }

    // Ջնջում ենք Topic-ը
    $sql = "DELETE FROM topics WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $topicId
    ]);

    echo json_encode([
        "success" => true,
        "id" => $topicId
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        "error" => "Could not delete topic."
    ]);
}

?>
