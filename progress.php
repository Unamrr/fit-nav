<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Получаем целевую массу
$stmt = $conn->prepare("SELECT target_weight FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$target_weight = $user['target_weight'] ?? 0;

// Добавление веса
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $weight = (float)($_POST['weight'] ?? 0);
    $date = date('Y-m-d'); // Сегодняшняя дата

    if ($weight < 30 || $weight > 300) {
        $error = 'Вес должен быть от 30 до 300 кг.';
    } else {
        $stmt = $conn->prepare("INSERT INTO weight_tracker (user_id, weight, date) VALUES (?, ?, ?)");
        $stmt->bind_param("ids", $user_id, $weight, $date);
        if ($stmt->execute()) {
            $message = 'Вес успешно записан!';
        } else {
            $error = 'Ошибка сохранения.';
        }
    }
}

// Получаем историю
$stmt = $conn->prepare("SELECT * FROM weight_tracker WHERE user_id = ? ORDER BY date DESC, id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$history = $stmt->get_result();

// Получаем последний вес
$last_weight = null;
$stmt = $conn->prepare("SELECT weight FROM weight_tracker WHERE user_id = ? ORDER BY date DESC, id DESC LIMIT 1");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
if ($res) $last_weight = $res['weight'];

$diff = 0;
if ($last_weight !== null) {
    $diff = round($last_weight - $target_weight, 1);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Прогресс — Фитнес-навигатор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Отслеживание прогресса</h1>
        
        <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <?php if ($last_weight !== null): ?>
            <div class="result-box">
                <p><strong>Ваш последний вес:</strong> <?= $last_weight ?> кг</p>
                <p><strong>Целевой вес:</strong> <?= $target_weight ?> кг</p>
                <p>
                    <?php if ($diff > 0): ?>
                        Вам осталось сбросить: <strong style="color: #e74c3c;"><?= $diff ?> кг</strong>
                    <?php elseif ($diff < 0): ?>
                        Вам осталось набрать: <strong style="color: #2ecc71;"><?= abs($diff) ?> кг</strong>
                    <?php else: ?>
                        <strong style="color: #2ecc71;">Вы достигли цели!</strong>
                    <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <h3>Записать новый вес</h3>
        <form method="POST">
            <label>Текущий вес (кг):</label>
            <input type="number" step="0.1" name="weight" min="30" max="300" required>
            <button type="submit">Записать</button>
        </form>

        <h3>История взвешиваний</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background: #eee;">
                <th style="padding: 8px; border: 1px solid #ccc;">Дата</th>
                <th style="padding: 8px; border: 1px solid #ccc;">Вес (кг)</th>
            </tr>
            <?php while($row = $history->fetch_assoc()): ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= $row['date'] ?></td>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= $row['weight'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
        <p style="margin-top: 20px;"><a href="profile.php">← В личный кабинет</a> | <a href="index.php">На главную</a></p>
    </div>
</body>
</html>