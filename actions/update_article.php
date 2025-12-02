<?php
require_once "../includes/auth.php";
require_admin();
require_once "../includes/csrf.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Неверный метод.");
}

if (!check_csrf_token($_POST['csrf_token'] ?? null)) {
    die("CSRF токен недействителен.");
}

$id          = (int)($_POST['id'] ?? 0);
$title       = trim($_POST['title'] ?? '');
$text        = trim($_POST['text'] ?? '');
$category_id = $_POST['category_id'] !== '' ? (int)$_POST['category_id'] : null;

if ($id <= 0 || $title === '' || $text === '') {
    die("Неверные данные.");
}

$old = $pdo->prepare("SELECT image_url FROM articles WHERE id = :id");
$old->execute([':id' => $id]);
$old_article = $old->fetch();

$image_url = $old_article['image_url'] ?? null;

// 1. Если загружен файл — используем его
if (!empty($_FILES['image']['name'])) {

    $tmp      = $_FILES['image']['tmp_name'];
    $name     = basename($_FILES['image']['name']);
    $ext      = pathinfo($name, PATHINFO_EXTENSION);
    $filename = uniqid('art_', true) . '.' . $ext;
    $dir_fs   = __DIR__ . "/../uploads/articles/";
    $dir_url  = "/news_portal/uploads/articles/" . $filename;

    if (!is_dir($dir_fs)) mkdir($dir_fs, 0777, true);

    if (move_uploaded_file($tmp, $dir_fs . $filename)) {
        $image_url = $dir_url;
    }
}

// 2. Если файла нет, но указана ссылка → берём ссылку
if (empty($_FILES['image']['name']) && !empty($_POST['image_url_manual'])) {
    $image_url = trim($_POST['image_url_manual']);
}


$sql = "UPDATE articles
        SET title = :t,
            category_id = :c,
            text = :x,
            image_url = :img
        WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':t'   => $title,
    ':c'   => $category_id,
    ':x'   => $text,
    ':img' => $image_url,
    ':id'  => $id
]);

header("Location: /news_portal/public/admin/articles.php");
exit;
