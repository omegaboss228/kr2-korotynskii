-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1:3306
-- Время создания: Ноя 19 2025 г., 15:16
-- Версия сервера: 8.0.30
-- Версия PHP: 8.0.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `yii2basic`
--

-- --------------------------------------------------------

--
-- Структура таблицы `service_requests`
--

CREATE TABLE `service_requests` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `profile_id` tinyint UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `status` enum('new','confirmed','done','cancelled') NOT NULL DEFAULT 'new',
  `reject_reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `service_requests`
--

INSERT INTO `service_requests` (`id`, `user_id`, `profile_id`, `title`, `description`, `status`, `reject_reason`, `created_at`, `updated_at`) VALUES
(1, 2, 4, '123', '123', 'new', NULL, '2025-11-19 14:18:31', '2025-11-19 14:18:31'),
(2, 2, 4, '123', '432', 'new', NULL, '2025-11-19 14:27:45', '2025-11-19 14:27:45'),
(3, 2, 2, '765', '756', 'done', NULL, '2025-11-19 14:28:10', '2025-11-19 14:30:21'),
(4, 3, 1, '123', '432', 'new', NULL, '2025-11-19 14:31:18', '2025-11-19 14:31:18');

-- --------------------------------------------------------

--
-- Структура таблицы `specialist_profiles`
--

CREATE TABLE `specialist_profiles` (
  `id` tinyint UNSIGNED NOT NULL,
  `title` varchar(64) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `specialist_profiles`
--

INSERT INTO `specialist_profiles` (`id`, `title`, `description`) VALUES
(1, 'Сантехника', 'Работы по водоснабжению и канализации'),
(2, 'Электрика', 'Электромонтаж и диагностика'),
(3, 'Мелкий ремонт', 'Ремонт дверей, мебели, окон'),
(4, 'Другое', 'Прочие бытовые услуги');

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `username` varchar(64) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `auth_key` varchar(32) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `phone`, `password_hash`, `address`, `role`, `auth_key`, `created_at`, `updated_at`) VALUES
(1, 'Администратор Сервиса', 'admin111', 'admin@example.com', '+7-(000)-000-00-00', 'ffd33f577660793809c7070ed3509cdcaf1db683996f19fb10b96ca33268a5cb', 'г. Санкт-Петербург, ул. Примерная, д.1', 'admin', 'f5dcee6e96a9400649726c252fce928c', '2025-11-19 13:18:06', '2025-11-19 13:18:06'),
(2, 'Дияр Юсупов', 'skrudw', 'skrwzq@gmail.com', '+7-(952)-269-98-75', '$2y$13$.eedMvynfSiEcz5xOoEpnOsQsP6Wo.JazSwdT5omw.r6R.UTshohS', 'блабла', 'admin', 'W6cP3bXD_VDoF4I45mWKVYjG5iBE2MIg', '2025-11-19 13:56:14', '2025-11-19 14:30:06'),
(3, 'Виолончель', 'skrudww', 'skrwzqq@gmail.com', '+7-(952)-269-98-75', '$2y$13$kskHiyMObDG5ekzDCGSG4O.wA74Rtx1SK.dwwNniyvYA8xbdzxHli', 'блабла', 'user', 'sBOS126JzO3alZLsrfjX2NzHuS2PCceq', '2025-11-19 14:31:08', '2025-11-19 14:31:08');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_service_requests_user` (`user_id`),
  ADD KEY `idx_service_requests_status` (`status`),
  ADD KEY `fk_service_requests_profile` (`profile_id`);

--
-- Индексы таблицы `specialist_profiles`
--
ALTER TABLE `specialist_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `title` (`title`);

--
-- Индексы таблицы `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `specialist_profiles`
--
ALTER TABLE `specialist_profiles`
  MODIFY `id` tinyint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `fk_service_requests_profile` FOREIGN KEY (`profile_id`) REFERENCES `specialist_profiles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_service_requests_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
