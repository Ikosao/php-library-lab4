<?php
// Подключаем конфигурацию
$config = require_once __DIR__ . '/../config/config.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title ?? $config['site']['name']; ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <h1> <?php echo $config['site']['name']; ?></h1>
            <div class="header-contacts">
                <span class="phone-icon"></span>
                <span class="phone-number"><?php echo $config['phone']; ?></span>
            </div>
        </div>
    </header>
    
    <?php include __DIR__ . '/menu.php'; ?>
    
    <main class="main-content">
        <div class="container">