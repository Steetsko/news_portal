<?php
require_once "../config/db.php";
require_once "../includes/header.php";

$search   = $_GET['search']   ?? "";
$category = $_GET['category'] ?? "";

$sql = "SELECT a.*, c.name AS category_name
        FROM articles a
        LEFT JOIN categories c ON c.id = a.category_id
        WHERE 1=1";
$params = [];

if ($search !== "") {
    $sql .= " AND (a.title ILIKE :s OR a.text ILIKE :s)";
    $params[':s'] = "%$search%";
}
if ($category !== "") {
    $sql .= " AND a.category_id = :c";
    $params[':c'] = $category;
}
$sql .= " ORDER BY a.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$articles = $stmt->fetchAll();

$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
?>

<div class="container py-4 fade-in">

    <form class="row mb-4 filter-box">
        <div class="col-md-5 mb-2">
            <input name="search" class="form-control" placeholder="Поиск новостей..."
                   value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3 mb-2">
            <select name="category" class="form-select">
                <option value="">Все категории</option>
                <?php foreach ($cats as $c): ?>
                    <option value="<?= $c['id'] ?>"
                        <?= $category == $c['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 mb-2">
            <button class="btn btn-primary w-100">Фильтровать</button>
        </div>
    </form>

    <div class="row">
        <?php if (!$articles): ?>
            <p class="text-center text-muted">Новостей не найдено.</p>
        <?php endif; ?>

        <?php foreach ($articles as $a): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <?php if (!empty($a['image_url'])): ?>
                        <img src="<?= $a['image_url'] ?>" class="article-thumb" alt="">
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <span class="category-badge">
                            <?= htmlspecialchars($a['category_name'] ?? 'Без категории') ?>
                        </span>
                        <h5><?= htmlspecialchars($a['title']) ?></h5>
                        <p class="flex-grow-1">
                            <?= htmlspecialchars(mb_substr($a['text'], 0, 150)) ?>...
                        </p>
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <small class="text-muted"><?= $a['created_at'] ?></small>
                            <a href="/news_portal/public/article.php?id=<?= $a['id'] ?>"
                               class="btn btn-outline-primary btn-sm">Читать</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

<?php require_once "../includes/footer.php"; ?>
