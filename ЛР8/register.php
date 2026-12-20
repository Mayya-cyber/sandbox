<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Регистрация пользователя</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
body {
    background: linear-gradient(135deg, #1e3c72 0%, #2a5298 50%, #00c6fb 100%);
    padding: 40px;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.result-container {
    background: white;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(30, 60, 114, 0.3);
    max-width: 600px;
    width: 100%;
    border: 2px solid #2a5298;
}
.result-container h2 {
    color: #1e3c72;
    margin-bottom: 25px;
    text-align: center;
    font-size: 2em;
    border-bottom: 3px solid #00c6fb;
    padding-bottom: 15px;
}
.result-message {
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
}
.success {
    background: #e8f5e9;
    color: #2e7d32;
    border: 2px solid #4caf50;
}
.error {
    background: #ffebee;
    color: #d32f2f;
    border: 2px solid #f44336;
}
.user-data {
    background: #f5f5f5;
    padding: 20px;
    border-radius: 10px;
    margin-top: 20px;
}
.user-data p {
    margin: 10px 0;
    padding: 8px;
    border-bottom: 1px solid #ddd;
}
.user-data strong {
    color: #1e3c72;
}
.back-btn {
    display: block;
    width: 200px;
    margin: 30px auto 0;
    padding: 15px;
    background: linear-gradient(135deg, #00c6fb 0%, #0072ff 100%);
    color: white;
    text-decoration: none;
    text-align: center;
    border-radius: 25px;
    font-weight: bold;
    transition: all 0.3s ease;
}
.back-btn:hover {
    background: linear-gradient(135deg, #2a5298 0%, #1e3c72 100%);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 114, 255, 0.4);
}
</style>
</head>
<body>
<div class="result-container">
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Получение данных из формы
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $login = htmlspecialchars(trim($_POST['login']));
    $password = $_POST['password'];
    $birthdate = htmlspecialchars(trim($_POST['birthdate']));

    $errors = [];
    
    // Валидация ФИО
    if (empty($fullname)) {
        $errors[] = "ФИО обязательно для заполнения";
    } elseif (strlen($fullname) < 5) {
        $errors[] = "ФИО должно содержать не менее 5 символов";
    }
    
    // Валидация логина
    if (empty($login)) {
        $errors[] = "Логин обязателен для заполнения";
    } elseif (strlen($login) < 3) {
        $errors[] = "Логин должен содержать не менее 3 символов";
    }
    
    // Валидация пароля
    if (empty($password)) {
        $errors[] = "Пароль обязателен для заполнения";
    } elseif (strlen($password) < 6) {
        $errors[] = "Пароль должен содержать не менее 6 символов";
    }
    
    // Валидация даты рождения
    if (empty($birthdate)) {
        $errors[] = "Дата рождения обязательна для заполнения";
    } else {
        $birthDateObj = new DateTime($birthdate);
        $today = new DateTime();
        $age = $today->diff($birthDateObj)->y;
        if ($age < 18) {
            $errors[] = "Регистрация доступна только с 18 лет";
        }
    }
    
    // Вывод ошибок или успешной регистрации
    if (!empty($errors)) {
        echo '<div class="result-message error">';
        echo '<h3>Ошибки при регистрации:</h3>';
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
        echo '</div>';
    } else {
        // Хеширование пароля
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Сохранение данных в файл
        $userData = [
            'fullname' => $fullname,
            'login' => $login,
            'password' => $hashedPassword,
            'birthdate' => $birthdate,
            'registration_date' => date('Y-m-d H:i:s'),
            'age' => $age
        ];
        
        // Запись в файл (создастся автоматически)
        $dataString = json_encode($userData, JSON_UNESCAPED_UNICODE) . PHP_EOL;
        file_put_contents('users.txt', $dataString, FILE_APPEND | LOCK_EX);
        
        echo '<div class="result-message success">';
        echo '<h3>Регистрация успешно завершена!</h3>';
        echo '</div>';
        
        echo '<div class="user-data">';
        echo "<p><strong>ФИО:</strong> $fullname</p>";
        echo "<p><strong>Логин:</strong> $login</p>";
        echo "<p><strong>Дата рождения:</strong> $birthdate</p>";
        echo "<p><strong>Возраст:</strong> $age лет</p>";
        echo "<p><strong>Дата регистрации:</strong> " . date('d.m.Y H:i:s') . "</p>";
        echo '</div>';
    }
    
    echo '<a href="index.php" class="back-btn">Вернуться на главную</a>';
} else {
    echo '<div class="result-message error">';
    echo '<h3>Ошибка: неверный метод запроса</h3>';
    echo '<p>Используйте форму для отправки данных</p>';
    echo '</div>';
    echo '<a href="index.php" class="back-btn">Вернуться на главную</a>';
}
?>
</div>
</body>
</html>