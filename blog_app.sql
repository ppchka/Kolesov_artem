-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Ноя 29 2025 г., 23:56
-- Версия сервера: 10.1.48-MariaDB
-- Версия PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `blog_app`
--

-- --------------------------------------------------------

--
-- Структура таблицы `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `author_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `comments`
--

INSERT INTO `comments` (`id`, `content`, `author_id`, `post_id`, `created_at`) VALUES
(1, 'Отличный пост! Жду продолжения.', 2, 1, '2025-11-29 20:24:26'),
(2, 'Согласен с автором, ведение блога действительно полезно.', 3, 2, '2025-11-29 20:24:26'),
(3, 'Спасибо за полезные советы!', 1, 3, '2025-11-29 20:24:26'),
(4, 'Прикольно.', 4, 1, '2025-11-29 20:45:15'),
(5, 'круто.', 4, 4, '2025-11-29 20:50:04'),
(6, 'молодец', 5, 5, '2025-11-29 20:51:52'),
(7, '12312', 4, 1, '2025-11-29 20:54:12'),
(8, 'lululu', 6, 6, '2025-11-29 20:55:08');

-- --------------------------------------------------------

--
-- Структура таблицы `posts`
--

CREATE TABLE `posts` (
  `id` int(11) NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `author_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `posts`
--

INSERT INTO `posts` (`id`, `title`, `content`, `author_id`, `created_at`, `updated_at`) VALUES
(1, 'Добро пожаловать в наш блог!', 'Это первый пост в нашем блоге. Здесь мы будем делиться интересными статьями и новостями.', 1, '2025-11-29 20:24:26', '2025-11-29 20:24:26'),
(2, 'Преимущества ведения блога', 'Ведение блога помогает развивать писательские навыки, делиться знаниями и находить единомышленников.', 2, '2025-11-29 20:24:26', '2025-11-29 20:24:26'),
(3, 'Советы для начинающих блогеров', 'Регулярно публикуйте контент, взаимодействуйте с аудиторией и не бойтесь экспериментировать с форматами.', 3, '2025-11-29 20:24:26', '2025-11-29 20:24:26'),
(4, '12312', 'текст', 4, '2025-11-29 20:45:24', '2025-11-29 20:45:24'),
(5, 'Новы пост сегодня.', 'Новы пост сегодня.Новы пост сегодня.\r\nНовы пост сегодня.\r\nНовы пост сегодня.', 5, '2025-11-29 20:51:44', '2025-11-29 20:51:44'),
(6, 'lululu', 'lululululululululu', 6, '2025-11-29 20:55:04', '2025-11-29 20:55:04');

-- --------------------------------------------------------

--
-- Структура таблицы `ratings`
--

CREATE TABLE `ratings` (
  `id` int(11) NOT NULL,
  `value` tinyint(4) NOT NULL,
  `author_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `ratings`
--

INSERT INTO `ratings` (`id`, `value`, `author_id`, `post_id`, `created_at`) VALUES
(1, 5, 2, 1, '2025-11-29 20:24:26'),
(2, 4, 3, 1, '2025-11-29 20:24:26'),
(3, 5, 1, 2, '2025-11-29 20:24:26'),
(4, 4, 3, 2, '2025-11-29 20:24:26'),
(5, 5, 1, 3, '2025-11-29 20:24:26'),
(6, 5, 2, 3, '2025-11-29 20:24:26'),
(7, 5, 4, 1, '2025-11-29 20:45:07'),
(8, 2, 4, 4, '2025-11-29 20:48:49'),
(9, 5, 5, 5, '2025-11-29 20:51:49'),
(10, 3, 6, 6, '2025-11-29 20:55:07');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'admin', 'admin@gmail.com', 'admin123', '2025-11-29 20:24:26'),
(2, 'user1', 'user1@gmail.com', 'user123', '2025-11-29 20:24:26'),
(3, 'user2', 'user2@gmail.com', 'user123', '2025-11-29 20:24:26'),
(4, 'Artem', 'tyomik.kolesov5555@gmail.com', '$2y$10$CSwzGOAvFMl.Vz.d4BCrmuyqHhoSMQ9Cq3JIfcYWcHlumWenaw1/C', '2025-11-29 20:44:13'),
(5, 'test', 'test@gmail.com', '$2y$10$zNc5RSHpTqXvP4LnwXwRgOus318FGoPLjWGkI4bNiLJh/bM05mvQG', '2025-11-29 20:50:56'),
(6, 'lululu', 'lululu@gmail.com', '$2y$10$1MRMI3FOuwI/pzLtybEOyuFJ2xTCftRzi4SnnvF2qYFeWSe4KUHhC', '2025-11-29 20:54:52');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_author_id` (`author_id`),
  ADD KEY `idx_post_id` (`post_id`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Индексы таблицы `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_author_id` (`author_id`),
  ADD KEY `idx_created_at` (`created_at`);
ALTER TABLE `posts` ADD FULLTEXT KEY `idx_search` (`title`,`content`);

--
-- Индексы таблицы `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_rating` (`author_id`,`post_id`),
  ADD KEY `idx_author_id` (`author_id`),
  ADD KEY `idx_post_id` (`post_id`),
  ADD KEY `idx_value` (`value`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT для таблицы `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT для таблицы `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
