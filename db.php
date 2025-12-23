<?php
// Проверяем, есть ли уже подключение
if (!isset($pdo)) {
    try {
        // Параметры подключения - укажите ваши реальные данные
        $host = 'localhost';
        $dbname = 'php_ptuhin';
        $username = 'root';
        $password = '';  // Укажите ваш пароль от MySQL (обычно пустой или 'root')
        
        // Создаем подключение через PDO
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        
    } catch (PDOException $e) {
        // Более информативное сообщение об ошибке
        die("Ошибка подключения к базе данных: " . $e->getMessage() . 
            "<br>Проверьте:<br>" .
            "1. Запущен ли MySQL сервер (Open Server)<br>" .
            "2. Правильность имени базы данных ($dbname)<br>" .
            "3. Правильность логина/пароля ($username)<br>");
    }
}
?>