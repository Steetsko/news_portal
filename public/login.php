<?php
require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ЧИСТЫЕ ДАННЫЕ ИЗ ФОРМЫ
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Введите email и пароль.";
    } else {
        // ИЩЕМ ПОЛЬЗОВАТЕЛЯ ПО EMAIL (без учёта регистра)
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email ILIKE :e");
        $stmt->execute([':e' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            $errors[] = "Пользователь с таким email не найден.";
        } else {
            // ВНИМАНИЕ: password_hash В БД ХРАНИТ ЧИСТЫЙ ПАРОЛЬ
            if ($password === $user['password_hash']) {
                // УСПЕШНЫЙ ВХОД
                $_SESSION['id']   = $user['id'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                header("Location: /news_portal/public/index.php");
                exit;
            } else {
                $errors[] = "Неверный пароль.";
            }
        }
    }
}

require_once "../includes/header.php";
?>

<div class="container py-5" style="max-width: 480px;">
    <h2 class="mb-4 text-center">Вход</h2>

    <?php if ($errors): ?>
        <div class="alert alert-danger"><?= implode("<br>", $errors) ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4 bg-white">
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email"
                   required autofocus>
        </div>

        <div class="mb-3">
            <label class="form-label">Пароль</label>
            <input class="form-control" type="password" name="password"
                   required>
        </div>

        <button class="btn btn-primary w-100">Войти</button>

        <p class="mt-3 mb-0 text-center">
            Нет аккаунта?
            <a href="/news_portal/public/register.php">Регистрация</a>
        </p>
    </form>
</div>

<?php require "../includes/footer.php"; ?>
