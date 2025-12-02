<?php
require_once "../../includes/auth.php";
require_admin();
require_once "../../includes/csrf.php";
require_once "../../includes/header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

$article = null;
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $article = $stmt->fetch();
}
?>

<div class="container py-4 fade-in">
    <h2 class="mb-4">
        <?= $article ? "Редактирование статьи #{$article['id']}" : "Новая статья" ?>
    </h2>

    <form method="post"
          action="/news_portal/actions/<?= $article ? 'update_article.php' : 'add_article.php' ?>"
          enctype="multipart/form-data"
          class="card p-4 bg-white">

      
        <?php if ($article): ?>
            <input type="hidden" name="id" value="<?= $article['id'] ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label class="form-label">Заголовок</label>
            <input class="form-control" name="title" required
                   value="<?= htmlspecialchars($article['title'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Категория</label>
            <select class="form-select" name="category_id">
                <option value="">Без категории</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"
                        <?= !empty($article['category_id']) && $article['category_id'] == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Текст</label>
            <textarea class="form-control" name="text" rows="8" required><?=
                htmlspecialchars($article['text'] ?? '')
            ?></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Фото статьи (опционально)</label>
            <input class="form-control" type="file" name="image">
            <?php if (!empty($article['image_url'])): ?>
                <img src="<?= $article['image_url'] ?>" class="img-fluid rounded mt-2"
                     style="max-height:150px;object-fit:cover;">
            <?php endif; ?>
        </div>
<div class="mb-3">
    <label class="form-label">Ссылка на изображение (URL)</label>
    <input class="form-control" name="image_url_manual"
           value="<?= $article['image_url'] ?? '' ?>">
    <small class="text-muted">Можно вставить ссылку на картинку из интернета.</small>
<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary flex-fill">Сохранить</button>
    <a href="/news_portal/public/admin/index.php" class="btn btn-secondary flex-fill">Отмена</a>
</div>


<?php require "../../includes/footer.php"; ?>
