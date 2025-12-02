<?php
require_once "../config/db.php";
require_once "../includes/csrf.php";
require_once "../includes/header.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { die("Неверный ID статьи"); }

$stmt = $pdo->prepare("
    SELECT a.*, c.name AS category_name
    FROM articles a
    LEFT JOIN categories c ON c.id = a.category_id
    WHERE a.id = :id
");
$stmt->execute([':id' => $id]);
$article = $stmt->fetch();

if (!$article) { die("Статья не найдена"); }

// Загружаем комментарии сразу с лайками, дизлайками
$comment_stmt = $pdo->prepare("
    SELECT cm.*,
           u.name,
           COALESCE(SUM(CASE WHEN cl.value = 1 THEN 1 END), 0) AS likes,
           COALESCE(SUM(CASE WHEN cl.value = -1 THEN 1 END), 0) AS dislikes
    FROM comments cm
    JOIN users u ON u.id = cm.user_id
    LEFT JOIN comment_likes cl ON cl.comment_id = cm.id
    WHERE cm.article_id = :id
    GROUP BY cm.id, u.name
    ORDER BY cm.created_at ASC
");
$comment_stmt->execute([':id' => $id]);
$comments = $comment_stmt->fetchAll(PDO::FETCH_ASSOC);

/* ----------- СТРОИМ ДЕРЕВО КОММЕНТАРИЕВ ----------- */

$tree = [];
$byId = [];

foreach ($comments as $c) {
    $c['children'] = [];
    $byId[$c['id']] = $c;
}

foreach ($byId as $cid => &$node) {
    if (!empty($node['parent_id'])) {
        $byId[$node['parent_id']]['children'][] = &$node;
    } else {
        $tree[] = &$node;
    }
}
unset($node);

/* ----------- РЕКУРСИВНЫЙ ВЫВОД КОММЕНТАРИЕВ ----------- */

function renderComments($items, $articleId, $level = 0)
{
    if (!$items) return;

    foreach ($items as $c):

        $indent = $level * 30; // отступ для вложенных ответов
        ?>

        <div class="comment-item p-3 mb-3 rounded shadow-sm bg-white"
             style="margin-left: <?= $indent ?>px">

            <!-- Лайки -->
            <div class="d-flex align-items-center gap-3 mb-2">
                <button class="btn btn-sm btn-outline-success like-btn"
                        data-id="<?= $c['id'] ?>" data-value="1">👍</button>

                <button class="btn btn-sm btn-outline-danger dislike-btn"
                        data-id="<?= $c['id'] ?>" data-value="-1">👎</button>

                <span id="likes-<?= $c['id'] ?>" class="fw-bold">
                    <?= (int)$c['likes'] ?>
                </span>
                <span class="text-muted">/</span>
                <span id="dislikes-<?= $c['id'] ?>" class="fw-bold">
                    <?= (int)$c['dislikes'] ?>
                </span>
            </div>

            <!-- Автор + текст -->
            <strong><?= htmlspecialchars($c['name']) ?></strong>
            <div class="mt-1"><?= nl2br(htmlspecialchars($c['text'])) ?></div>

            <!-- Кнопки -->
            <div class="mt-3 d-flex gap-3">
                <?php if (isset($_SESSION['id'])): ?>
                    <a href="#" class="reply-btn" data-id="<?= $c['id'] ?>">Ответить</a>
                <?php endif; ?>

                <?php if (isset($_SESSION['id']) &&
                    ($_SESSION['role'] === 'admin' || $c['user_id'] == $_SESSION['id'])): ?>
                    <a href="/news_portal/actions/delete_comment.php?id=<?= $c['id'] ?>&article=<?= $articleId ?>"
                       class="text-danger"
                       onclick="return confirm('Удалить комментарий?');">Удалить</a>
                <?php endif; ?>
            </div>

            <!-- Форма ответа -->
            <?php if (isset($_SESSION['id'])): ?>
                <div id="reply-box-<?= $c['id'] ?>" class="d-none mt-3">
                    <form method="post" action="/news_portal/actions/add_comment.php">
                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                        <input type="hidden" name="article_id" value="<?= $articleId ?>">
                        <input type="hidden" name="parent_id" value="<?= $c['id'] ?>">

                        <textarea name="text" class="form-control mb-2" rows="2"
                                  placeholder="Ваш ответ..." required></textarea>

                        <button class="btn btn-primary btn-sm">Отправить</button>
                    </form>
                </div>
            <?php endif; ?>

        </div>

        <?php
        // РЕКУРСИВНО выводим детей
        renderComments($c['children'], $articleId, $level + 1);

    endforeach;
}

?>

<!-- ------------------ ARTICLE ------------------ -->

<div class="container py-4 fade-in">

    <div class="article-container mb-4">
        <?php if (!empty($article['image_url'])): ?>
            <img src="<?= $article['image_url'] ?>" class="img-fluid rounded mb-4"
                 style="max-height:450px; object-fit:cover;">
        <?php endif; ?>

        <h2><?= htmlspecialchars($article['title']) ?></h2>
        <p class="article-meta">
            <?= htmlspecialchars($article['category_name'] ?? 'Без категории') ?> •
            <?= $article['created_at'] ?>
        </p>

        <p><?= nl2br(htmlspecialchars($article['text'])) ?></p>
    </div>


    <!-- -------- КОММЕНТАРИИ -------- -->

    <h3 class="mt-5 mb-3">Комментарии</h3>

    <?php if (empty($tree)): ?>
        <div class="alert alert-secondary">Пока нет комментариев. Будьте первым!</div>
    <?php else: ?>
        <?php renderComments($tree, $article['id']); ?>
    <?php endif; ?>



    <!-- -------- ФОРМА НОВОГО КОРНЕВОГО КОММЕНТАРИЯ -------- -->

    <?php if (isset($_SESSION['id'])): ?>
        <div class="p-3 bg-white shadow-sm rounded mt-4" style="max-width: 900px;">
            <form method="post" action="/news_portal/actions/add_comment.php">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="article_id" value="<?= $article['id'] ?>">

                <textarea name="text" rows="3" class="form-control mb-3"
                          placeholder="Ваш комментарий..." required></textarea>

                <button class="btn btn-primary">Добавить комментарий</button>
            </form>
        </div>
    <?php else: ?>
        <div class="alert alert-info mt-3">
            Чтобы оставить комментарий — <a href="/news_portal/public/login.php">войдите</a>.
        </div>
    <?php endif; ?>


</div>

<!-- -------- JS: ЛАЙКИ / ОТВЕТЫ -------- -->

<script>
document.addEventListener("DOMContentLoaded", () => {

    // Лайк / дизлайк
    document.querySelectorAll(".like-btn, .dislike-btn").forEach(btn => {
        btn.addEventListener("click", e => {
            e.preventDefault();

            const id = btn.dataset.id;
            const value = btn.dataset.value;

            fetch("/news_portal/actions/like_comment.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `comment_id=${id}&value=${value}`
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById(`likes-${id}`).textContent = data.likes;
                document.getElementById(`dislikes-${id}`).textContent = data.dislikes;
            });
        });
    });

    // Ответы
    document.querySelectorAll(".reply-btn").forEach(btn => {
        btn.addEventListener("click", e => {
            e.preventDefault();
            const box = document.getElementById("reply-box-" + btn.dataset.id);
            box.classList.toggle("d-none");
        });
    });

});
</script>

<?php require "../includes/footer.php"; ?>
