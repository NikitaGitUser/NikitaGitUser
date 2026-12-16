<?php
// Простой тест подключения к БД — открой в браузере: /db_test.php
header('Content-Type: text/html; charset=utf-8');

echo '<h1>Тест базы данных</h1>';
echo '<pre style="font:14px/1.5 monospace;background:#111;color:#0f0;padding:16px;border-radius:8px;">';

require_once __DIR__ . '/config.php';

echo 'PHP: ' . PHP_VERSION . "\n";
echo 'Host: ' . DB_HOST . "\n";
echo 'User: ' . DB_USER . "\n";
echo 'DB:   ' . DB_NAME . "\n\n";

if ($db_error) {
    echo "ОШИБКА ПОДКЛЮЧЕНИЯ:\n" . $db_error . "\n";
    echo "\nПроверь в панели Beget:\n";
    echo "1. База " . DB_NAME . " существует\n";
    echo "2. Пользователь " . DB_USER . " привязан к этой базе\n";
    echo "3. Пароль совпадает с config.php\n";
    echo '</pre>';
    exit;
}

echo "Подключение: OK\n\n";

try {
    $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
    echo 'Таблицы: ' . (count($tables) ? implode(', ', $tables) : '(пусто)') . "\n\n";

    if (in_array('notes', $tables, true)) {
        $count = $pdo->query('SELECT COUNT(*) FROM notes')->fetchColumn();
        echo "Таблица notes: OK, записей: {$count}\n";
    } else {
        echo "Таблица notes: НЕТ\n";
        echo "Импортируй database.sql через phpMyAdmin.\n";
    }
} catch (Throwable $e) {
    echo 'Ошибка запроса: ' . $e->getMessage() . "\n";
}

echo '</pre>';
