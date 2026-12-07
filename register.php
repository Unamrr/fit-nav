<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Проверки
    if (strlen($login) < 3) {
        $error = 'Логин должен быть не менее 3 символов.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный формат email.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не менее 6 символов.';
    } else {
        // Проверка на уникальность логина и email
        $stmt = $conn->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
        $stmt->bind_param("ss", $login, $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'Пользователь с таким логином или email уже существует.';
        } else {
            // Хешируем пароль
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Вставляем в базу (остальные поля пока пустые, заполним в анкете)
            $stmt = $conn->prepare("INSERT INTO users (login, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $login, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $success = 'Регистрация успешна! Теперь вы можете войти.';
            } else {
                $error = 'Ошибка при регистрации: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — Фитнес-навигатор</title>
    <style>
        body { font-family: Arial; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #2c3e50; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #3498db; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #2980b9; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .success { color: green; text-align: center; margin-bottom: 10px; }
        .link { text-align: center; margin-top: 15px; display: block; color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Регистрация</h2>
        <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
        
                <form method="POST">
            <!-- Поле логина: если была ошибка, подставляем то, что ввели -->
            <input type="text" name="login" placeholder="Логин" 
                   value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
            
            <!-- Поле email: аналогично -->
            <input type="email" name="email" placeholder="Email" 
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            
            <!-- Поле пароля: оставляем пустым по соображениям безопасности -->
            <input type="password" name="password" placeholder="Пароль (мин. 6 символов)" required>
            
            <button type="submit">Зарегистрироваться</button>
        </form>
        <a href="login.php" class="link">Уже есть аккаунт? Войти</a>
        <a href="index.php" class="link" style="color: #7f8c8d;">← На главную</a>
    </div>
</body>
</html>