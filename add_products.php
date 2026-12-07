<?php
require_once 'config.php';
session_start();

$message = '';
$return_to = $_GET['return'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $calories = (float)($_POST['calories'] ?? 0);
    $return_to_post = $_POST['return_to'] ?? '';

    if (!empty($name) && $calories > 0) {
        $stmt = $conn->prepare("INSERT INTO products (name, calories_per_100g) VALUES (?, ?)");
        $stmt->bind_param("sd", $name, $calories);
        if ($stmt->execute()) {
            if ($return_to_post === 'diary') {
                header('Location: meal_diary.php');
                exit;
            }
            $message = 'Продукт добавлен!';
        }
    } else {
        $message = 'Заполните все поля корректно.';
    }
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавление продуктов</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Справочник продуктов</h1>
        <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="return_to" value="<?= htmlspecialchars($return_to) ?>">
            
            <label>Название продукта:</label>
            <input type="text" name="name" placeholder="Например: Яблоко" required>
            
            <label>Калорийность на 100г:</label>
            <input type="number" step="0.1" name="calories" placeholder="Например: 52" required>
            
            <button type="submit">Добавить продукт</button>
        </form>
        
        <p><a href="meal_diary.php">← Вернуться в дневник</a> | <a href="index.php">На главную</a></p>
        
        <h3>Список продуктов в базе:</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <tr style="background: #eee;"><th style="padding: 8px; border: 1px solid #ccc;">ID</th><th style="padding: 8px; border: 1px solid #ccc;">Название</th><th style="padding: 8px; border: 1px solid #ccc;">Ккал/100г</th></tr>
            <?php while($row = $products->fetch_assoc()): ?>
            <tr>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= $row['id'] ?></td>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= htmlspecialchars($row['name']) ?></td>
                <td style="padding: 8px; border: 1px solid #ccc;"><?= $row['calories_per_100g'] ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>