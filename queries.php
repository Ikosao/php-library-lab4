<?php
// Функции для работы с читателями
function getAllReaders($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM readers ORDER BY id");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Функции для работы с книгами
function getAllBooks($pdo) {
    $stmt = $pdo->prepare("
        SELECT 
            b.id,
            b.name,
            b.pub_year,
            CASE 
                WHEN l.returned_at IS NULL AND l.id IS NOT NULL THEN 'На руках'
                ELSE 'В библиотеке'
            END as status,
            CONCAT(r.Ptuhin, ' ', LEFT(r.Timofey, 1), '.') as reader_name,
            l.taken_at
        FROM books b
        LEFT JOIN log_taking l ON b.id = l.book_id AND l.returned_at IS NULL
        LEFT JOIN readers r ON l.reader_id = r.id
        ORDER BY b.id
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

function getBooksStatistics($pdo) {
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_books,
            SUM(CASE WHEN l.returned_at IS NULL AND l.id IS NOT NULL THEN 1 ELSE 0 END) as taken_books,
            SUM(CASE WHEN l.returned_at IS NOT NULL OR l.id IS NULL THEN 1 ELSE 0 END) as available_books
        FROM books b
        LEFT JOIN log_taking l ON b.id = l.book_id AND l.returned_at IS NULL
    ");
    $stmt->execute();
    return $stmt->fetch();
}

function getReadersStatistics($pdo) {
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_readers,
            COUNT(DISTINCT l.reader_id) as active_readers
        FROM readers r
        LEFT JOIN log_taking l ON r.id = l.reader_id AND l.returned_at IS NULL
    ");
    $stmt->execute();
    return $stmt->fetch();
}

function getTakenBooks($pdo) {
    $stmt = $pdo->prepare("
        SELECT 
            b.id,
            b.name,
            b.pub_year,
            CONCAT(r.Ptuhin, ' ', LEFT(r.Timofey, 1), '.') as reader_name,
            l.taken_at
        FROM books b
        INNER JOIN log_taking l ON b.id = l.book_id AND l.returned_at IS NULL
        INNER JOIN readers r ON l.reader_id = r.id
        ORDER BY l.taken_at DESC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}
?>