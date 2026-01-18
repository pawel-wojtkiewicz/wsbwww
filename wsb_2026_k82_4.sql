-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sty 12, 2026 at 07:40 PM
-- Wersja serwera: 10.4.32-MariaDB
-- Wersja PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `wsb_2026_k82_4`
--

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `klasy`
--

DROP TABLE IF EXISTS `klasy`;
CREATE TABLE `klasy` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nazwa` varchar(255) NOT NULL,
  `wychowawca_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `klasy`
--

INSERT INTO `klasy` (`id`, `nazwa`, `wychowawca_id`) VALUES
(1, 'I a', 2),
(2, 'I b', 4),
(3, 'I c', 4);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_01_06_063520_create_klasy_table', 1),
(6, '2026_01_06_063520_create_przedmioty_table', 1),
(7, '2026_01_06_063521_create_nauczyciele_przedmioty_klasy_table', 1),
(8, '2026_01_06_063521_create_oceny_table', 1),
(9, '2026_01_06_063521_create_uczniowie_klasy_table', 1),
(10, '2026_01_06_063522_create_oceny_historia_table', 1),
(11, '2026_01_06_071629_create_rodzic_uczen_table', 1),
(12, '2026_01_11_131936_create_ocena_historia_table', 2);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `nauczyciele_przedmioty_klasy`
--

DROP TABLE IF EXISTS `nauczyciele_przedmioty_klasy`;
CREATE TABLE `nauczyciele_przedmioty_klasy` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `klasa_id` bigint(20) UNSIGNED NOT NULL,
  `nauczyciel_id` bigint(20) UNSIGNED NOT NULL,
  `przedmiot_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `nauczyciele_przedmioty_klasy`
--

INSERT INTO `nauczyciele_przedmioty_klasy` (`id`, `klasa_id`, `nauczyciel_id`, `przedmiot_id`) VALUES
(1, 1, 4, 1),
(2, 1, 2, 2),
(3, 1, 6, 4);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `ocena_historia`
--

DROP TABLE IF EXISTS `ocena_historia`;
CREATE TABLE `ocena_historia` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ocena_id` bigint(20) UNSIGNED NOT NULL,
  `poprzednia_wartosc` int(11) NOT NULL,
  `poprzedni_opis` varchar(255) DEFAULT NULL,
  `zmienil_id` bigint(20) UNSIGNED NOT NULL,
  `data_zmiany` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ocena_historia`
--

INSERT INTO `ocena_historia` (`id`, `ocena_id`, `poprzednia_wartosc`, `poprzedni_opis`, `zmienil_id`, `data_zmiany`, `created_at`, `updated_at`) VALUES
(1, 5, 1, '', 4, '2026-01-11 12:28:10', '2026-01-11 12:28:10', '2026-01-11 12:28:10'),
(2, 5, 5, '', 4, '2026-01-11 12:30:52', '2026-01-11 12:30:52', '2026-01-11 12:30:52');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `oceny`
--

DROP TABLE IF EXISTS `oceny`;
CREATE TABLE `oceny` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uczen_id` bigint(20) UNSIGNED NOT NULL,
  `nauczyciel_id` bigint(20) UNSIGNED NOT NULL,
  `przedmiot_id` bigint(20) UNSIGNED NOT NULL,
  `wartosc` decimal(3,2) NOT NULL,
  `opis` varchar(255) NOT NULL,
  `data_wystawienia` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `oceny`
--

