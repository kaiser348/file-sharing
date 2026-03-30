-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.0:3306
-- Время создания: Мар 30 2026 г., 22:04
-- Версия сервера: 8.0.43
-- Версия PHP: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `file_sharing`
--

-- --------------------------------------------------------

--
-- Структура таблицы `files`
--

CREATE TABLE `files` (
  `id` int NOT NULL,
  `filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Имя файла в хранилище',
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Оригинальное имя файла',
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'MIME тип',
  `size` int NOT NULL COMMENT 'Размер в байтах',
  `storage_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Путь к файлу',
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Уникальный токен',
  `created_at` datetime NOT NULL COMMENT 'Время создания',
  `expires_at` datetime NOT NULL COMMENT 'Время истечения',
  `download_count` int DEFAULT '0' COMMENT 'Количество скачиваний',
  `is_archive` tinyint DEFAULT '0' COMMENT 'Признак архива',
  `code_hash` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Хеш кода доступа'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Дамп данных таблицы `files`
--

INSERT INTO `files` (`id`, `filename`, `original_name`, `mime_type`, `size`, `storage_path`, `token`, `created_at`, `expires_at`, `download_count`, `is_archive`, `code_hash`) VALUES
(1, '9a28adaf973f7bcb48d173cd918330f2.docx', 'данные s3 хранилище F1CF6784 (1).docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 12678, 'C:\\OSPanel\\home\\save/storage/9a28adaf973f7bcb48d173cd918330f2.docx', '9a28adaf973f7bcb48d173cd918330f2', '2026-03-30 20:34:51', '2026-03-31 02:34:51', 0, 0, NULL),
(2, 'e57d5fd17faf7ed73e0ce09ca43c6815.docx', 'Техническое_задание_сервис_обмена_файлами 959D9B60.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 27534, 'C:\\OSPanel\\home\\save/storage/e57d5fd17faf7ed73e0ce09ca43c6815.docx', 'e57d5fd17faf7ed73e0ce09ca43c6815', '2026-03-30 20:51:46', '2026-03-31 02:51:46', 0, 0, NULL),
(3, '717ef4e5b0c7a9a7ab3007d6dd2f8dde.zip', 'extensions BBDB797 (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/717ef4e5b0c7a9a7ab3007d6dd2f8dde.zip', '717ef4e5b0c7a9a7ab3007d6dd2f8dde', '2026-03-30 20:59:50', '2026-03-31 02:59:50', 0, 1, '$2y$10$qsbmmU6H9KHlsnwkuivdoupo2DvUAEmwjRyCKippCPO1gis.jgcxy'),
(4, '7aef316754f7f072318cf729c05b98bb.zip', 'extensions BBDB797 (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/7aef316754f7f072318cf729c05b98bb.zip', '7aef316754f7f072318cf729c05b98bb', '2026-03-30 21:06:25', '2026-03-31 03:06:25', 0, 1, '$2y$10$TooFkwDPj0OcmDbrN0kIou2B4tERi4M4siynMOWjI/NWH1bDJq.7a'),
(5, '7f979dcfb2d828d9a3d83ca2b2b86767.zip', 'extensions BBDB797 (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/7f979dcfb2d828d9a3d83ca2b2b86767.zip', '7f979dcfb2d828d9a3d83ca2b2b86767', '2026-03-30 21:08:14', '2026-03-31 03:08:14', 0, 1, '$2y$10$OXhoOaNPoxadV0qB44YP3OjLUn41HjhsOhIfgbQLwjJBR3v3lFnxy'),
(6, 'c1076d5f1a356962ad1c7b684ce87dc1.zip', 'extensions BBDB797 (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/c1076d5f1a356962ad1c7b684ce87dc1.zip', 'c1076d5f1a356962ad1c7b684ce87dc1', '2026-03-30 21:33:51', '2026-03-31 03:33:51', 0, 1, NULL),
(7, '3a1dd01b12f1adea2ddaac1eacb6383f.zip', 'extensions BBDB797 (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/3a1dd01b12f1adea2ddaac1eacb6383f.zip', '3a1dd01b12f1adea2ddaac1eacb6383f', '2026-03-30 21:34:00', '2026-03-31 03:34:00', 0, 1, '$2y$10$ahTyUFO6qUYPMrwB9e.C2Ow5Tyj.rQKrXBZ9p1YM3SsXBxZRmxBJ6'),
(8, '31254ee7fbca9c171715a7900e4dadc4.docx', 'Техническое_задание_сервис_обмена_файлами 959D9B60.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 27534, 'C:\\OSPanel\\home\\save/storage/31254ee7fbca9c171715a7900e4dadc4.docx', '31254ee7fbca9c171715a7900e4dadc4', '2026-03-30 21:37:59', '2026-03-31 03:37:59', 0, 0, NULL),
(9, '5443aa25bb3c48ba3715e8021f721d3c.zip', 'extensions BBDB797 (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/5443aa25bb3c48ba3715e8021f721d3c.zip', '5443aa25bb3c48ba3715e8021f721d3c', '2026-03-30 21:38:15', '2026-03-31 03:38:15', 0, 1, '$2y$10$.Np6xNSQTDUHNUNWX836I.aG4UGA4I4uwpvBTHuzCyvssGUO33xb6'),
(10, 'f797e4f62ccad155f49c50e92f51898f.zip', 'extensions BBDB797 (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/f797e4f62ccad155f49c50e92f51898f.zip', 'f797e4f62ccad155f49c50e92f51898f', '2026-03-30 21:45:17', '2026-03-31 03:45:17', 1, 1, '$2y$10$5DbI2RrzGp1eAG.M37rV7uu/K1nYf.YCaZF0oY6ye6nZzh..suZ2i'),
(11, '12a48abc9bf53af06163f064173956d6.zip', 'extensions BBDB797 (1) (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/12a48abc9bf53af06163f064173956d6.zip', '12a48abc9bf53af06163f064173956d6', '2026-03-30 21:48:35', '2026-03-31 03:48:35', 0, 1, '$2y$10$6QKmgmx2/89OfM2E2Hf5yOrfcgq3CFsIsa7Rr0Os3LUIuT82NzaZ2'),
(12, 'a0b468ce99297ec84b795af7cf6bb28e.zip', 'extensions BBDB797 (1) (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/a0b468ce99297ec84b795af7cf6bb28e.zip', 'a0b468ce99297ec84b795af7cf6bb28e', '2026-03-30 21:48:40', '2026-03-31 03:48:40', 0, 1, '$2y$10$3YOunwqcZ15cHMVzAAA5C.2v5TkT3u3xCBqRXqNaFupdhjo2Fn006'),
(13, '55ed38e8daccc5b0d4e6ea913cc8892e.zip', 'extensions BBDB797 (1) (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/55ed38e8daccc5b0d4e6ea913cc8892e.zip', '55ed38e8daccc5b0d4e6ea913cc8892e', '2026-03-30 21:53:38', '2026-03-31 03:53:38', 0, 1, '$2y$10$8mb154knwPWLrRVrYN2olOr/ye2Wam6FGhXD3herrlvaPRTCTGwm6'),
(14, 'b53c48d44dabb64e781ebc6ff7a562c1.zip', 'extensions BBDB797 (1) (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/b53c48d44dabb64e781ebc6ff7a562c1.zip', 'b53c48d44dabb64e781ebc6ff7a562c1', '2026-03-30 21:59:10', '2026-03-31 03:59:10', 1, 1, NULL),
(15, 'e47fbe9a286fb11c08390db8a8c2cbd0.zip', 'extensions BBDB797 (1) (1) (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/e47fbe9a286fb11c08390db8a8c2cbd0.zip', 'e47fbe9a286fb11c08390db8a8c2cbd0', '2026-03-30 21:59:21', '2026-03-31 03:59:21', 0, 1, '$2y$10$gz2ry/RskO6IhfyYjd7UMOwfbf2K8YX7UowbXKQT/5JUkoqhtXlKq'),
(16, 'd7ee281a4457085531168db80c5b0955.zip', 'extensions BBDB797 (1) (1) (1).zip', 'application/x-zip-compressed', 10335801, 'C:\\OSPanel\\home\\save/storage/d7ee281a4457085531168db80c5b0955.zip', 'd7ee281a4457085531168db80c5b0955', '2026-03-30 22:03:18', '2026-03-31 04:03:18', 1, 1, '$2y$10$tIIx4WFnetvmsPMSech07e56TsXdi2YudwEKeuTuliwHEuaOT.Xca');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `files`
--
ALTER TABLE `files`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_expires_at` (`expires_at`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `files`
--
ALTER TABLE `files`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
