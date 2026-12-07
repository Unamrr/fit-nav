<?php
require_once 'config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';

// Получаем норму калорий пользователя
$stmt = $conn->prepare("SELECT daily_calories FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$daily_norm = $user['daily_calories'] ?? 2000;

// Обработка добавления записи
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $product_id = (int)$_POST['product_id'];
    $meal_type = $_POST['meal_type'];
    $portion = (int)$_POST['portion'];
    $date = date('Y-m-d');

    $stmt = $conn->prepare("SELECT calories_per_100g FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();
    
    if ($prod) {
        $calories = round(($portion / 100) * $prod['calories_per_100g'], 1);
        
        $stmt = $conn->prepare("INSERT INTO meal_diary (user_id, product_id, meal_type, portion_weight, calories, date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iisids", $user_id, $product_id, $meal_type, $portion, $calories, $date);
        if ($stmt->execute()) {
            $message = 'Запись добавлена!';
        }
    }
}

// Получаем записи за сегодня
$today = date('Y-m-d');
$stmt = $conn->prepare("SELECT md.*, p.name FROM meal_diary md JOIN products p ON md.product_id = p.id WHERE md.user_id = ? AND md.date = ? ORDER BY md.id DESC");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$diary = $stmt->get_result();

$total_calories = 0;
$diary_rows = [];
while ($row = $diary->fetch_assoc()) {
    $total_calories += $row['calories'];
    $diary_rows[] = $row;
}

// Получаем список продуктов
$products_list = $conn->query("SELECT id, name, calories_per_100g FROM products ORDER BY name");
$all_products = [];
while($p = $products_list->fetch_assoc()) { $all_products[] = $p; }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Дневник питания</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Дневник питания</h1>
        <p><strong>Ваша норма:</strong> <?= $daily_norm ?> ккал</p>
        
        <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>

        <form method="POST">
            <label>Приём пищи:</label>
            <select name="meal_type" required>
                <option value="breakfast">Завтрак</option>
                <option value="lunch">Обед</option>
                <option value="dinner">Ужин</option>
                <option value="snack">Перекус</option>
            </select>
            
            <label>Продукт:</label>
            <select name="product_id" required>
                <?php foreach($all_products as $p): ?>
                    <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (<?= $p['calories_per_100g'] ?> ккал)</option>
                <?php endforeach; ?>
            </select>
            <div style="margin-top: -5px; margin-bottom: 10px; font-size: 14px;">
                <a href="add_products.php?return=diary">➕ Добавить новый продукт</a>
            </div>
            
            <label>Вес порции (г):</label>
            <input type="number" name="portion" min="1" max="2000" required>
            
            <button type="submit" name="add">Добавить</button>
        </form>

        <h3>Итого за сегодня: <?= $total_calories ?> ккал</h3>
        <?php if ($total_calories > $daily_norm): ?>
            <div class="alert alert-error">Вы превысили норму на <?= $total_calories - $daily_norm ?> ккал!</div>
        <?php elseif ($total_calories > $daily_norm * 0.9): ?>
            <div class="alert" style="background: #fff3cd; color: #856404;">Вы близко к норме.</div>
        <?php elseif ($total_calories > 0): ?>
            <div class="alert alert-success">Вы в норме!</div>
        <?php endif; ?>

        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background: #eee;">
                <th style="padding: 8px; border: 1px solid #ccc;">Приём</th>
                <th style="padding: 8px; border: 1px solid #ccc;">Продукт</th>
                <th style="padding: 8px; border: 1px solid #ccc;">Вес (г)</th>
                <th style="padding: 8px; border: 1px solid #ccc;">Ккал</th>
            </tr>
            <?php foreach($diary_rows as $row): ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= $row['meal_type'] ?></td>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= htmlspecialchars($row['name']) ?></td>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= $row['portion_weight'] ?></td>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= $row['calories'] ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        <p style="margin-top: 20px;"><a href="profile.php">← В личный кабинет</a> | <a href="index.php">На главную</a></p>
    </div>
</body>
</html>