INSERT INTO `oceny` (`id`, `uczen_id`, `nauczyciel_id`, `przedmiot_id`, `wartosc`, `opis`, `data_wystawienia`, `created_at`, `updated_at`) VALUES
(1, 5, 4, 1, 5.00, 'Kartkówka', '2026-01-11', '2026-01-11 11:19:19', '2026-01-11 11:19:19'),
(2, 5, 4, 1, 5.00, 'Sprawdzian', '2026-01-11', '2026-01-11 11:19:31', '2026-01-11 11:19:31'),
(3, 7, 4, 1, 4.00, 'Kartkówka', '2026-01-11', '2026-01-11 11:19:40', '2026-01-11 11:19:40'),
(4, 7, 4, 1, 4.00, 'Sprawdzian', '2026-01-11', '2026-01-11 11:19:54', '2026-01-11 11:19:54'),
(5, 5, 4, 1, 6.00, '', '2026-01-11', '2026-01-11 12:18:34', '2026-01-11 12:30:52'),
(6, 5, 4, 1, 5.00, 'Sprawdzian', '2026-01-11', '2026-01-11 12:21:14', '2026-01-11 12:21:14');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `oceny_historia`
--

DROP TABLE IF EXISTS `oceny_historia`;
CREATE TABLE `oceny_historia` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ocena_id` bigint(20) UNSIGNED NOT NULL,
  `zmienil_id` bigint(20) UNSIGNED NOT NULL,
  `poprzednia_wartosc` decimal(3,2) NOT NULL,
  `poprzedni_opis` varchar(255) DEFAULT NULL,
  `data_zmiany` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `przedmioty`
--

DROP TABLE IF EXISTS `przedmioty`;
CREATE TABLE `przedmioty` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nazwa` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `przedmioty`
--

INSERT INTO `przedmioty` (`id`, `nazwa`) VALUES
(1, 'Język Polski'),
(2, 'Matematyka'),
(3, 'Biologia'),
(4, 'Informatyka'),
(5, 'Technika');

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `rodzic_uczen`
--

DROP TABLE IF EXISTS `rodzic_uczen`;
CREATE TABLE `rodzic_uczen` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `rodzic_id` bigint(20) UNSIGNED NOT NULL,
  `uczen_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rodzic_uczen`
--

INSERT INTO `rodzic_uczen` (`id`, `rodzic_id`, `uczen_id`) VALUES
(1, 8, 7),
(2, 9, 7);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `uczniowie_klasy`
--

DROP TABLE IF EXISTS `uczniowie_klasy`;
CREATE TABLE `uczniowie_klasy` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `klasa_id` bigint(20) UNSIGNED NOT NULL,
  `uczen_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `uczniowie_klasy`
--

INSERT INTO `uczniowie_klasy` (`id`, `klasa_id`, `uczen_id`) VALUES
(1, 1, 5),
(2, 1, 7);

-- --------------------------------------------------------

--
-- Struktura tabeli dla tabeli `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `login` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','nauczyciel','uczen','rodzic') NOT NULL,
  `imie` varchar(255) NOT NULL,
  `nazwisko` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `login`, `password`, `role`, `imie`, `nazwisko`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$12$.wAuqIUK6arPbV85cvwKBOOpdfVfR93L9MznGFVK5WRq1oljsj2xi', 'admin', 'Główny', 'Administrator', '2026-01-06 14:42:55', '2026-01-10 20:33:40'),
