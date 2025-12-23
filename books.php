<?php
require_once 'db.php';
require_once 'queries.php';

$books = getAllBooks($pdo);
$stats = getBooksStatistics($pdo);

// Устанавливаем заголовок
$title = "Книги - Библиотека";

// Начинаем вывод с шапки
require_once 'templates/header.php';
?>

<div class="page-header">
    <h2> Каталог книг</h2>
    <p>Весь книжный фонд библиотеки</p>
</div>

<div class="action-buttons">
    <a href="books.php" class="btn <?php echo (basename($_SERVER['PHP_SELF']) == 'books.php') ? 'active' : ''; ?>">
        Все книги
    </a>
    <a href="books_taken.php" class="btn btn-filter <?php echo (basename($_SERVER['PHP_SELF']) == 'books_taken.php') ? 'active' : ''; ?>">
         Показать только взятые книги (<?php echo $stats['taken_books']; ?>)
    </a>
</div>

<div class="stats-card">
    <h3> Статистика книг</h3>
    <div class="stats-grid">
        <div class="stat-item">
            <span class="stat-label">Всего книг:</span>
            <span class="stat-value"><?php echo $stats['total_books']; ?></span>
        </div>
        <div class="stat-item">
            <span class="stat-label">Доступно:</span>
            <span class="stat-value available"><?php echo $stats['available_books']; ?></span>
        </div>
        <div class="stat-item">
            <span class="stat-label">На руках:</span>
            <span class="stat-value taken"><?php echo $stats['taken_books']; ?></span>
        </div>
    </div>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>№</th>
                <th>Название книги</th>
                <th>Год</th>
                <th>Состояние</th>
                <th>Читатель</th>
                <th>Дата взятия</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($books)): ?>
                <tr>
                    <td colspan="6" class="no-data">Нет данных о книгах</td>
                </tr>
            <?php else: ?>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['id']); ?></td>
                        <td><?php echo htmlspecialchars($book['name']); ?></td>
                        <td><?php echo htmlspecialchars($book['pub_year']); ?></td>
                        <td class="status-cell <?php echo ($book['status'] == 'На руках') ? 'taken' : 'available'; ?>">
                            <?php echo htmlspecialchars($book['status']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($book['reader_name'] ?? '-'); ?></td>
                        <td>
                            <?php 
                            if ($book['taken_at']) {
                                echo date('d.m.Y', strtotime($book['taken_at']));
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
// Завершаем вывод подвалом
require_once 'templates/footer.php';
?>