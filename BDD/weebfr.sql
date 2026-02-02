-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mer. 22 oct. 2025 à 15:22
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `weebfr`
--

-- --------------------------------------------------------

--
-- Structure de la table `forumcategorie`
--

DROP TABLE IF EXISTS `forumcategorie`;
CREATE TABLE IF NOT EXISTS `forumcategorie` (
  `id` int NOT NULL AUTO_INCREMENT,
  `categorie` varchar(255) NOT NULL,
  `chemin` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `forumcategorie`
--

INSERT INTO `forumcategorie` (`id`, `categorie`, `chemin`) VALUES
(1, 'Général', 'general'),
(2, 'Cours', 'cours'),
(3, 'Loisirs', 'loisirs');

-- --------------------------------------------------------

--
-- Structure de la table `forummessage`
--

DROP TABLE IF EXISTS `forummessage`;
CREATE TABLE IF NOT EXISTS `forummessage` (
  `id` int NOT NULL AUTO_INCREMENT,
  `contenu` text NOT NULL,
  `id_user` int NOT NULL,
  `id_thread` int NOT NULL,
  `date` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  KEY `id_thread` (`id_thread`)
) ENGINE=InnoDB AUTO_INCREMENT=130 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `forummessage`
--

INSERT INTO `forummessage` (`id`, `contenu`, `id_user`, `id_thread`, `date`) VALUES
(40, 'Premier message du thread 1', 1, 1, '2025-10-08 11:40:00'),
(41, 'Message 2 du thread 1', 1, 1, '2025-10-08 11:42:00'),
(42, 'Message 3 du thread 1', 1, 1, '2025-10-08 11:44:00'),
(43, 'Message 4 du thread 1', 1, 1, '2025-10-08 11:46:00'),
(44, 'Message 5 du thread 1', 1, 1, '2025-10-08 11:48:00'),
(45, 'Message 6 du thread 1', 1, 1, '2025-10-08 11:50:00'),
(46, 'Message 7 du thread 1', 1, 1, '2025-10-08 11:52:00'),
(47, 'Message 8 du thread 1', 1, 1, '2025-10-08 11:54:00'),
(48, 'Message 9 du thread 1', 1, 1, '2025-10-08 11:56:00'),
(49, 'Message 10 du thread 1', 1, 1, '2025-10-08 11:58:00'),
(50, 'Premier message du thread 2', 1, 2, '2025-10-08 12:00:00'),
(51, 'Message 2 du thread 2', 1, 2, '2025-10-08 12:02:00'),
(52, 'Message 3 du thread 2', 1, 2, '2025-10-08 12:04:00'),
(53, 'Message 4 du thread 2', 1, 2, '2025-10-08 12:06:00'),
(54, 'Message 5 du thread 2', 1, 2, '2025-10-08 12:08:00'),
(55, 'Message 6 du thread 2', 1, 2, '2025-10-08 12:10:00'),
(56, 'Message 7 du thread 2', 1, 2, '2025-10-08 12:12:00'),
(57, 'Message 8 du thread 2', 1, 2, '2025-10-08 12:14:00'),
(58, 'Message 9 du thread 2', 1, 2, '2025-10-08 12:16:00'),
(59, 'Message 10 du thread 2', 1, 2, '2025-10-08 12:18:00'),
(60, 'Premier message du thread 3', 1, 3, '2025-10-08 12:20:00'),
(61, 'Message 2 du thread 3', 1, 3, '2025-10-08 12:22:00'),
(62, 'Message 3 du thread 3', 1, 3, '2025-10-08 12:24:00'),
(63, 'Message 4 du thread 3', 1, 3, '2025-10-08 12:26:00'),
(64, 'Message 5 du thread 3', 1, 3, '2025-10-08 12:28:00'),
(65, 'Message 6 du thread 3', 1, 3, '2025-10-08 12:30:00'),
(66, 'Message 7 du thread 3', 1, 3, '2025-10-08 12:32:00'),
(67, 'Message 8 du thread 3', 1, 3, '2025-10-08 12:34:00'),
(68, 'Message 9 du thread 3', 1, 3, '2025-10-08 12:36:00'),
(69, 'Message 10 du thread 3', 1, 3, '2025-10-08 12:38:00'),
(70, 'Premier message du thread 4', 1, 4, '2025-10-08 12:40:00'),
(71, 'Message 2 du thread 4', 1, 4, '2025-10-08 12:42:00'),
(72, 'Message 3 du thread 4', 1, 4, '2025-10-08 12:44:00'),
(73, 'Message 4 du thread 4', 1, 4, '2025-10-08 12:46:00'),
(74, 'Message 5 du thread 4', 1, 4, '2025-10-08 12:48:00'),
(75, 'Message 6 du thread 4', 1, 4, '2025-10-08 12:50:00'),
(76, 'Message 7 du thread 4', 1, 4, '2025-10-08 12:52:00'),
(77, 'Message 8 du thread 4', 1, 4, '2025-10-08 12:54:00'),
(78, 'Message 9 du thread 4', 1, 4, '2025-10-08 12:56:00'),
(79, 'Message 10 du thread 4', 1, 4, '2025-10-08 12:58:00'),
(80, 'Premier message du thread 5', 1, 5, '2025-10-08 13:00:00'),
(81, 'Message 2 du thread 5', 1, 5, '2025-10-08 13:02:00'),
(82, 'Message 3 du thread 5', 1, 5, '2025-10-08 13:04:00'),
(83, 'Message 4 du thread 5', 1, 5, '2025-10-08 13:06:00'),
(84, 'Message 5 du thread 5', 1, 5, '2025-10-08 13:08:00'),
(85, 'Message 6 du thread 5', 1, 5, '2025-10-08 13:10:00'),
(86, 'Message 7 du thread 5', 1, 5, '2025-10-08 13:12:00'),
(87, 'Message 8 du thread 5', 1, 5, '2025-10-08 13:14:00'),
(88, 'Message 9 du thread 5', 1, 5, '2025-10-08 13:16:00'),
(89, 'Message 10 du thread 5', 1, 5, '2025-10-08 13:18:00'),
(90, 'Premier message du thread 6', 1, 6, '2025-10-08 13:20:00'),
(91, 'Message 2 du thread 6', 1, 6, '2025-10-08 13:22:00'),
(92, 'Message 3 du thread 6', 1, 6, '2025-10-08 13:24:00'),
(93, 'Message 4 du thread 6', 1, 6, '2025-10-08 13:26:00'),
(94, 'Message 5 du thread 6', 1, 6, '2025-10-08 13:28:00'),
(95, 'Message 6 du thread 6', 1, 6, '2025-10-08 13:30:00'),
(96, 'Message 7 du thread 6', 1, 6, '2025-10-08 13:32:00'),
(97, 'Message 8 du thread 6', 1, 6, '2025-10-08 13:34:00'),
(98, 'Message 9 du thread 6', 1, 6, '2025-10-08 13:36:00'),
(99, 'Message 10 du thread 6', 1, 6, '2025-10-08 13:38:00'),
(100, 'Premier message du thread 7', 1, 7, '2025-10-08 13:40:00'),
(101, 'Message 2 du thread 7', 1, 7, '2025-10-08 13:42:00'),
(102, 'Message 3 du thread 7', 1, 7, '2025-10-08 13:44:00'),
(103, 'Message 4 du thread 7', 1, 7, '2025-10-08 13:46:00'),
(104, 'Message 5 du thread 7', 1, 7, '2025-10-08 13:48:00'),
(105, 'Message 6 du thread 7', 1, 7, '2025-10-08 13:50:00'),
(106, 'Message 7 du thread 7', 1, 7, '2025-10-08 13:52:00'),
(107, 'Message 8 du thread 7', 1, 7, '2025-10-08 13:54:00'),
(108, 'Message 9 du thread 7', 1, 7, '2025-10-08 13:56:00'),
(109, 'Message 10 du thread 7', 1, 7, '2025-10-08 13:58:00'),
(110, 'Premier message du thread 8', 1, 8, '2025-10-08 14:00:00'),
(111, 'Message 2 du thread 8', 1, 8, '2025-10-08 14:02:00'),
(112, 'Message 3 du thread 8', 1, 8, '2025-10-08 14:04:00'),
(113, 'Message 4 du thread 8', 1, 8, '2025-10-08 14:06:00'),
(114, 'Message 5 du thread 8', 1, 8, '2025-10-08 14:08:00'),
(115, 'Message 6 du thread 8', 1, 8, '2025-10-08 14:10:00'),
(116, 'Message 7 du thread 8', 1, 8, '2025-10-08 14:12:00'),
(117, 'Message 8 du thread 8', 1, 8, '2025-10-08 14:14:00'),
(118, 'Message 9 du thread 8', 1, 8, '2025-10-08 14:16:00'),
(119, 'Message 10 du thread 8', 1, 8, '2025-10-08 14:18:00'),
(120, 'Premier message du thread 9', 1, 9, '2025-10-08 14:20:00'),
(121, 'Message 2 du thread 9', 1, 9, '2025-10-08 14:22:00'),
(122, 'Message 3 du thread 9', 1, 9, '2025-10-08 14:24:00'),
(123, 'Message 4 du thread 9', 1, 9, '2025-10-08 14:26:00'),
(124, 'Message 5 du thread 9', 1, 9, '2025-10-08 14:28:00'),
(125, 'Message 6 du thread 9', 1, 9, '2025-10-08 14:30:00'),
(126, 'Message 7 du thread 9', 1, 9, '2025-10-08 14:32:00'),
(127, 'Message 8 du thread 9', 1, 9, '2025-10-08 14:34:00'),
(128, 'Message 9 du thread 9', 1, 9, '2025-10-08 14:36:00'),
(129, 'Message 10 du thread 9', 1, 9, '2025-10-08 14:38:00');

-- --------------------------------------------------------

--
-- Structure de la table `forumthread`
--

DROP TABLE IF EXISTS `forumthread`;
CREATE TABLE IF NOT EXISTS `forumthread` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(512) NOT NULL,
  `date_creation` timestamp NOT NULL,
  `id_categorie` int NOT NULL,
  `id_user` int NOT NULL COMMENT 'Auteur',
  `pinned` tinyint(1) NOT NULL DEFAULT '0',
  `locked` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `id_categorie` (`id_categorie`) USING BTREE,
  KEY `id_user` (`id_user`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `forumthread`
--

INSERT INTO `forumthread` (`id`, `titre`, `date_creation`, `id_categorie`, `id_user`, `pinned`, `locked`) VALUES
(1, 'Test', '2025-10-08 13:22:30', 1, 1, 0, 0),
(2, 'Test', '2025-10-08 13:31:25', 1, 1, 0, 0),
(3, 'Test', '2025-10-08 13:31:35', 1, 1, 0, 0),
(4, 'Test - Loisirs 1', '2025-10-08 13:32:00', 3, 1, 0, 0),
(5, 'Test - Loisirs 2', '2025-10-08 13:32:13', 3, 1, 0, 0),
(6, 'Test - Loisirs 3', '2025-10-08 13:32:32', 3, 1, 0, 0),
(7, 'Test - Cours1', '2025-10-08 13:33:49', 2, 1, 0, 0),
(8, 'Test - Cours2', '2025-10-08 13:33:49', 2, 1, 0, 0),
(9, 'Test - Cours3', '2025-10-08 13:33:49', 2, 1, 0, 0);

-- --------------------------------------------------------

--
-- Structure de la table `kana`
--

DROP TABLE IF EXISTS `kana`;
CREATE TABLE IF NOT EXISTS `kana` (
  `id` int NOT NULL AUTO_INCREMENT,
  `kana` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `romaji` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `categorie` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('hiragana','katakana') COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=185 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `kana`
--

INSERT INTO `kana` (`id`, `kana`, `romaji`, `categorie`, `type`) VALUES
(1, 'あ', 'a', 'base', 'hiragana'),
(2, 'い', 'i', 'base', 'hiragana'),
(3, 'う', 'u', 'base', 'hiragana'),
(4, 'え', 'e', 'base', 'hiragana'),
(5, 'お', 'o', 'base', 'hiragana'),
(6, 'か', 'ka', 'base', 'hiragana'),
(7, 'き', 'ki', 'base', 'hiragana'),
(8, 'く', 'ku', 'base', 'hiragana'),
(9, 'け', 'ke', 'base', 'hiragana'),
(10, 'こ', 'ko', 'base', 'hiragana'),
(11, 'さ', 'sa', 'base', 'hiragana'),
(12, 'し', 'shi', 'base', 'hiragana'),
(13, 'す', 'su', 'base', 'hiragana'),
(14, 'せ', 'se', 'base', 'hiragana'),
(15, 'そ', 'so', 'base', 'hiragana'),
(16, 'た', 'ta', 'base', 'hiragana'),
(17, 'ち', 'chi', 'base', 'hiragana'),
(18, 'つ', 'tsu', 'base', 'hiragana'),
(19, 'て', 'te', 'base', 'hiragana'),
(20, 'と', 'to', 'base', 'hiragana'),
(21, 'な', 'na', 'base', 'hiragana'),
(22, 'に', 'ni', 'base', 'hiragana'),
(23, 'ぬ', 'nu', 'base', 'hiragana'),
(24, 'ね', 'ne', 'base', 'hiragana'),
(25, 'の', 'no', 'base', 'hiragana'),
(26, 'は', 'ha', 'base', 'hiragana'),
(27, 'ひ', 'hi', 'base', 'hiragana'),
(28, 'ふ', 'fu', 'base', 'hiragana'),
(29, 'へ', 'he', 'base', 'hiragana'),
(30, 'ほ', 'ho', 'base', 'hiragana'),
(31, 'ま', 'ma', 'base', 'hiragana'),
(32, 'み', 'mi', 'base', 'hiragana'),
(33, 'む', 'mu', 'base', 'hiragana'),
(34, 'め', 'me', 'base', 'hiragana'),
(35, 'も', 'mo', 'base', 'hiragana'),
(36, 'や', 'ya', 'base', 'hiragana'),
(37, 'ゆ', 'yu', 'base', 'hiragana'),
(38, 'よ', 'yo', 'base', 'hiragana'),
(39, 'ら', 'ra', 'base', 'hiragana'),
(40, 'り', 'ri', 'base', 'hiragana'),
(41, 'る', 'ru', 'base', 'hiragana'),
(42, 'れ', 're', 'base', 'hiragana'),
(43, 'ろ', 'ro', 'base', 'hiragana'),
(44, 'わ', 'wa', 'base', 'hiragana'),
(45, 'を', 'wo', 'base', 'hiragana'),
(46, 'ん', 'n', 'base', 'hiragana'),
(47, 'が', 'ga', 'dakuten', 'hiragana'),
(48, 'ぎ', 'gi', 'dakuten', 'hiragana'),
(49, 'ぐ', 'gu', 'dakuten', 'hiragana'),
(50, 'げ', 'ge', 'dakuten', 'hiragana'),
(51, 'ご', 'go', 'dakuten', 'hiragana'),
(52, 'ざ', 'za', 'dakuten', 'hiragana'),
(53, 'じ', 'ji', 'dakuten', 'hiragana'),
(54, 'ず', 'zu', 'dakuten', 'hiragana'),
(55, 'ぜ', 'ze', 'dakuten', 'hiragana'),
(56, 'ぞ', 'zo', 'dakuten', 'hiragana'),
(57, 'だ', 'da', 'dakuten', 'hiragana'),
(58, 'ぢ', 'ji', 'dakuten', 'hiragana'),
(59, 'づ', 'zu', 'dakuten', 'hiragana'),
(60, 'で', 'de', 'dakuten', 'hiragana'),
(61, 'ど', 'do', 'dakuten', 'hiragana'),
(62, 'ば', 'ba', 'dakuten', 'hiragana'),
(63, 'び', 'bi', 'dakuten', 'hiragana'),
(64, 'ぶ', 'bu', 'dakuten', 'hiragana'),
(65, 'べ', 'be', 'dakuten', 'hiragana'),
(66, 'ぼ', 'bo', 'dakuten', 'hiragana'),
(67, 'ぱ', 'pa', 'handakuten', 'hiragana'),
(68, 'ぴ', 'pi', 'handakuten', 'hiragana'),
(69, 'ぷ', 'pu', 'handakuten', 'hiragana'),
(70, 'ぺ', 'pe', 'handakuten', 'hiragana'),
(71, 'ぽ', 'po', 'handakuten', 'hiragana'),
(72, 'きゃ', 'kya', 'yoon', 'hiragana'),
(73, 'きゅ', 'kyu', 'yoon', 'hiragana'),
(74, 'きょ', 'kyo', 'yoon', 'hiragana'),
(75, 'しゃ', 'sha', 'yoon', 'hiragana'),
(76, 'しゅ', 'shu', 'yoon', 'hiragana'),
(77, 'しょ', 'sho', 'yoon', 'hiragana'),
(78, 'ちゃ', 'cha', 'yoon', 'hiragana'),
(79, 'ちゅ', 'chu', 'yoon', 'hiragana'),
(80, 'ちょ', 'cho', 'yoon', 'hiragana'),
(81, 'にゃ', 'nya', 'yoon', 'hiragana'),
(82, 'にゅ', 'nyu', 'yoon', 'hiragana'),
(83, 'にょ', 'nyo', 'yoon', 'hiragana'),
(84, 'ひゃ', 'hya', 'yoon', 'hiragana'),
(85, 'ひゅ', 'hyu', 'yoon', 'hiragana'),
(86, 'ひょ', 'hyo', 'yoon', 'hiragana'),
(87, 'みゃ', 'mya', 'yoon', 'hiragana'),
(88, 'みゅ', 'myu', 'yoon', 'hiragana'),
(89, 'みょ', 'myo', 'yoon', 'hiragana'),
(90, 'りゃ', 'rya', 'yoon', 'hiragana'),
(91, 'りゅ', 'ryu', 'yoon', 'hiragana'),
(92, 'りょ', 'ryo', 'yoon', 'hiragana'),
(93, 'ア', 'a', 'base', 'katakana'),
(94, 'イ', 'i', 'base', 'katakana'),
(95, 'ウ', 'u', 'base', 'katakana'),
(96, 'エ', 'e', 'base', 'katakana'),
(97, 'オ', 'o', 'base', 'katakana'),
(98, 'カ', 'ka', 'base', 'katakana'),
(99, 'キ', 'ki', 'base', 'katakana'),
(100, 'ク', 'ku', 'base', 'katakana'),
(101, 'ケ', 'ke', 'base', 'katakana'),
(102, 'コ', 'ko', 'base', 'katakana'),
(103, 'サ', 'sa', 'base', 'katakana'),
(104, 'シ', 'shi', 'base', 'katakana'),
(105, 'ス', 'su', 'base', 'katakana'),
(106, 'セ', 'se', 'base', 'katakana'),
(107, 'ソ', 'so', 'base', 'katakana'),
(108, 'タ', 'ta', 'base', 'katakana'),
(109, 'チ', 'chi', 'base', 'katakana'),
(110, 'ツ', 'tsu', 'base', 'katakana'),
(111, 'テ', 'te', 'base', 'katakana'),
(112, 'ト', 'to', 'base', 'katakana'),
(113, 'ナ', 'na', 'base', 'katakana'),
(114, 'ニ', 'ni', 'base', 'katakana'),
(115, 'ヌ', 'nu', 'base', 'katakana'),
(116, 'ネ', 'ne', 'base', 'katakana'),
(117, 'ノ', 'no', 'base', 'katakana'),
(118, 'ハ', 'ha', 'base', 'katakana'),
(119, 'ヒ', 'hi', 'base', 'katakana'),
(120, 'フ', 'fu', 'base', 'katakana'),
(121, 'ヘ', 'he', 'base', 'katakana'),
(122, 'ホ', 'ho', 'base', 'katakana'),
(123, 'マ', 'ma', 'base', 'katakana'),
(124, 'ミ', 'mi', 'base', 'katakana'),
(125, 'ム', 'mu', 'base', 'katakana'),
(126, 'メ', 'me', 'base', 'katakana'),
(127, 'モ', 'mo', 'base', 'katakana'),
(128, 'ヤ', 'ya', 'base', 'katakana'),
(129, 'ユ', 'yu', 'base', 'katakana'),
(130, 'ヨ', 'yo', 'base', 'katakana'),
(131, 'ラ', 'ra', 'base', 'katakana'),
(132, 'リ', 'ri', 'base', 'katakana'),
(133, 'ル', 'ru', 'base', 'katakana'),
(134, 'レ', 're', 'base', 'katakana'),
(135, 'ロ', 'ro', 'base', 'katakana'),
(136, 'ワ', 'wa', 'base', 'katakana'),
(137, 'ヲ', 'wo', 'base', 'katakana'),
(138, 'ン', 'n', 'base', 'katakana'),
(139, 'ガ', 'ga', 'dakuten', 'katakana'),
(140, 'ギ', 'gi', 'dakuten', 'katakana'),
(141, 'グ', 'gu', 'dakuten', 'katakana'),
(142, 'ゲ', 'ge', 'dakuten', 'katakana'),
(143, 'ゴ', 'go', 'dakuten', 'katakana'),
(144, 'ザ', 'za', 'dakuten', 'katakana'),
(145, 'ジ', 'ji', 'dakuten', 'katakana'),
(146, 'ズ', 'zu', 'dakuten', 'katakana'),
(147, 'ゼ', 'ze', 'dakuten', 'katakana'),
(148, 'ゾ', 'zo', 'dakuten', 'katakana'),
(149, 'ダ', 'da', 'dakuten', 'katakana'),
(150, 'ヂ', 'ji', 'dakuten', 'katakana'),
(151, 'ヅ', 'zu', 'dakuten', 'katakana'),
(152, 'デ', 'de', 'dakuten', 'katakana'),
(153, 'ド', 'do', 'dakuten', 'katakana'),
(154, 'バ', 'ba', 'dakuten', 'katakana'),
(155, 'ビ', 'bi', 'dakuten', 'katakana'),
(156, 'ブ', 'bu', 'dakuten', 'katakana'),
(157, 'ベ', 'be', 'dakuten', 'katakana'),
(158, 'ボ', 'bo', 'dakuten', 'katakana'),
(159, 'パ', 'pa', 'handakuten', 'katakana'),
(160, 'ピ', 'pi', 'handakuten', 'katakana'),
(161, 'プ', 'pu', 'handakuten', 'katakana'),
(162, 'ペ', 'pe', 'handakuten', 'katakana'),
(163, 'ポ', 'po', 'handakuten', 'katakana'),
(164, 'キャ', 'kya', 'yoon', 'katakana'),
(165, 'キュ', 'kyu', 'yoon', 'katakana'),
(166, 'キョ', 'kyo', 'yoon', 'katakana'),
(167, 'シャ', 'sha', 'yoon', 'katakana'),
(168, 'シュ', 'shu', 'yoon', 'katakana'),
(169, 'ショ', 'sho', 'yoon', 'katakana'),
(170, 'チャ', 'cha', 'yoon', 'katakana'),
(171, 'チュ', 'chu', 'yoon', 'katakana'),
(172, 'チョ', 'cho', 'yoon', 'katakana'),
(173, 'ニャ', 'nya', 'yoon', 'katakana'),
(174, 'ニュ', 'nyu', 'yoon', 'katakana'),
(175, 'ニョ', 'nyo', 'yoon', 'katakana'),
(176, 'ヒャ', 'hya', 'yoon', 'katakana'),
(177, 'ヒュ', 'hyu', 'yoon', 'katakana'),
(178, 'ヒョ', 'hyo', 'yoon', 'katakana'),
(179, 'ミャ', 'mya', 'yoon', 'katakana'),
(180, 'ミュ', 'myu', 'yoon', 'katakana'),
(181, 'ミョ', 'myo', 'yoon', 'katakana'),
(182, 'リャ', 'rya', 'yoon', 'katakana'),
(183, 'リュ', 'ryu', 'yoon', 'katakana'),
(184, 'リョ', 'ryo', 'yoon', 'katakana');

-- --------------------------------------------------------

--
-- Structure de la table `quiz_resultats`
--

DROP TABLE IF EXISTS `quiz_resultats`;
CREATE TABLE IF NOT EXISTS `quiz_resultats` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `type_kana` enum('hiragana','katakana') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `categorie` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mode` enum('qcm','saisie') COLLATE utf8mb4_unicode_ci NOT NULL,
  `score` int NOT NULL,
  `total_questions` int NOT NULL,
  `reponses` json NOT NULL,
  `date_quiz` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `quiz_resultats`
--

INSERT INTO `quiz_resultats` (`id`, `user_id`, `type_kana`, `categorie`, `mode`, `score`, `total_questions`, `reponses`, `date_quiz`) VALUES
(1, 6, 'hiragana', '', 'qcm', 14, 46, '{\"あ\": \"a\", \"い\": \"i\", \"う\": \"u\", \"え\": \"e\", \"お\": \"o\", \"か\": \"ka\", \"き\": \"ki\", \"く\": \"ku\", \"け\": \"ke\", \"こ\": \"ko\", \"さ\": \"\", \"し\": \"\", \"す\": \"\", \"せ\": \"\", \"そ\": \"\", \"た\": \"\", \"ち\": \"\", \"つ\": \"\", \"て\": \"\", \"と\": \"\", \"な\": \"\", \"に\": \"\", \"ぬ\": \"\", \"ね\": \"\", \"の\": \"no\", \"は\": \"he\", \"ひ\": \"\", \"ふ\": \"\", \"へ\": \"he\", \"ほ\": \"te\", \"ま\": \"yo\", \"み\": \"\", \"む\": \"\", \"め\": \"\", \"も\": \"\", \"や\": \"\", \"ゆ\": \"yu\", \"よ\": \"\", \"ら\": \"\", \"り\": \"\", \"る\": \"\", \"れ\": \"\", \"ろ\": \"\", \"わ\": \"\", \"を\": \"\", \"ん\": \"n\"}', '2025-10-22 16:53:35'),
(2, 6, 'hiragana', '', 'qcm', 1, 67, '{\"あ\": \"\", \"い\": \"\", \"う\": \"\", \"え\": \"\", \"お\": \"\", \"か\": \"\", \"き\": \"\", \"く\": \"\", \"け\": \"ke\", \"こ\": \"\", \"さ\": \"\", \"し\": \"\", \"す\": \"\", \"せ\": \"\", \"そ\": \"\", \"た\": \"\", \"ち\": \"\", \"つ\": \"\", \"て\": \"\", \"と\": \"\", \"な\": \"\", \"に\": \"\", \"ぬ\": \"\", \"ね\": \"\", \"の\": \"\", \"は\": \"\", \"ひ\": \"\", \"ふ\": \"\", \"へ\": \"\", \"ほ\": \"\", \"ま\": \"\", \"み\": \"\", \"む\": \"\", \"め\": \"\", \"も\": \"\", \"や\": \"\", \"ゆ\": \"\", \"よ\": \"\", \"ら\": \"\", \"り\": \"\", \"る\": \"\", \"れ\": \"\", \"ろ\": \"\", \"わ\": \"\", \"を\": \"\", \"ん\": \"\", \"きゃ\": \"\", \"きゅ\": \"\", \"きょ\": \"\", \"しゃ\": \"\", \"しゅ\": \"\", \"しょ\": \"\", \"ちゃ\": \"\", \"ちゅ\": \"\", \"ちょ\": \"\", \"にゃ\": \"\", \"にゅ\": \"\", \"にょ\": \"\", \"ひゃ\": \"\", \"ひゅ\": \"\", \"ひょ\": \"\", \"みゃ\": \"\", \"みゅ\": \"\", \"みょ\": \"\", \"りゃ\": \"\", \"りゅ\": \"\", \"りょ\": \"\"}', '2025-10-22 17:14:58'),
(3, 6, 'hiragana', 'toutes', 'qcm', 4, 66, '{\"あ\": \"\", \"い\": \"\", \"う\": \"u\", \"え\": \"\", \"お\": \"\", \"か\": \"\", \"が\": \"\", \"き\": \"\", \"ぎ\": \"\", \"く\": \"\", \"ぐ\": \"\", \"け\": \"\", \"げ\": \"\", \"こ\": \"\", \"ご\": \"\", \"さ\": \"\", \"ざ\": \"\", \"し\": \"\", \"じ\": \"\", \"す\": \"\", \"ず\": \"wa\", \"せ\": \"\", \"ぜ\": \"\", \"そ\": \"\", \"ぞ\": \"\", \"た\": \"\", \"だ\": \"\", \"ち\": \"\", \"ぢ\": \"\", \"つ\": \"\", \"づ\": \"\", \"て\": \"\", \"で\": \"\", \"と\": \"\", \"ど\": \"\", \"な\": \"\", \"に\": \"mi\", \"ぬ\": \"\", \"ね\": \"\", \"の\": \"\", \"は\": \"\", \"ば\": \"\", \"ひ\": \"\", \"び\": \"\", \"ふ\": \"\", \"ぶ\": \"\", \"へ\": \"\", \"べ\": \"be\", \"ほ\": \"ho\", \"ぼ\": \"\", \"ま\": \"\", \"み\": \"\", \"む\": \"\", \"め\": \"me\", \"も\": \"\", \"や\": \"\", \"ゆ\": \"\", \"よ\": \"\", \"ら\": \"\", \"り\": \"\", \"る\": \"\", \"れ\": \"\", \"ろ\": \"\", \"わ\": \"\", \"を\": \"\", \"ん\": \"\"}', '2025-10-22 17:19:33');

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin','modo') DEFAULT 'user',
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL,
  `status` enum('active','inactive','banned') DEFAULT 'active',
  `is_active` tinyint(1) DEFAULT '0',
  `token_activation` varchar(255) DEFAULT NULL,
  `token_reset` varchar(64) DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `UC_email` (`email`),
  UNIQUE KEY `UC_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `avatar`, `created_at`, `updated_at`, `last_login`, `status`, `is_active`, `token_activation`, `token_reset`, `reset_expires_at`) VALUES
(1, 'Admin', '', '', 'admin', NULL, '2025-10-08 13:21:12', '2025-10-20 10:11:53', NULL, 'active', 1, NULL, NULL, NULL),
(6, 'HomuRice', 'becone9212@fixwap.com', '$2y$10$VKuyMCU/hWoNjgZ1Cma2BuRXlEIIWvFM.OmnEsysJeqBx7TaUlqaS', 'user', NULL, '2025-10-20 10:08:57', '2025-10-22 14:48:43', '2025-10-22 14:48:43', 'active', 1, '', NULL, NULL),
(7, 'Toto', 'jetaba6979@fogdiver.com', '$2y$10$tqq.jza87TNI9mQUwvkHdunjgE49w9Z4hnr4DRhFXBRhPtidoqx.a', 'user', NULL, '2025-10-22 07:52:35', '2025-10-22 07:57:06', '2025-10-22 07:57:06', 'active', 1, '', NULL, NULL);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `forummessage`
--
ALTER TABLE `forummessage`
  ADD CONSTRAINT `forummessage_ibfk_1` FOREIGN KEY (`id_thread`) REFERENCES `forumthread` (`id`),
  ADD CONSTRAINT `forummessage_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `forumthread`
--
ALTER TABLE `forumthread`
  ADD CONSTRAINT `forumthread_ibfk_1` FOREIGN KEY (`id_categorie`) REFERENCES `forumcategorie` (`id`),
  ADD CONSTRAINT `forumthread_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`);

--
-- Contraintes pour la table `quiz_resultats`
--
ALTER TABLE `quiz_resultats`
  ADD CONSTRAINT `quiz_resultats_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
