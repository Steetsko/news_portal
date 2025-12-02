<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!doctype html>
<html lang="ru">
  <style>
    html, body {
        height: 100%;
        margin: 0;
        display: flex;
        flex-direction: column;
        background: #f5f5f5;
    }

    .page-content {
        flex: 1; /* занимает всё пространство между шапкой и футером */
        display: flex;
        flex-direction: column;
    }
</style>

<head>
    <meta charset="UTF-8">
    <title>News Portal</title>
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/news_portal/assets/css/style.css">
</head>
<body>
<div class="page-content">

<nav class="navbar navbar-expand-lg navbar-dark" style="background:#0f172a;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/news_portal/public/index.php">News Portal</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="/news_portal/public/index.php">Главная</a>
                </li>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <li class="nav-item">
        <a class="nav-link" href="/news_portal/public/admin/dashboard.php">Админ: панель</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="/news_portal/public/admin/articles.php">Админ: статьи</a>
    </li>
<?php endif; ?>

            </ul>

            <ul class="navbar-nav">
                <?php if (!empty($_SESSION['id'])): ?>
                    <span class="navbar-text text-light me-3">
                        Привет, <?= htmlspecialchars($_SESSION['name']); ?>
                    </span>
                    <a href="/news_portal/public/logout.php"
                       class="btn btn-outline-light btn-sm">Выйти</a>
                <?php else: ?>
                    <a href="/news_portal/public/login.php"
                       class="btn btn-outline-light btn-sm me-2">Вход</a>
                    <a href="/news_portal/public/register.php"
                       class="btn btn-primary btn-sm">Регистрация</a>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