(2, 'nauczyciel', '$2y$12$6tfBTVjHGRbPzm1CkzrvXei6EVZ3aj.E1Tzt9OnN9wUL2wbYLyoP2', 'nauczyciel', 'Jan', 'Kowalski', '2026-01-06 14:42:55', '2026-01-06 14:42:55'),
(4, 'belfer', '$2y$12$wCgf8JSIaEbsR0zUq2GGhOHPRiNu.nkisMoBYh/kSjLX.uNZvG9kC', 'nauczyciel', 'Jan', 'Belfer', '2026-01-10 20:56:17', '2026-01-10 20:56:17'),
(5, 'uczen1', '$2y$12$RWrGuFH4y8UMMXtd.Bcx6uz.ZdF6m30mrlCk.ugKSBfZz/EE0XCzy', 'uczen', 'Piotrek', 'Kowalski', '2026-01-10 20:57:14', '2026-01-10 20:57:14'),
(6, 'slucha', '$2y$12$vLJaHhd7yM31tZJt8FvJ1.03//B.hvbAAyPXxv7uc8nu8DIh8OXXW', 'nauczyciel', 'Małgorzata', 'Słucha', '2026-01-11 10:33:33', '2026-01-11 10:33:33'),
(7, 'uczen2', '$2y$12$YZaylcluWHQXMtgjcKodZ.Xj0Cw95KDHJSm0C/.LegVrGrtaADcdC', 'uczen', 'Marcin', 'Nowak', '2026-01-11 10:34:05', '2026-01-11 10:34:05'),
(8, 'rodzic2', '$2y$12$3BWB3/PVma/iRR5stz6ytOvL/ZrLCr4ZayTsj.ZhJ9so9DbwLeetq', 'rodzic', 'Jurek', 'Nowak', '2026-01-11 10:34:30', '2026-01-11 10:34:30'),
(9, 'rodzic1', '$2y$12$BKJns/P8maix/orVf4UDZOrvl3MM0gHmP1xF5QiwoBkh0UGQevNJm', 'rodzic', 'Jola', 'Nowak', '2026-01-11 10:34:52', '2026-01-11 10:50:39'),
(10, 'uczen3', '$2y$12$u6MchP1g4Wg0qrcgLombjelka60mlvEH9S3ILncBRSFcRTPDKuz1i', 'uczen', 'Maciej', 'Mały', '2026-01-11 12:49:59', '2026-01-11 12:49:59'),
(11, 'uczen4', '$2y$12$4n0z6mU6ha7o0R.nSriIkOmsAFGEbk/hopXrTe28WA69A7FIwImuS', 'uczen', 'Justyna', 'Nowa', '2026-01-11 12:50:24', '2026-01-11 12:50:24'),
(12, 'uczen5', '$2y$12$14c51aWLT3HzCFg1QZ.IMuVftfV7SD0CS5/0b5NIY8Czg6bjlcs32', 'uczen', 'Przemek', 'Zielony', '2026-01-11 12:52:14', '2026-01-11 12:52:14');

--
-- Indeksy dla zrzutów tabel
--

--
-- Indeksy dla tabeli `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeksy dla tabeli `klasy`
--
ALTER TABLE `klasy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `klasy_nazwa_unique` (`nazwa`),
  ADD KEY `klasy_wychowawca_id_foreign` (`wychowawca_id`);

--
-- Indeksy dla tabeli `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `nauczyciele_przedmioty_klasy`
--
ALTER TABLE `nauczyciele_przedmioty_klasy`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nauczyciele_przedmioty_klasy_klasa_id_foreign` (`klasa_id`),
  ADD KEY `nauczyciele_przedmioty_klasy_nauczyciel_id_foreign` (`nauczyciel_id`),
  ADD KEY `nauczyciele_przedmioty_klasy_przedmiot_id_foreign` (`przedmiot_id`);

--
-- Indeksy dla tabeli `ocena_historia`
--
ALTER TABLE `ocena_historia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ocena_historia_ocena_id_foreign` (`ocena_id`),
  ADD KEY `ocena_historia_zmienil_id_foreign` (`zmienil_id`);

--
-- Indeksy dla tabeli `oceny`
--
ALTER TABLE `oceny`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oceny_uczen_id_foreign` (`uczen_id`),
  ADD KEY `oceny_nauczyciel_id_foreign` (`nauczyciel_id`),
  ADD KEY `oceny_przedmiot_id_foreign` (`przedmiot_id`);

--
-- Indeksy dla tabeli `oceny_historia`
--
ALTER TABLE `oceny_historia`
  ADD PRIMARY KEY (`id`),
  ADD KEY `oceny_historia_ocena_id_foreign` (`ocena_id`),
  ADD KEY `oceny_historia_zmienil_id_foreign` (`zmienil_id`);

--
-- Indeksy dla tabeli `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeksy dla tabeli `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeksy dla tabeli `przedmioty`
--
ALTER TABLE `przedmioty`
  ADD PRIMARY KEY (`id`);

--
-- Indeksy dla tabeli `rodzic_uczen`
--
ALTER TABLE `rodzic_uczen`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rodzic_uczen_rodzic_id_uczen_id_unique` (`rodzic_id`,`uczen_id`),
  ADD KEY `rodzic_uczen_uczen_id_foreign` (`uczen_id`);

