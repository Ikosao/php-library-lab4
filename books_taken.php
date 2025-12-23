<?php
require_once 'db.php';
require_once 'queries.php';

// Получаем только взятые книги
$taken_books = getTakenBooks($pdo);
$stats = getBooksStatistics($pdo);

// Устанавливаем заголовок
$title = "Взятые книги - Библиотека";

// Начинаем вывод с шапки
require_once 'templates/header.php';
?>

<div class="page-header">
    <h2> Книги на руках у читателей</h2>
    <p>Список всех выданных книг, которые ещё не возвращены</p>
</div>

<div class="action-buttons">
    <a href="books.php" class="btn <?php echo (basename($_SERVER['PHP_SELF']) == 'books.php') ? 'active' : ''; ?>">
        Все книги
    </a>
    <a href="books_taken.php" class="btn btn-filter active">
         Только взятые книги (<?php echo $stats['taken_books']; ?>)
    </a>
</div>

<div class="info-card">
    <p>Найдено книг на руках: <strong><?php echo count($taken_books); ?></strong></p>
    <p>Эти книги в настоящее время находятся у читателей и недоступны для выдачи.</p>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>№</th>
                <th>Название книги</th>
                <th>Год</th>
                <th>Читатель</th>
                <th>Дата взятия</th>
                <th>На руках (дней)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($taken_books)): ?>
                <tr>
                    <td colspan="6" class="no-data">Нет взятых книг</td>
                </tr>
            <?php else: ?>
                <?php foreach ($taken_books as $book): ?>
                    <?php
                    // Рассчитываем сколько дней книга на руках
                    $taken_date = new DateTime($book['taken_at']);
                    $today = new DateTime();
                    $days_diff = $today->diff($taken_date)->days;
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($book['id']); ?></td>
                        <td><?php echo htmlspecialchars($book['name']); ?></td>
                        <td><?php echo htmlspecialchars($book['pub_year']); ?></td>
                        <td class="reader-cell"><?php echo htmlspecialchars($book['reader_name']); ?></td>
                        <td><?php echo date('d.m.Y', strtotime($book['taken_at'])); ?></td>
                        <td class="days-cell <?php echo ($days_diff > 30) ? 'overdue' : ''; ?>">
                            <?php echo $days_diff; ?>
                            <?php if ($days_diff > 30): ?>
                                <span class="warning"> Долго!</span>
                            <?php endif; ?>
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