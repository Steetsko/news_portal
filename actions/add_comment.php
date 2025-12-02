<?php
require_once "../config/db.php";
require_once "../includes/csrf.php";

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Неверный метод");
}

if (!isset($_SESSION['id'])) {
    die("Вы не авторизованы");
}

if (!check_csrf_token($_POST['csrf_token'] ?? "")) {
    die("CSRF ошибка");
}

$user_id    = $_SESSION['id'];
$article_id = (int)($_POST['article_id'] ?? 0);
$text       = trim($_POST['text'] ?? "");
$parent_id  = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;

if ($article_id <= 0 || $text === "") {
    die("Ошибка данных");
}

$stmt = $pdo->prepare("
    INSERT INTO comments (user_id, article_id, text, parent_id)
    VALUES (:user_id, :article_id, :text, :parent_id)
");

$stmt->execute([
    ':user_id'    => $user_id,
    ':article_id' => $article_id,
    ':text'       => $text,
    ':parent_id'  => $parent_id
]);

header("Location: /news_portal/public/article.php?id=" . $article_id);
exit;