--
-- Indeksy dla tabeli `uczniowie_klasy`
--
ALTER TABLE `uczniowie_klasy`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uczniowie_klasy_klasa_id_uczen_id_unique` (`klasa_id`,`uczen_id`),
  ADD KEY `uczniowie_klasy_uczen_id_foreign` (`uczen_id`);

--
-- Indeksy dla tabeli `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_login_unique` (`login`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `klasy`
--
ALTER TABLE `klasy`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `nauczyciele_przedmioty_klasy`
--
ALTER TABLE `nauczyciele_przedmioty_klasy`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `ocena_historia`
--
ALTER TABLE `ocena_historia`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `oceny`
--
ALTER TABLE `oceny`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `oceny_historia`
--
ALTER TABLE `oceny_historia`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `przedmioty`
--
ALTER TABLE `przedmioty`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rodzic_uczen`
--
ALTER TABLE `rodzic_uczen`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `uczniowie_klasy`
--
ALTER TABLE `uczniowie_klasy`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `klasy`
--
ALTER TABLE `klasy`
  ADD CONSTRAINT `klasy_wychowawca_id_foreign` FOREIGN KEY (`wychowawca_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `nauczyciele_przedmioty_klasy`
--
ALTER TABLE `nauczyciele_przedmioty_klasy`
  ADD CONSTRAINT `nauczyciele_przedmioty_klasy_klasa_id_foreign` FOREIGN KEY (`klasa_id`) REFERENCES `klasy` (`id`),
  ADD CONSTRAINT `nauczyciele_przedmioty_klasy_nauczyciel_id_foreign` FOREIGN KEY (`nauczyciel_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `nauczyciele_przedmioty_klasy_przedmiot_id_foreign` FOREIGN KEY (`przedmiot_id`) REFERENCES `przedmioty` (`id`);

--
-- Constraints for table `ocena_historia`
--
ALTER TABLE `ocena_historia`
  ADD CONSTRAINT `ocena_historia_ocena_id_foreign` FOREIGN KEY (`ocena_id`) REFERENCES `oceny` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `ocena_historia_zmienil_id_foreign` FOREIGN KEY (`zmienil_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `oceny`
--
ALTER TABLE `oceny`
  ADD CONSTRAINT `oceny_nauczyciel_id_foreign` FOREIGN KEY (`nauczyciel_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `oceny_przedmiot_id_foreign` FOREIGN KEY (`przedmiot_id`) REFERENCES `przedmioty` (`id`),
  ADD CONSTRAINT `oceny_uczen_id_foreign` FOREIGN KEY (`uczen_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `oceny_historia`
--
ALTER TABLE `oceny_historia`
  ADD CONSTRAINT `oceny_historia_ocena_id_foreign` FOREIGN KEY (`ocena_id`) REFERENCES `oceny` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `oceny_historia_zmienil_id_foreign` FOREIGN KEY (`zmienil_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `rodzic_uczen`
--
ALTER TABLE `rodzic_uczen`
  ADD CONSTRAINT `rodzic_uczen_rodzic_id_foreign` FOREIGN KEY (`rodzic_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rodzic_uczen_uczen_id_foreign` FOREIGN KEY (`uczen_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `uczniowie_klasy`
--
ALTER TABLE `uczniowie_klasy`
  ADD CONSTRAINT `uczniowie_klasy_klasa_id_foreign` FOREIGN KEY (`klasa_id`) REFERENCES `klasy` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `uczniowie_klasy_uczen_id_foreign` FOREIGN KEY (`uczen_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
