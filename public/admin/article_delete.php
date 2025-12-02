<?php
require_once "../../includes/auth.php";
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM articles WHERE id = :id");
    $stmt->execute([':id' => $id]);
}

header("Location: /news_portal/public/admin/articles.php");
exit;
