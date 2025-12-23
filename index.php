<?php
require_once 'db.php';
require_once 'queries.php';

$books_stats = getBooksStatistics($pdo);
$readers_stats = getReadersStatistics($pdo);

// Устанавливаем заголовок
$title = "Главная - Библиотека";

// Начинаем вывод с шапки
require_once 'templates/header.php';
?>

<div class="welcome-section">
    <h2>Добро пожаловать в библиотечную систему!</h2>
    <p>Эта система предназначена для управления библиотечным фондом и учета выдачи книг читателям.</p>
    
    <div class="features">
        <div class="feature-card">
            <h3> Управление читателями</h3>
            <p>Ведение базы данных читателей библиотеки</p>
            <a href="readers.php" class="feature-link">Перейти →</a>
        </div>
        <div class="feature-card">
            <h3> Каталог книг</h3>
            <p>Учет книжного фонда библиотеки</p>
            <a href="books.php" class="feature-link">Перейти →</a>
        </div>
        <div class="feature-card">
            <h3> Журнал учета</h3>
            <p>Контроль выдачи и возврата книг</p>
            <a href="#" class="feature-link">Скоро →</a>
        </div>
    </div>
</div>

<div class="statistics">
    <h3> Текущая статистика библиотеки</h3>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon"></div>
            <div class="stat-info">
                <h4>Читатели</h4>
                <p class="stat-number"><?php echo $readers_stats['total_readers']; ?></p>
                <p class="stat-label">Всего зарегистрировано</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"></div>
            <div class="stat-info">
                <h4>Книги</h4>
                <p class="stat-number"><?php echo $books_stats['total_books']; ?></p>
                <p class="stat-label">Всего в фонде</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"></div>
            <div class="stat-info">
                <h4>На руках</h4>
                <p class="stat-number"><?php echo $books_stats['taken_books']; ?></p>
                <p class="stat-label">Книг у читателей</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"></div>
            <div class="stat-info">
                <h4>Доступно</h4>
                <p class="stat-number"><?php echo $books_stats['available_books']; ?></p>
                <p class="stat-label">Книг в библиотеке</p>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'templates/footer.php';
?>