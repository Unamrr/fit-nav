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

// Получаем данные пользователя
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Если отправили форму
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gender = $_POST['gender'] ?? '';
    $age = (int)($_POST['age'] ?? 0);
    $height = (int)($_POST['height'] ?? 0);
    $current_weight = (float)($_POST['current_weight'] ?? 0);
    $target_weight = (float)($_POST['target_weight'] ?? 0);
    $activity_level = $_POST['activity_level'] ?? '';
    $fitness_level = $_POST['fitness_level'] ?? 'beginner';
    $goal = $_POST['goal'] ?? '';

    // Валидация
    if ($age < 14 || $age > 100) {
        $error = 'Возраст должен быть от 14 до 100 лет.';
    } elseif ($height < 100 || $height > 250) {
        $error = 'Рост должен быть от 100 до 250 см.';
    } elseif ($current_weight < 30 || $current_weight > 300) {
        $error = 'Вес должен быть от 30 до 300 кг.';
    } elseif ($target_weight < 30 || $target_weight > 300) {
        $error = 'Желаемый вес должен быть от 30 до 300 кг.';
    } elseif ($goal === 'lose' && $target_weight >= $current_weight) {
        $error = 'Ошибка: вы выбрали цель "Похудение", но ваш желаемый вес (' . $target_weight . ' кг) больше или равен текущему (' . $current_weight . ' кг). Пожалуйста, измените цель на "Набор массы" или "Поддержание", либо измените желаемый вес.';
    } elseif ($goal === 'gain' && $target_weight <= $current_weight) {
        $error = 'Ошибка: вы выбрали цель "Набор массы", но ваш желаемый вес (' . $target_weight . ' кг) меньше или равен текущему (' . $current_weight . ' кг). Пожалуйста, измените цель или желаемый вес.';
    } else {
        // Расчет ИМТ
        $height_m = $height / 100;
        $bmi = round($current_weight / ($height_m * $height_m), 1);

        // Расчет BMR
        if ($gender === 'male') {
            $bmr = (10 * $current_weight) + (6.25 * $height) - (5 * $age) + 5;
        } else {
            $bmr = (10 * $current_weight) + (6.25 * $height) - (5 * $age) - 161;
        }

        // Коэффициент активности
        $activity_multiplier = 1.2; // низкий
        if ($activity_level === 'medium') $activity_multiplier = 1.55;
        if ($activity_level === 'high') $activity_multiplier = 1.725;

        // Итоговый TDEE
        $tdee = $bmr * $activity_multiplier;

        // Корректировка под цель
        if ($goal === 'lose') {
            $daily_calories = round($tdee * 0.8);
        } elseif ($goal === 'gain') {
            $daily_calories = round($tdee * 1.2);
        } else {
            $daily_calories = round($tdee);
        }

        // Сохраняем
        $stmt = $conn->prepare("UPDATE users SET gender=?, age=?, height=?, current_weight=?, target_weight=?, activity_level=?, fitness_level=?, goal=?, bmi=?, daily_calories=? WHERE id=?");
        $stmt->bind_param("siiiddsssii", $gender, $age, $height, $current_weight, $target_weight, $activity_level, $fitness_level, $goal, $bmi, $daily_calories, $user_id);
        
        if ($stmt->execute()) {
            $message = 'Анкета успешно обновлена!';
            // Обновляем массив $user, чтобы новые данные сразу отобразились
            $user['gender'] = $gender;
            $user['age'] = $age;
            $user['height'] = $height;
            $user['current_weight'] = $current_weight;
            $user['target_weight'] = $target_weight;
            $user['activity_level'] = $activity_level;
            $user['fitness_level'] = $fitness_level;
            $user['goal'] = $goal;
            $user['bmi'] = $bmi;
            $user['daily_calories'] = $daily_calories;
        } else {
            $error = 'Ошибка сохранения: ' . $conn->error;
        }
    }
}

