<?php

class Model {

    private static $pdo;

    // Метод для подключения к базе данных
    private static function connect() {
        if (self::$pdo === null) {
            // Настройки подключения
            $host = 'localhost';
            $db   = 'game_shop';
            $user = 'root';
            $pass = '';
            $charset = 'utf8mb4';

            // Создание DSN (Data Source Name)
            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

            // Опции PDO
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // выбрасывать исключения при ошибках
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // возвращать ассоциативный массив
                PDO::ATTR_EMULATE_PREPARES   => false,                  // использовать реальные подготовленные запросы
            ];

            try {
                // Подключение к базе данных
                self::$pdo = new PDO($dsn, $user, $pass, $options);
            } catch (PDOException $e) {
                // Обработка ошибки подключения
                die("Ошибка подключения: " . $e->getMessage());
            }
        }

        return self::$pdo;
    }

    // Получаем список всех игр
    public static function getGameList() {
        try {
            $pdo = self::connect();
            $stmt = $pdo->query('SELECT title, price, developer, genre, release_year, image, description FROM games');
            $games = $stmt->fetchAll();  // Возвращает все игры из базы данных
            return $games;  // Вернем данные
        } catch (PDOException $e) {
            // В случае ошибки запроса
            error_log("Ошибка запроса: " . $e->getMessage()); // Логируем ошибку
            return [];  // Возвращаем пустой массив
        }
    }

    // Получаем информацию об игре по названию
    public static function getGame($title) {
        try {
            $pdo = self::connect();
            $stmt = $pdo->prepare('SELECT title, price, developer, genre, release_year, image, description FROM games WHERE title = :title');
            $stmt->execute(['title' => $title]);
            $game = $stmt->fetch();  // Возвращает игру или null, если не найдено
            return $game;  // Вернем результат
        } catch (PDOException $e) {
            // В случае ошибки запроса
            error_log("Ошибка запроса: " . $e->getMessage()); // Логируем ошибку
            return null;  // Возвращаем null в случае ошибки
        }
    }
}
?>

