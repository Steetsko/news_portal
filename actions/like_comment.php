<?php
session_start();
require_once "../config/db.php";

if (!isset($_SESSION['id'])) {
    http_response_code(403);
    echo "NOT_AUTH";
    exit;
}

$user_id    = (int)$_SESSION['id'];
$comment_id = (int)($_POST['comment_id'] ?? 0);
$value      = (int)($_POST['value'] ?? 0); // 1 или -1

if ($comment_id <= 0 || !in_array($value, [1, -1], true)) {
    http_response_code(400);
    echo "BAD_INPUT";
    exit;
}

// пишем / обновляем лайк
$stmt = $pdo->prepare("
    INSERT INTO comment_likes (user_id, comment_id, value)
    VALUES (:u, :c, :v)
    ON CONFLICT (user_id, comment_id)
    DO UPDATE SET value = EXCLUDED.value
");
$stmt->execute([
    ':u' => $user_id,
    ':c' => $comment_id,
    ':v' => $value,
]);

// пересчитываем
$countStmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(CASE WHEN value = 1 THEN 1 ELSE 0 END), 0) AS likes,
        COALESCE(SUM(CASE WHEN value = -1 THEN 1 ELSE 0 END), 0) AS dislikes
    FROM comment_likes
    WHERE comment_id = :c
");
$countStmt->execute([':c' => $comment_id]);
$data = $countStmt->fetch(PDO::FETCH_ASSOC);

header("Content-Type: application/json; charset=utf-8");
echo json_encode($data);
