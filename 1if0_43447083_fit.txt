-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Хост: sql111.infinityfree.com
-- Время создания: Ноя 22 2026 г., 10:04
-- Версия сервера: 11.4.13-MariaDB
-- Версия PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `if0_43447083_fit`
--

-- --------------------------------------------------------

--
-- Структура таблицы `meal_diary`
--

CREATE TABLE `meal_diary` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `meal_type` enum('breakfast','lunch','dinner','snack') NOT NULL,
  `portion_weight` int(11) NOT NULL,
  `calories` decimal(7,1) NOT NULL,
  `date` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Дамп данных таблицы `meal_diary`
--

INSERT INTO `meal_diary` (`id`, `user_id`, `product_id`, `meal_type`, `portion_weight`, `calories`, `date`) VALUES
(1, 2, 1, 'breakfast', 1000, '4230.0', '2026-11-15');

-- --------------------------------------------------------

--
-- Структура таблицы `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `calories_per_100g` decimal(6,1) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Дамп данных таблицы `products`
--

INSERT INTO `products` (`id`, `name`, `calories_per_100g`) VALUES
(1, 'fefewfwe', '423.0');

-- --------------------------------------------------------

--
-- Структура таблицы `recommendations`
--

CREATE TABLE `recommendations` (
  `id` int(11) NOT NULL,
  `workout_id` int(11) NOT NULL,
  `technique_text` mediumtext NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `recommendations`
--

INSERT INTO `recommendations` (`id`, `workout_id`, `technique_text`) VALUES
(1, 1, 'Спина прямая, колени не выходят за носки. Дыхание ровное.'),
(2, 2, 'Локти прижаты к телу, корпус — одна линия.'),
(3, 3, 'Носки на полу, пресс напряжен, таз не провисает.'),
(4, 4, 'Делайте шаг вперед, колено не выходит за носок.'),
(5, 5, 'Лопатки сведены, гантели опускаются медленно.'),
(6, 6, 'Не поднимайте плечи, локти чуть согнуты.'),
(7, 7, 'Дышите ровно, держите пульс в рабочей зоне.'),
(8, 8, 'Следите за дыханием, приземляйтесь мягко на носки.'),
(9, 9, 'Лопатки сводятся, подбородок над перекладиной.'),
(10, 10, 'Приземляйтесь мягко, колени слегка согнуты.'),
(11, 11, 'Локти прижаты, корпус прямой, хлопок перед грудью.'),
(12, 12, 'Опора на пятку, таз поднимается вверх, спина прямая.');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `login` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `age` int(11) NOT NULL,
  `height` int(11) NOT NULL,
  `current_weight` decimal(5,1) NOT NULL,
  `target_weight` decimal(5,1) NOT NULL,
  `activity_level` enum('low','medium','high') NOT NULL,
  `fitness_level` enum('beginner','intermediate','advanced') NOT NULL,
  `goal` enum('lose','gain','maintain') NOT NULL,
  `bmi` decimal(4,1) DEFAULT NULL,
  `daily_calories` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `login`, `email`, `password`, `gender`, `age`, `height`, `current_weight`, `target_weight`, `activity_level`, `fitness_level`, `goal`, `bmi`, `daily_calories`, `created_at`) VALUES
(1, 'Unamrrr', 'anna12way@gmail.com', '$2y$12$yP5i7xJibilYMBxiTBQNDOqgMuXQihwt4JisrAB0KvduyLtjgeLIe', 'male', 0, 0, '0.0', '0.0', 'low', 'beginner', 'lose', NULL, NULL, '2026-11-15 15:14:42'),
(2, 'mama', 'mama@mail.ru', '$2y$12$shGPkDDLu/NguWPTdFS.A.B9cAAWOq9CvKm16cPhTbn2cM3.dRTeK', 'female', 20, 165, '72.0', '67.0', '', 'advanced', 'lose', '26.4', 1848, '2026-11-15 15:23:17');

-- --------------------------------------------------------

--
-- Структура таблицы `weight_tracker`
--

CREATE TABLE `weight_tracker` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `weight` decimal(5,1) NOT NULL,
  `date` date NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `workouts`
--

CREATE TABLE `workouts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `gender` enum('male','female','both') NOT NULL,
  `level` enum('beginner','intermediate','advanced') NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `workouts`
--

INSERT INTO `workouts` (`id`, `name`, `type`, `gender`, `level`) VALUES
(1, '??????????', '???????', 'both', 'beginner'),
(2, '????????? ?? ????', '???????', 'male', 'beginner'),
(3, '??????', '???????', 'both', 'beginner'),
(4, '??????', '???????', 'female', 'beginner'),
(5, '??? ???????? ????', '???????', 'male', 'intermediate'),
(6, '???? ????????? ? ???????', '???????', 'female', 'intermediate'),
(7, 'Приседания', 'Силовое', 'both', 'beginner'),
(8, 'Отжимания от пола', 'Силовое', 'male', 'beginner'),
(9, 'Планка', 'Статика', 'both', 'beginner'),
(10, 'Выпады', 'Силовое', 'female', 'beginner'),
(11, 'Жим гантелей лежа', 'Силовое', 'male', 'intermediate'),
(12, 'Махи гантелями в стороны', 'Силовое', 'female', 'intermediate'),
(13, 'Приседания', 'Силовое', 'both', 'beginner'),
(14, 'Отжимания от пола', 'Силовое', 'male', 'beginner'),
(15, 'Планка', 'Статика', 'both', 'beginner'),
(16, 'Выпады', 'Силовое', 'female', 'beginner'),
(17, 'Жим гантелей лежа', 'Силовое', 'male', 'intermediate'),
(18, 'Махи гантелями в стороны', 'Силовое', 'female', 'intermediate'),
(19, 'Бег на месте', 'Кардио', 'both', 'beginner'),
(20, 'Бёрпи', 'Кардио', 'both', 'advanced'),
(21, 'Подтягивания на перекладине', 'Силовое', 'male', 'advanced'),
(22, 'Приседания с выпрыгиванием', 'Силовое', 'both', 'advanced'),
(23, 'Отжимания с хлопком', 'Силовое', 'male', 'advanced'),
(24, 'Ягодичный мостик на одной ноге', 'Силовое', 'female', 'advanced');

-- --------------------------------------------------------

--
-- Структура таблицы `workout_plans`
--

CREATE TABLE `workout_plans` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `week_start` date NOT NULL,
  `day_of_week` tinyint(4) NOT NULL,
  `workout_id` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `meal_diary`
--
ALTER TABLE `meal_diary`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Индексы таблицы `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `recommendations`
--
ALTER TABLE `recommendations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `workout_id` (`workout_id`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `login` (`login`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Индексы таблицы `weight_tracker`
--
ALTER TABLE `weight_tracker`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Индексы таблицы `workouts`
--
ALTER TABLE `workouts`
  ADD PRIMARY KEY (`id`);

--
-- Индексы таблицы `workout_plans`
--
ALTER TABLE `workout_plans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `workout_id` (`workout_id`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `meal_diary`
--
ALTER TABLE `meal_diary`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `recommendations`
--
ALTER TABLE `recommendations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `weight_tracker`
--
ALTER TABLE `weight_tracker`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `workouts`
--
ALTER TABLE `workouts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT для таблицы `workout_plans`
--
ALTER TABLE `workout_plans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
