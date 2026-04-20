-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Gép: 127.0.0.1
-- Létrehozás ideje: 2026. Ápr 20. 13:20
-- Kiszolgáló verziója: 10.4.32-MariaDB
-- PHP verzió: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Adatbázis: `dealr`
--

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `ads`
--

CREATE TABLE `ads` (
  `ad_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `city` varchar(50) NOT NULL,
  `status` enum('aktiv','inaktiv','sold','expired') DEFAULT 'aktiv',
  `view_count` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- A tábla adatainak kiíratása `ads`
--

INSERT INTO `ads` (`ad_id`, `user_id`, `category_id`, `title`, `description`, `price`, `city`, `status`, `view_count`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 2, 1, 'Trek Mountain Bike\"', 'Kitűnő állapotú hegyi kerékpár eladó. Shimano váltó, tárcsafékek. Alig használt, garázsban tartva.', 85000.00, 'Budapest', 'aktiv', 76, '2026-03-27 08:50:07', '2026-04-18 07:50:07', NULL),
(2, 5, 2, 'Samsung 55\" 4K Smart TV', 'Gyönyörű képminőség, HDR támogatás. Netflix, YouTube beépítve. 2 éves.', 180000.00, 'Győr', 'aktiv', 13, '2026-04-19 07:50:07', '2026-04-19 07:50:07', NULL),
(3, 4, 3, 'Nappali bútor garnitúra', 'Modern design, bézs színű kanapé 3+2 személyes. Tárolóval. Szinte új.', 150000.00, 'Pécs', 'aktiv', 26, '2026-03-27 08:50:07', '2026-04-16 07:50:07', NULL),
(4, 2, 3, 'Bosch mosogatógép', 'Beépíthető mosogatógép, csendes, energiatakarékos. 3 éves.', 95000.00, 'Budapest', 'aktiv', 147, '2026-04-04 07:50:07', '2026-04-16 07:50:07', NULL),
(5, 5, 3, 'Étkező garnitúra 6 személyes', 'Tölgyfa étkező asztal 6 székkel. Kihúzható, vendégek számára ideális.', 110000.00, 'Szeged', 'aktiv', 78, '2026-04-05 07:50:07', '2026-04-19 07:50:07', NULL),
(6, 3, 4, 'Nike Air Max cipő 42-es', 'Eredeti Nike cipő, párszor hordva. Fekete-fehér színben. Dobozzal.', 35000.00, 'Debrecen', 'aktiv', 58, '2026-04-01 07:50:07', '2026-04-19 07:50:07', NULL),
(7, 5, 4, 'Zara télikabát női M', 'Elegáns télikabát, puha bélés, meleg. Szürke színű, alig viselt.', 18000.00, 'Győr', 'aktiv', 48, '2026-03-24 08:50:07', '2026-04-20 07:50:07', NULL),
(8, 3, 6, 'Yamaha MT-07 2020', 'Gyönyörű motor, alig futott. Teljes szervizkönyv, garanciával.', 2800000.00, 'Pécs', 'aktiv', 24, '2026-04-04 07:50:07', '2026-04-19 07:50:07', NULL);

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `ad_images`
--

CREATE TABLE `ad_images` (
  `image_id` int(11) NOT NULL,
  `ad_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_main` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- A tábla adatainak kiíratása `ad_images`
--

INSERT INTO `ad_images` (`image_id`, `ad_id`, `image_path`, `is_main`, `created_at`, `updated_at`) VALUES
(1, 1, 'ad_images/trek.jpg', 1, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(2, 2, 'ad_images/samsung1.jpg', 1, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(3, 2, 'ad_images/samsung2.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(4, 2, 'ad_images/samsung3.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(5, 3, 'ad_images/nappalibutor1.jpg', 1, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(6, 3, 'ad_images/nappalibutor2.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(7, 4, 'ad_images/mosogatogep1.jpg', 1, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(8, 4, 'ad_images/mosogatogep2.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(9, 4, 'ad_images/mosogatogep3.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(10, 5, 'ad_images/asztal1.jpg', 1, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(11, 5, 'ad_images/asztal2.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(12, 5, 'ad_images/asztal3.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(13, 6, 'ad_images/airmax.jpg', 1, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(14, 6, 'ad_images/airmax2.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(15, 6, 'ad_images/airmax3.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(16, 6, 'ad_images/airmax4.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(17, 7, 'ad_images/telikabat1.jpg', 1, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(18, 7, 'ad_images/telikabat2.jpg', 0, '2026-04-20 07:50:07', '2026-04-20 07:50:07'),
(19, 8, 'ad_images/yamaha.jpg', 1, '2026-04-20 07:50:07', '2026-04-20 07:50:07');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `ad_views`
--

CREATE TABLE `ad_views` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ad_id` int(11) NOT NULL,
  `viewed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- A tábla adatainak kiíratása `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `created_at`, `updated_at`) VALUES
