<?php
// header.php
require_once 'config.php';

// Проверяем авторизацию
$current_user = null;
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $current_user = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? 'Корочки.есть'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Корочки.есть</a>
            <div class="navbar-nav">
                <a class="nav-link" href="index.php">Главная</a>
                
                <?php if ($current_user): ?>
                    <!-- Если пользователь авторизован -->
                    <?php if ($current_user['role'] == 'admin'): ?>
                        <!-- Админ: только админка и выход -->
                        <a class="nav-link" href="admin.php">Панель администратора</a>
                        <a class="nav-link" href="logout.php">Выйти (<?php echo htmlspecialchars($current_user['login']); ?>)</a>
                    <?php else: ?>
                        <!-- Обычный пользователь: заявки и выход -->
                        <a class="nav-link" href="dashboard.php">Мои заявки</a>
                        <a class="nav-link" href="create.php">Создать заявку</a>
                        <a class="nav-link" href="logout.php">Выйти (<?php echo htmlspecialchars($current_user['login']); ?>)</a>
                    <?php endif; ?>
                <?php else: ?>
                    <!-- Если пользователь НЕ авторизован -->
                    <a class="nav-link" href="auth.php">Авторизация</a>
                    <a class="nav-link" href="register.php">Регистрация</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>