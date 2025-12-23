<?php
// Подключаем конфигурацию
$config = require_once __DIR__ . '/../config/config.php';

// Определяем активную страницу
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="nav">
    <div class="container">
        <ul class="nav-list">
            <li>
                <a href="index.php" class="nav-link <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
                    Главная
                </a>
            </li>
            <li>
                <a href="readers.php" class="nav-link <?php echo ($current_page == 'readers.php') ? 'active' : ''; ?>">
                    Читатели
                </a>
            </li>
            <li>
                <a href="books.php" class="nav-link <?php echo (in_array($current_page, ['books.php', 'books_taken.php'])) ? 'active' : ''; ?>">
                    Книги
                </a>
            </li>
        </ul>
    </div>
</nav>