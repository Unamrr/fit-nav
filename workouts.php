<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Получаем пол и уровень подготовки из анкеты
$stmt = $conn->prepare("SELECT gender, fitness_level FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$gender = $user['gender'] ?? 'male';
$fitness_level = $user['fitness_level'] ?? 'beginner';

// Получаем упражнения, подходящие по полу и уровню
$stmt = $conn->prepare("SELECT * FROM workouts WHERE (gender = ? OR gender = 'both') AND level = ? ORDER BY name");
$stmt->bind_param("ss", $gender, $fitness_level);
$stmt->execute();
$workouts = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Тренировки — Фитнес-навигатор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Ваш план тренировок</h1>
        <p><strong>Ваш пол:</strong> <?= $gender === 'male' ? 'Мужской' : 'Женский' ?> | <strong>Уровень:</strong> <?= htmlspecialchars($fitness_level) ?></p>

        <?php if ($workouts->num_rows === 0): ?>
            <div class="alert alert-error">Для вашего пола и уровня пока нет упражнений в базе. Добавьте их через phpMyAdmin или страницу управления.</div>
        <?php else: ?>
            <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <tr style="background: #eee;">
                    <th style="padding: 8px; border: 1px solid #ccc;">Упражнение</th>
                    <th style="padding: 8px; border: 1px solid #ccc;">Тип</th>
                    <th style="padding: 8px; border: 1px solid #ccc;">Рекомендации</th>
                </tr>
                <?php while($w = $workouts->fetch_assoc()): 
                    // Получаем рекомендацию для этого упражнения
                    $stmt = $conn->prepare("SELECT technique_text FROM recommendations WHERE workout_id = ?");
                    $stmt->bind_param("i", $w['id']);
                    $stmt->execute();
                    $rec = $stmt->get_result()->fetch_assoc();
                    $technique = $rec ? $rec['technique_text'] : 'Рекомендации пока не добавлены.';
                ?>
                <tr>
                    <td style="padding: 8px; border: 1px solid #ccc;"><strong><?= htmlspecialchars($w['name']) ?></strong></td>
                    <td style="padding: 8px; border: 1px solid #ccc;"><?= htmlspecialchars($w['type']) ?></td>
                    <td style="padding: 8px; border: 1px solid #ccc; font-size: 14px;"><?= htmlspecialchars($technique) ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        <?php endif; ?>
        
        <p style="margin-top: 20px;"><a href="profile.php">← В личный кабинет</a> | <a href="index.php">На главную</a></p>
    </div>
</body>
</html>