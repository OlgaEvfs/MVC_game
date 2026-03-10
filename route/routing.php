<?php

// Разделяем URL от параметров и очищаем от лишних слешей
$path = trim(explode('?', $_SERVER['REQUEST_URI'])[0], '/');

// Получаем массив всех частей пути
$path_parts = explode('/', $path);

// Последний элемент — это наша текущая "страница" (например, games)
$way = end($path_parts);

// Если путь пустой или мы в корне папки проекта, считаем это главной страницей
if ($way == '' || $way == 'index.php' || $way == 'MVC_GAME') {
    $response = Controller::StartSite();
}
// Страница с перечнем игр
elseif ($way == 'games') {
    $response = Controller::GameList();
}
// Страница с одной игрой
elseif ($way == 'game') {
    // Проверяем наличие параметра title
    if (isset($_GET['title']) && !empty($_GET['title'])) {
        $title = $_GET['title'];  // Получаем название игры из параметров URL
        $response = Controller::GameOne($title);  // Передаем название игры в контроллер
    } else {
        // Если параметр title не передан, редирект на 404
        $response = Controller::error404();
    }
}
// Страница не найдена
else {
    $response = Controller::error404();
}
?>
