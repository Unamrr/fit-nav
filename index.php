<?php
require_once 'config.php';
session_start();

$is_logged_in = isset($_SESSION['user_id']);
$user_login = $_SESSION['user_login'] ?? '';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Фитнес-навигатор — Главная</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Немного локальных стилей для главной */
        .hero { text-align: center; padding: 50px 20px; }
        .hero h1 { font-size: 36px; margin-bottom: 10px; }
        .hero p { font-size: 18px; color: #666; margin-bottom: 30px; }
        .btn-group { display: flex; justify-content: center; gap: 15px; flex-wrap: wrap; }
        .btn { padding: 15px 30px; font-size: 18px; border-radius: 5px; text-decoration: none; color: white; background: #3498db; transition: 0.3s; }
        .btn:hover { background: #2980b9; text-decoration: none; }
        .btn-green { background: #2ecc71; }
        .btn-green:hover { background: #27ae60; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 800px; text-align: center;">
        <div class="hero">
            <h1>Фитнес-навигатор</h1>
            <p>Твой личный помощник для поддержки здорового образа жизни студента.</p>
        </div>

        <?php if ($is_logged_in): ?>
            <h2>С возвращением, <?= htmlspecialchars($user_login) ?>!</h2>
            <div class="btn-group" style="margin-top: 20px;">
                <a href="profile.php" class="btn">Мой профиль</a>
                <a href="meal_diary.php" class="btn btn-green">Дневник питания</a>
                <a href="workouts.php" class="btn btn-green">Тренировки</a>
                <a href="progress.php" class="btn btn-green">Прогресс</a>
            </div>
            <p style="margin-top: 30px;"><a href="logout.php" style="color: #e74c3c;">Выйти</a></p>
        <?php else: ?>
            <h2>Хочешь похудеть или набрать массу?</h2>
            <p>Присоединяйся к нам! Веди дневник питания, следи за прогрессом и получай персональные тренировки.</p>
            <div class="btn-group" style="margin-top: 30px;">
                <a href="register.php" class="btn btn-green">Зарегистрироваться</a>
                <a href="login.php" class="btn">Войти</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>