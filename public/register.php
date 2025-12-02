<?php
require_once "../config/db.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $errors[] = "Все поля обязательны.";
    } else {

        // проверим, нет ли такого email
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email ILIKE :e");
        $stmt->execute([':e' => $email]);
        if ($stmt->fetch()) {
            $errors[] = "Пользователь с таким email уже существует.";
        } else {
            // ВАЖНО: СТОРИМ ПАРОЛЬ БЕЗ ХЭША
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO users (name, email, password_hash, role)
                    VALUES (:n, :e, :p, 'user')
                ");
                $stmt->execute([
                    ':n' => $name,
                    ':e' => $email,
                    ':p' => $password
                ]);

                header("Location: /news_portal/public/login.php");
                exit;
            } catch (PDOException $e) {
                $errors[] = "Ошибка регистрации: " . $e->getMessage();
            }
        }
    }
}

require_once "../includes/header.php";
?>

<div class="container py-5" style="max-width: 480px;">
    <h2 class="mb-4 text-center">Регистрация</h2>

    <?php if ($errors): ?>
        <div class="alert alert-danger"><?= implode("<br>", $errors) ?></div>
    <?php endif; ?>

    <form method="post" class="card p-4 bg-white">
        <div class="mb-3">
            <label class="form-label">Имя</label>
            <input class="form-control" name="name" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" type="email" name="email" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Пароль</label>
            <input class="form-control" type="password" name="password" required>
        </div>

        <button class="btn btn-primary w-100">Зарегистрироваться</button>
    </form>
</div>

<?php require "../includes/footer.php"; ?>
