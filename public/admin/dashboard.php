<?php
// public/admin/dashboard.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../../config/db.php";
require_once "../../includes/header.php";

// проверяем, что зашёл именно админ
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: /news_portal/public/login.php");
    exit;
}

// ------- ОБЩАЯ СТАТИСТИКА -------

$totalUsers     = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalAdmins    = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$totalArticles  = (int)$pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();
$totalComments  = (int)$pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();

// статьи по категориям
$categoryStats = $pdo->query("
    SELECT c.name, COUNT(a.id) AS articles_count
    FROM categories c
    LEFT JOIN articles a ON a.category_id = c.id
    GROUP BY c.id, c.name
    ORDER BY articles_count DESC
")->fetchAll(PDO::FETCH_ASSOC);

// топ статей по количеству комментариев
$topArticles = $pdo->query("
    SELECT a.id, a.title, COUNT(c.id) AS comments_count
    FROM articles a
    LEFT JOIN comments c ON c.article_id = a.id
    GROUP BY a.id, a.title
    ORDER BY comments_count DESC, a.created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// последние пользователи
$recentUsers = $pdo->query("
    SELECT name, email, role, created_at
    FROM users
    ORDER BY created_at DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>

<main style="background:#f8fafc; min-height:100vh;"> 
<div class="container py-4 fade-in">

    <h1 class="mb-4">Админ-панель</h1>

    <!-- Общие цифры -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <div class="h4 mb-1"><?= $totalUsers ?></div>
                    <div class="text-muted">Пользователи</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <div class="h4 mb-1"><?= $totalAdmins ?></div>
                    <div class="text-muted">Админы</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <div class="h4 mb-1"><?= $totalArticles ?></div>
                    <div class="text-muted">Статьи</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100 text-center">
                <div class="card-body">
                    <div class="h4 mb-1"><?= $totalComments ?></div>
                    <div class="text-muted">Комментарии</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Статьи по категориям -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0">
                    <strong>Статьи по категориям</strong>
                </div>
                <div class="card-body p-0">

                    <?php if (!$categoryStats): ?>
                        <div class="p-3 text-muted">Категорий или статей пока нет.</div>
                    <?php else: ?>
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Категория</th>
                                    <th class="text-end">Статей</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categoryStats as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['name']) ?></td>
                                        <td class="text-end"><?= (int)$row['articles_count'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <!-- Топ статей по комментариям -->
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0">
                    <strong>Самые обсуждаемые статьи</strong>
                </div>
                <div class="card-body p-0">

                    <?php if (!$topArticles): ?>
                        <div class="p-3 text-muted">Пока нет статей или комментариев.</div>
                    <?php else: ?>
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Статья</th>
                                    <th class="text-end">Комментов</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($topArticles as $row): ?>
                                    <tr>
                                        <td>
                                            <a href="/news_portal/public/article.php?id=<?= (int)$row['id'] ?>">
                                                <?= htmlspecialchars($row['title']) ?>
                                            </a>
                                        </td>
                                        <td class="text-end"><?= (int)$row['comments_count'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <!-- Последние пользователи -->
    <div class="card shadow-sm border-0 mt-4">
        <div class="card-header bg-white border-0">
            <strong>Последние зарегистрированные пользователи</strong>
        </div>
        <div class="card-body p-0">

            <?php if (!$recentUsers): ?>
                <div class="p-3 text-muted">Пользователей пока нет.</div>
            <?php else: ?>
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Роль</th>
                            <th>Дата регистрации</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentUsers as $user): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['role']) ?></td>
                                <td><?= htmlspecialchars($user['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>

        </div>
    </div>

</div>
</main>

<?php require "../../includes/footer.php"; ?>
