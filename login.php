<?php
require_once 'config.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {
        $error = 'Заполните все поля.';
    } else {
		$stmt = $conn->prepare("SELECT id, login, password FROM users WHERE LOWER(login) = LOWER(?)");        $stmt->bind_param("s", $login);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            if (password_verify($password, $row['password'])) {
                // Успешный вход
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['user_login'] = $row['login'];
                header('Location: profile.php'); // Перекидываем на анкету
                exit;
            } else {
                $error = 'Неверный пароль.';
            }
        } else {
            $error = 'Пользователь не найден.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — Фитнес-навигатор</title>
    <style>
        body { font-family: Arial; background: #f4f7f6; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #2c3e50; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
        button:hover { background: #27ae60; }
        .error { color: red; text-align: center; margin-bottom: 10px; }
        .link { text-align: center; margin-top: 15px; display: block; color: #3498db; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Вход</h2>
        <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        
               <form method="POST">
            <input type="text" name="login" placeholder="Логин" 
                   value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Войти</button>
        </form>
        <a href="register.php" class="link">Нет аккаунта? Зарегистрироваться</a>
        <a href="index.php" class="link" style="color: #7f8c8d;">← На главную</a>
    </div>
</body>
</html>