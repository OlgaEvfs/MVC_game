<?php
// Подключаем модель
require_once 'model/Model.php';

function testGetGameList() {
    echo "Тестирование Model::getGameList()...\n";
    $games = Model::getGameList();
    
    if (is_array($games)) {
        echo "[OK] Метод возвращает массив.\n";
    } else {
        echo "[FAIL] Метод должен возвращать массив, но вернул: " . gettype($games) . "\n";
    }

    if (count($games) > 0) {
        echo "[OK] В базе есть данные (найдено игр: " . count($games) . ").\n";
    } else {
        echo "[WARNING] База данных пуста или данные не найдены.\n";
    }
}

function testGetGameExisting() {
    echo "\nТестирование Model::getGame() с существующей игрой...\n";
    // Мы знаем, что в базе есть 'Minecraft' (судя по изображениям в public/images)
    // Попробуем найти какую-нибудь игру из списка
    $games = Model::getGameList();
    if (count($games) > 0) {
        $testTitle = $games[0]['title'];
        $game = Model::getGame($testTitle);
        
        if ($game && $game['title'] === $testTitle) {
            echo "[OK] Игра '$testTitle' успешно найдена.\n";
        } else {
            echo "[FAIL] Не удалось найти игру '$testTitle'.\n";
        }
    } else {
        echo "[SKIP] Пропуск теста, так как список игр пуст.\n";
    }
}

// Запуск тестов
testGetGameList();
testGetGameExisting();
?>
