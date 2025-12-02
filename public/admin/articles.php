<?php
require_once "../../includes/auth.php";
require_admin();
require_once "../../includes/header.php";

$articles = $pdo->query("
    SELECT a.*, c.name AS category_name
    FROM articles a
    LEFT JOIN categories c ON c.id = a.category_id
    ORDER BY a.created_at DESC
")->fetchAll();
?>

<div class="container py-4 fade-in">
    <h2 class="mb-4">Статьи</h2>

    <a href="/news_portal/public/admin/article_edit.php"
       class="btn btn-success mb-3">Добавить статью</a>

    <table class="table table-striped table-bordered bg-white">
        <thead>
        <tr>
            <th>ID</th>
            <th>Заголовок</th>
            <th>Категория</th>
            <th>Дата</th>
            <th>Фото</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($articles as $a): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= htmlspecialchars($a['title']) ?></td>
                <td><?= htmlspecialchars($a['category_name'] ?? 'Без категории') ?></td>
                <td><?= $a['created_at'] ?></td>
                <td>
                    <?php if (!empty($a['image_url'])): ?>
                        <img src="<?= $a['image_url'] ?>" style="height:40px;object-fit:cover;border-radius:4px;">
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/news_portal/public/admin/article_edit.php?id=<?= $a['id'] ?>"
                       class="btn btn-sm btn-primary">Редактировать</a>
                    <a href="/news_portal/public/admin/article_delete.php?id=<?= $a['id'] ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Удалить статью?')">Удалить</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require "../../includes/footer.php"; ?>