$is_profile_filled = !empty($user['gender']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет — Фитнес-навигатор</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .nav-buttons { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px; }
        .nav-buttons a { padding: 10px 15px; color: white; text-decoration: none; border-radius: 4px; font-size: 15px; }
        .nav-buttons a:hover { opacity: 0.9; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Привет, <?= htmlspecialchars($_SESSION['user_login']) ?>!</h1>
        
        <?php if ($message): ?><div class="alert alert-success"><?= $message ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <?php if ($is_profile_filled): ?>
            <!-- БЛОК РЕЗУЛЬТАТОВ (СВЕРХУ) -->
            <div class="result-box">
                <div class="result-title">Ваши показатели</div>
                
                <!-- ИМТ с цветом -->
                <p>
                    <span class="bmi-value">ИМТ: <?= $user['bmi'] ?></span>
                    <span class="bmi-category 
                        <?php 
                            if ($user['bmi'] < 18.5) echo 'cat-blue';
                            elseif ($user['bmi'] < 25) echo 'cat-green';
                            elseif ($user['bmi'] < 30) echo 'cat-orange';
                            else echo 'cat-red';
                        ?>">
                        <?php 
                            if ($user['bmi'] < 18.5) echo 'Дефицит массы';
                            elseif ($user['bmi'] < 25) echo 'Норма';
                            elseif ($user['bmi'] < 30) echo 'Избыточный вес';
                            else echo 'Ожирение';
                        ?>
                    </span>
                </p>

                <!-- Калории -->
                <div class="calories-box">
                    <p><strong>Ваша суточная норма калорий:</strong> <span style="font-size: 22px; color: #e74c3c;"><?= $user['daily_calories'] ?> ккал</span></p>
                    <p><small>
                        <?php if ($user['goal'] === 'lose'): ?>
                            (Для похудения с дефицитом 20%)
                        <?php elseif ($user['goal'] === 'gain'): ?>
                            (Для набора массы с профицитом 20%)
                        <?php else: ?>
                            (Для поддержания текущего веса)
                        <?php endif; ?>
                    </small></p>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-error">Пожалуйста, заполните анкету, чтобы начать!</div>
        <?php endif; ?>

        <!-- ФОРМА АНКЕТЫ (СНИЗУ) -->
        <h3>Редактировать анкету</h3>
        <form method="POST">
            <div>
                <label>Пол:</label>
                <select name="gender" required>
                    <option value="male" <?= ($user['gender'] ?? '') === 'male' ? 'selected' : '' ?>>Мужской</option>
                    <option value="female" <?= ($user['gender'] ?? '') === 'female' ? 'selected' : '' ?>>Женский</option>
                </select>
            </div>
            <div>
                <label>Возраст:</label>
                <input type="number" name="age" min="14" max="100" value="<?= htmlspecialchars($user['age'] ?? '') ?>" required>
            </div>
            <div>
                <label>Рост (см):</label>
                <input type="number" name="height" min="100" max="250" value="<?= htmlspecialchars($user['height'] ?? '') ?>" required>
            </div>
            <div>
                <label>Текущий вес (кг):</label>
                <input type="number" step="0.1" name="current_weight" min="30" max="300" value="<?= htmlspecialchars($user['current_weight'] ?? '') ?>" required>
            </div>
            <div>
                <label>Желаемый вес (кг):</label>
                <input type="number" step="0.1" name="target_weight" min="30" max="300" value="<?= htmlspecialchars($user['target_weight'] ?? '') ?>" required>
            </div>
            <div>
                <label>Уровень активности:</label>
                <select name="activity_level" required>
                    <option value="low" <?= ($user['activity_level'] ?? '') === 'low' ? 'selected' : '' ?>>Низкий (сидячий)</option>
                    <option value="medium" <?= ($user['activity_level'] ?? '') === 'medium' ? 'selected' : '' ?>>Средний (3-5 раз в неделю)</option>
                    <option value="high" <?= ($user['activity_level'] ?? '') === 'high' ? 'selected' : '' ?>>Высокий (каждый день)</option>
                </select>
            </div>
            <div>
                <label>Уровень подготовки:</label>
                <select name="fitness_level" required>
                    <option value="beginner" <?= ($user['fitness_level'] ?? '') === 'beginner' ? 'selected' : '' ?>>Начинающий</option>
                    <option value="intermediate" <?= ($user['fitness_level'] ?? '') === 'intermediate' ? 'selected' : '' ?>>Средний</option>
                    <option value="advanced" <?= ($user['fitness_level'] ?? '') === 'advanced' ? 'selected' : '' ?>>Продвинутый</option>
                </select>
            </div>
            <div>
                <label>Цель:</label>
                <select name="goal" required>
                    <option value="lose" <?= ($user['goal'] ?? '') === 'lose' ? 'selected' : '' ?>>Похудение</option>
                    <option value="maintain" <?= ($user['goal'] ?? '') === 'maintain' ? 'selected' : '' ?>>Поддержание</option>
                    <option value="gain" <?= ($user['goal'] ?? '') === 'gain' ? 'selected' : '' ?>>Набор массы</option>
                </select>
            </div>
            <button type="submit">Сохранить анкету</button>
        </form>

        <hr style="margin: 20px 0; border-top: 1px solid #ddd;">
        <h3>Навигация</h3>
        <div class="nav-buttons">
            <a href="meal_diary.php" style="background: #2ecc71;">Дневник питания</a>
            <a href="workouts.php" style="background: #3498db;">Тренировки</a>
            <a href="progress.php" style="background: #9b59b6;">Прогресс</a>
            <a href="add_products.php" style="background: #f39c12;">Добавить продукты</a>
        </div>
        
        <a href="logout.php" class="logout" style="margin-top: 20px; display: block;">Выйти</a>
    </div>
</body>
</html>