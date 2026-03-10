-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Окт 13 2025 г., 13:04
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `game_shop`
--

-- --------------------------------------------------------

--
-- Структура таблицы `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `developer` varchar(255) NOT NULL,
  `genre` varchar(100) NOT NULL,
  `release_year` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `games`
--

INSERT INTO `games` (`id`, `title`, `price`, `developer`, `genre`, `release_year`, `image`, `description`) VALUES
(1, 'The Witcher 3: Wild Hunt', 39.99, 'CD Projekt Red', 'RPG', 2015, 'witcher.jpg', 'Открытый мир RPG, в котором игрок управляет Геральтом из Ривии — охотником на монстров в разрушенном войной фэнтезийном мире.'),
(2, 'Cyberpunk 2077', 49.99, 'CD Projekt Red', 'Action RPG', 2020, 'cyberpunk.jpg', 'Открытый мир RPG, действие которого разворачивается в дистопическом Найт-Сити, где игрок управляет наемником по имени V.'),
(3, 'Minecraft', 19.99, 'Mojang', 'Sandbox', 2011, 'minecraft.jpg', 'Песочница, в которой игроки могут строить и исследовать виртуальные миры, состоящие из блоков. Игра с режимами выживания и творчества.'),
(4, 'Red Dead Redemption 2', 59.99, 'Rockstar Games', 'Action-Adventure', 2018, 'red_dead.jpg', 'Многопользовательская игра, в которой игроки выполняют задания на космическом корабле и пытаются вычислить предателя.'),
(5, 'The Elder Scrolls V: Skyrim', 29.99, 'Bethesda', 'Action RPG', 2011, 'skyrim.jpg', 'Это одна из самых популярных и влиятельных ролевых игр в открытом мире, разработанная Bethesda Game Studios. Игроки оказываются в великой провинции Скайрим на континенте Тамриэль, где они становятся Драконорожденным, героем, который должен спасти мир от разрушения, вызванного древним драконом Алдуином.');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
