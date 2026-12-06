
<?php

session_start();

require_once "../db.php";

header("Content-Type: application/json; charset=UTF-8");

// Ստուգում ենք՝ արդյոք օգտատերը մուտք է գործել
if (!isset($_SESSION["user_id"])) {
    http_response_code(401);
    echo json_encode(["error" => "Please log in first."]);
    exit;
}

// Ստանում ենք ուղարկված տվյալները
$topicId = filter_input(INPUT_POST, "topic_id", FILTER_VALIDATE_INT);

$parentId = !empty($_POST["parent_id"])
    ? filter_var($_POST["parent_id"], FILTER_VALIDATE_INT)
    : null;

$content = trim($_POST["content"] ?? "");

// Ստուգում ենք տվյալները
if (!$topicId || $content === "") {
    http_response_code(400);
    echo json_encode(["error" => "Invalid comment data."]);
    exit;
}

if (!mb_check_encoding($content, "UTF-8")) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid comment encoding."]);
    exit;
}

// Ստուգում ենք՝ արդյոք Topic-ը գոյություն ունի
$stmt = $pdo->prepare("
    SELECT id
    FROM topics
    WHERE id = :id
");

$stmt->execute([":id" => $topicId]);

if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(["error" => "Topic not found."]);
    exit;
}

// Եթե սա պատասխան է, ստուգում ենք ծնող մեկնաբանությունը
if ($parentId !== null) {
    $stmt = $pdo->prepare("
        SELECT id
        FROM comments
        WHERE id = :parent_id
          AND topic_id = :topic_id
          AND parent_id IS NULL
    ");

    $stmt->execute([
        ":parent_id" => $parentId,
        ":topic_id" => $topicId
    ]);

    if (!$stmt->fetch()) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid parent comment."]);
        exit;
    }
}

// Պահպանում ենք մեկնաբանությունը տվյալների բազայում
$sql = "
    INSERT INTO comments (user_id, topic_id, parent_id, content)
    VALUES (:user_id, :topic_id, :parent_id, :content)
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":user_id" => $_SESSION["user_id"],
    ":topic_id" => $topicId,
    ":parent_id" => $parentId,
    ":content" => $content
]);

// Վերադարձնում ենք պահպանված տվյալները
echo json_encode([
    "success" => true,
    "id" => (int)$pdo->lastInsertId(),
    "username" => $_SESSION["username"],
    "content" => $content,
    "created_at" => date("F d, Y")
]);

?>