(1, 'Szabadidő, sport', '2026-04-20 07:50:06', '2026-04-20 07:50:06'),
(2, 'Műszaki cikkek', '2026-04-20 07:50:06', '2026-04-20 07:50:06'),
(3, 'Otthon, háztartás', '2026-04-20 07:50:06', '2026-04-20 07:50:06'),
(4, 'Divat, ruházat', '2026-04-20 07:50:06', '2026-04-20 07:50:06'),
(5, 'Ingatlan', '2026-04-20 07:50:06', '2026-04-20 07:50:06'),
(6, 'Járművek', '2026-04-20 07:50:06', '2026-04-20 07:50:06'),
(7, 'Állás', '2026-04-20 07:50:06', '2026-04-20 07:50:06'),
(8, 'Szolgáltatások', '2026-04-20 07:50:06', '2026-04-20 07:50:06');

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `favorites`
--

CREATE TABLE `favorites` (
  `favorite_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `ad_id` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `ad_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message_text` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tábla szerkezet ehhez a táblához `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `role` enum('user','admin','moderator') DEFAULT 'user',
  `user_status` enum('active','inactive','banned') DEFAULT 'active',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- A tábla adatainak kiíratása `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `email_verified_at`, `password`, `phone`, `city`, `role`, `user_status`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'admin', 'admin@dealr.hu', NULL, '$2y$12$U.wBkWVkApNELY2JyXlcfe1zla4nOgFx1UkreZhUzVQ6pj0j43Xp2', '+36301234567', 'Budapest', 'admin', 'active', NULL, '2026-04-20 07:50:07', '2026-04-20 07:50:07', NULL),
(2, 'kovacs_janos', 'kovacs.janos@email.hu', NULL, '$2y$12$3xLVOtl//.tiVIUD.u.VEOkYFMRSLAZH/ZdQzI5GHlEQu0hCNW/zm', '+36302345678', 'Debrecen', 'user', 'active', NULL, '2026-04-20 07:50:07', '2026-04-20 07:50:07', NULL),
(3, 'nagy_anna', 'nagy.anna@email.hu', NULL, '$2y$12$6mg028kXgFVKc6jCLI6HweS0eirbcThW.Jo9kr7LkCD2viFweciQS', '+36303456789', 'Szeged', 'user', 'active', NULL, '2026-04-20 07:50:07', '2026-04-20 07:50:07', NULL),
(4, 'szabo_peter', 'szabo.peter@email.hu', NULL, '$2y$12$3Dr5jQuz.cJcYx4FB7zGlua.TMpDH/.3HRo5O0wUz3kQfkm5GJXTy', '+36304567890', 'Pécs', 'user', 'active', NULL, '2026-04-20 07:50:07', '2026-04-20 07:50:07', NULL),
(5, 'toth_eva', 'toth.eva@email.hu', NULL, '$2y$12$L5Dwx0sljjizuChqephfAOgk6WpEszoZuezg1.0y8bw9AIA/hRJ9u', '+36305678901', 'Győr', 'user', 'active', NULL, '2026-04-20 07:50:07', '2026-04-20 07:50:07', NULL);

--
-- Indexek a kiírt táblákhoz
--

--
-- A tábla indexei `ads`
--
ALTER TABLE `ads`
  ADD PRIMARY KEY (`ad_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `category_id` (`category_id`);

--
-- A tábla indexei `ad_images`
--
ALTER TABLE `ad_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `ad_id` (`ad_id`);

--
-- A tábla indexei `ad_views`
--
ALTER TABLE `ad_views`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_ad_view` (`user_id`,`ad_id`),
  ADD KEY `ad_id` (`ad_id`);

--
-- A tábla indexei `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- A tábla indexei `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`favorite_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`ad_id`),
  ADD KEY `ad_id` (`ad_id`);

--
-- A tábla indexei `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `ad_id` (`ad_id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- A tábla indexei `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- A kiírt táblák AUTO_INCREMENT értéke
--

--
-- AUTO_INCREMENT a táblához `ads`
--
ALTER TABLE `ads`
  MODIFY `ad_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT a táblához `ad_images`
--
ALTER TABLE `ad_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT a táblához `ad_views`
--
ALTER TABLE `ad_views`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT a táblához `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT a táblához `favorites`
--
ALTER TABLE `favorites`
  MODIFY `favorite_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT a táblához `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Megkötések a kiírt táblákhoz
--

--
-- Megkötések a táblához `ads`
--
ALTER TABLE `ads`
  ADD CONSTRAINT `ads_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ads_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`);

--
-- Megkötések a táblához `ad_images`
--
ALTER TABLE `ad_images`
  ADD CONSTRAINT `ad_images_ibfk_1` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`ad_id`) ON DELETE CASCADE;

--
-- Megkötések a táblához `ad_views`
--
ALTER TABLE `ad_views`
  ADD CONSTRAINT `ad_views_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ad_views_ibfk_2` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`ad_id`) ON DELETE CASCADE;

--
-- Megkötések a táblához `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`ad_id`) ON DELETE CASCADE;

--
-- Megkötések a táblához `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`ad_id`) REFERENCES `ads` (`ad_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`sender_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_3` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
