<?php
/**
 * Контроллер для работы с сайтом
 */
class Controller {

    // Главная страница сайта
    public static function StartSite() {
        return include 'view/main.php';
    }

    // Список всех игр
    public static function GameList() {
        // Получаем все игры через модель
        $gameList = Model::getGameList();
        // Передаем данные в представление
        return include 'view/gameList.php';
    }

    // Страница с подробной информацией об игре
    public static function GameOne($title) {
        // Получаем информацию о конкретной игре
        $game = Model::getGame($title);

        // Если игра найдена, передаем данные в представление
        if ($game) {
            return include 'view/gameOne.php';
        } else {
            // Если игра не найдена, отображаем страницу ошибки 404
            return include 'view/error404.php';
        }
    }

    // Страница ошибки 404
    public static function error404() {
        return include 'view/error404.php';
    }
}
?>
