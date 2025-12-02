<?php
session_start();
require_once "../config/db.php";

// Проверяем авторизацию
if (!isset($_SESSION['id'])) {
    exit("ACCESS DENIED");
}

// Получаем параметры
$comment_id = intval($_GET['id'] ?? 0);
$article_id = intval($_GET['article'] ?? 0);

if ($comment_id <= 0 || $article_id <= 0) {
    exit("ERROR");
}

// Загружаем комментарий
$stmt = $pdo->prepare("SELECT * FROM comments WHERE id = :id");
$stmt->execute(['id' => $comment_id]);
$comment = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$comment) {
    exit("ERROR");
}

// Проверка прав
$isOwner = ($comment['user_id'] == $_SESSION['id']);
$isAdmin = ($_SESSION['role'] === 'admin');

if (!$isOwner && !$isAdmin) {
    exit("ACCESS DENIED");
}

// Удаляем
$stmt = $pdo->prepare("DELETE FROM comments WHERE id = :id");
$stmt->execute(['id' => $comment_id]);

// Возвращаемся назад
header("Location: /news_portal/public/article.php?id=" . $article_id);
exit;
