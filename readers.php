<?php
// Подключаем базу данных
require_once 'db.php';
require_once 'queries.php';

// Получаем данные из базы
$readers = getAllReaders($pdo);
$stats = getReadersStatistics($pdo);

// Устанавливаем заголовок страницы
$title = "Читатели - Библиотека";

// Начинаем вывод с шапки
require_once 'templates/header.php';
?>

<div class="page-header">
    <h2> Список читателей</h2>
    <p>Все зарегистрированные читатели библиотеки</p>
</div>

<div class="stats-card">
    <h3> Статистика читателей</h3>
    <div class="stats-grid">
        <div class="stat-item">
            <span class="stat-label">Всего читателей:</span>
            <span class="stat-value"><?php echo $stats['total_readers']; ?></span>
        </div>
        <div class="stat-item">
            <span class="stat-label">Активных:</span>
            <span class="stat-value"><?php echo $stats['active_readers']; ?></span>
        </div>
    </div>
</div>

<div class="table-container">
    <table class="data-table">
        <thead>
            <tr>
                <th>№</th>
                <th>Фамилия</th>
                <th>Имя</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($readers)): ?>
                <tr>
                    <td colspan="3" class="no-data">Нет данных о читателях</td>
                </tr>
            <?php else: ?>
                <?php foreach ($readers as $reader): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($reader['id']); ?></td>
                        <td><?php echo htmlspecialchars($reader['Ptuhin']); ?></td>
                        <td><?php echo htmlspecialchars($reader['Timofey']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
// Подключаем подвал
require_once 'templates/footer.php';
?>