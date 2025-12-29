-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 29, 2025 at 02:47 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arabic_sentence`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `created_at`) VALUES
(2, 'aisyah01', '2025-12-29 01:17:49');

-- --------------------------------------------------------

--
-- Table structure for table `arabic_words`
--

CREATE TABLE `arabic_words` (
  `id` int(11) NOT NULL,
  `arabic_word` varchar(100) NOT NULL,
  `meaning` varchar(100) DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `number_type` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `arabic_words`
--

INSERT INTO `arabic_words` (`id`, `arabic_word`, `meaning`, `category`, `gender`, `number_type`) VALUES
(1, 'الْمُسْلِمُ', 'Orang Islam (lelaki)', 'subject', 'masculine', 'singular'),
(2, 'الْمُعَلِّمُ', 'Guru (lelaki)', 'subject', 'masculine', 'singular'),
(3, 'الْمُسْلِمَةُ', 'Orang Islam (perempuan)', 'subject', 'feminine', 'singular'),
(4, 'الْمُعَلِّمَةُ', 'Guru (perempuan)', 'subject', 'feminine', 'singular'),
(5, 'الْمُسْلِمَانِ', 'Dua orang Islam (lelaki)', 'subject', 'masculine', 'dual'),
(6, 'الْمُعَلِّمَانِ', 'Dua guru (lelaki)', 'subject', 'masculine', 'dual'),
(7, 'الْمُسْلِمَتَانِ', 'Dua orang Islam (perempuan)', 'subject', 'feminine', 'dual'),
(8, 'الْمُعَلِّمَتَانِ', 'Dua guru (perempuan)', 'subject', 'feminine', 'dual'),
(9, 'الْمُسْلِمُونَ', 'Orang-orang Islam (lelaki)', 'subject', 'masculine', 'plural'),
(10, 'الْمُعَلِّمُونَ', 'Guru-guru (lelaki)', 'subject', 'masculine', 'plural'),
(11, 'الْمُسْلِمَاتُ', 'Orang-orang Islam (perempuan)', 'subject', 'feminine', 'plural'),
(12, 'الْمُعَلِّمَاتُ', 'Guru-guru (perempuan)', 'subject', 'feminine', 'plural'),
(13, 'نَاجِحٌ', 'Berjaya (lelaki)', 'predicate', 'masculine', 'singular'),
(14, 'مُجْتَهِدٌ', 'Rajin (lelaki)', 'predicate', 'masculine', 'singular'),
(15, 'نَاجِحَةٌ', 'Berjaya (perempuan)', 'predicate', 'feminine', 'singular'),
(16, 'مُجْتَهِدَةٌ', 'Rajin (perempuan)', 'predicate', 'feminine', 'singular'),
(17, 'نَاجِحَانِ', 'Dua berjaya (lelaki)', 'predicate', 'masculine', 'dual'),
(18, 'مُجْتَهِدَانِ', 'Dua rajin (lelaki)', 'predicate', 'masculine', 'dual'),
(19, 'نَاجِحَتَانِ', 'Dua berjaya (perempuan)', 'predicate', 'feminine', 'dual'),
(20, 'مُجْتَهِدَتَانِ', 'Dua rajin (perempuan)', 'predicate', 'feminine', 'dual'),
(21, 'نَاجِحُونَ', 'Berjaya (lelaki, plural)', 'predicate', 'masculine', 'plural'),
(22, 'مُجْتَهِدُونَ', 'Rajin (lelaki, plural)', 'predicate', 'masculine', 'plural'),
(23, 'نَاجِحَاتٌ', 'Berjaya (perempuan, plural)', 'predicate', 'feminine', 'plural'),
(24, 'مُجْتَهِدَاتٌ', 'Rajin (perempuan, plural)', 'predicate', 'feminine', 'plural'),
(100, 'جَلَسَ', 'Duduk (lelaki, past)', 'verb', 'masculine', 'singular'),
(101, 'يَجْلِسُ', 'Dia duduk (lelaki, present)', 'verb', 'masculine', 'singular'),
(102, 'قَامَ', 'Berdiri (lelaki, past)', 'verb', 'masculine', 'singular'),
(103, 'يَقُومُ', 'Dia berdiri (lelaki, present)', 'verb', 'masculine', 'singular'),
(104, 'جَلَسَتْ', 'Duduk (perempuan, past)', 'verb', 'feminine', 'singular'),
(105, 'تَجْلِسُ', 'Dia duduk (perempuan, present)', 'verb', 'feminine', 'singular'),
(106, 'قَامَتْ', 'Berdiri (perempuan, past)', 'verb', 'feminine', 'singular'),
(107, 'تَقُومُ', 'Dia berdiri (perempuan, present)', 'verb', 'feminine', 'singular'),
(108, 'جَلَسَا', 'Kedua-dua duduk (lelaki, past)', 'verb', 'masculine', 'dual'),
(109, 'يَجْلِسَانِ', 'Kedua-dua duduk (lelaki, present)', 'verb', 'masculine', 'dual'),
(110, 'قَامَا', 'Kedua-dua berdiri (lelaki, past)', 'verb', 'masculine', 'dual'),
(111, 'يَقُومَانِ', 'Kedua-dua berdiri (lelaki, present)', 'verb', 'masculine', 'dual'),
(112, 'جَلَسَتَا', 'Kedua-dua duduk (perempuan, past)', 'verb', 'feminine', 'dual'),
(113, 'تَجْلِسَانِ', 'Kedua-dua duduk (perempuan, present)', 'verb', 'feminine', 'dual'),
(114, 'قَامَتَا', 'Kedua-dua berdiri (perempuan, past)', 'verb', 'feminine', 'dual'),
(115, 'تَقُومَانِ', 'Kedua-dua berdiri (perempuan, present)', 'verb', 'feminine', 'dual'),
(116, 'جَلَسُوا', 'Mereka duduk (lelaki, past)', 'verb', 'masculine', 'plural'),
(117, 'يَجْلِسُونَ', 'Mereka duduk (lelaki, present)', 'verb', 'masculine', 'plural'),
(118, 'قَامُوا', 'Mereka berdiri (lelaki, past)', 'verb', 'masculine', 'plural'),
(119, 'يَقُومُونَ', 'Mereka berdiri (lelaki, present)', 'verb', 'masculine', 'plural'),
(120, 'جَلَسْنَ', 'Mereka duduk (perempuan, past)', 'verb', 'feminine', 'plural'),
(121, 'يَجْلِسْنَ', 'Mereka duduk (perempuan, present)', 'verb', 'feminine', 'plural'),
(122, 'قُمْنَ', 'Mereka berdiri (perempuan, past)', 'verb', 'feminine', 'plural'),
(123, 'يَقُمْنَ', 'Mereka berdiri (perempuan, present)', 'verb', 'feminine', 'plural'),
(124, 'كَتَبَ', 'Menulis (lelaki, past)', 'verb', 'masculine', 'singular'),
(125, 'يَكْتُبُ', 'Dia menulis (lelaki, present)', 'verb', 'masculine', 'singular'),
(126, 'فَهِمَ', 'Memahami (lelaki, past)', 'verb', 'masculine', 'singular'),
(127, 'يَفْهَمُ', 'Dia memahami (lelaki, present)', 'verb', 'masculine', 'singular'),
(128, 'كَتَبَتْ', 'Menulis (perempuan, past)', 'verb', 'feminine', 'singular'),
(129, 'تَكْتُبُ', 'Dia menulis (perempuan, present)', 'verb', 'feminine', 'singular'),
(130, 'فَهِمَتْ', 'Memahami (perempuan, past)', 'verb', 'feminine', 'singular'),
(131, 'تَفْهَمُ', 'Dia memahami (perempuan, present)', 'verb', 'feminine', 'singular'),
(132, 'كَتَبَا', 'Kedua-dua menulis (lelaki, past)', 'verb', 'masculine', 'dual'),
(133, 'يَكْتُبَانِ', 'Kedua-dua menulis (lelaki, present)', 'verb', 'masculine', 'dual'),
(134, 'فَهِمَا', 'Kedua-dua memahami (lelaki, past)', 'verb', 'masculine', 'dual'),
(135, 'يَفْهَمَانِ', 'Kedua-dua memahami (lelaki, present)', 'verb', 'masculine', 'dual'),
(136, 'كَتَبَتَا', 'Kedua-dua menulis (perempuan, past)', 'verb', 'feminine', 'dual'),
(137, 'تَكْتُبَانِ', 'Kedua-dua menulis (perempuan, present)', 'verb', 'feminine', 'dual'),
(138, 'فَهِمَتَا', 'Kedua-dua memahami (perempuan, past)', 'verb', 'feminine', 'dual'),
(139, 'تَفْهَمَانِ', 'Kedua-dua memahami (perempuan, present)', 'verb', 'feminine', 'dual'),
(140, 'كَتَبُوا', 'Mereka menulis (lelaki, past)', 'verb', 'masculine', 'plural'),
(141, 'يَكْتُبُونَ', 'Mereka menulis (lelaki, present)', 'verb', 'masculine', 'plural'),
(142, 'فَهِمُوا', 'Mereka memahami (lelaki, past)', 'verb', 'masculine', 'plural'),
(143, 'يَفْهَمُونَ', 'Mereka memahami (lelaki, present)', 'verb', 'masculine', 'plural'),
(144, 'كَتَبْنَ', 'Mereka menulis (perempuan, past)', 'verb', 'feminine', 'plural'),
(145, 'يَكْتُبْنَ', 'Mereka menulis (perempuan, present)', 'verb', 'feminine', 'plural'),
(146, 'فَهِمْنَ', 'Mereka memahami (perempuan, past)', 'verb', 'feminine', 'plural'),
(147, 'يَفْهَمْنَ', 'Mereka memahami (perempuan, present)', 'verb', 'feminine', 'plural'),
(200, 'التِّلْمِيذُ', 'Pelajar (lelaki)', 'subject', 'masculine', 'singular'),
(201, 'التِّلْمِيذَةُ', 'Pelajar (perempuan)', 'subject', 'feminine', 'singular'),
(202, 'التِّلْمِيذَانِ', 'Dua pelajar (lelaki)', 'subject', 'masculine', 'dual'),
(203, 'التِّلْمِيذَتَانِ', 'Dua pelajar (perempuan)', 'subject', 'feminine', 'dual'),
(204, 'التَّلَامِيذُ', 'Pelajar-pelajar (lelaki)', 'subject', 'masculine', 'plural'),
(205, 'التِّلْمِيذَاتُ', 'Pelajar-pelajar (perempuan)', 'subject', 'feminine', 'plural'),
(206, 'الطَّالِبُ', 'Pelajar (lelaki)', 'subject', 'masculine', 'singular'),
(207, 'الطَّالِبَةُ', 'Pelajar (perempuan)', 'subject', 'feminine', 'singular'),
(208, 'الطَّالِبَانِ', 'Dua pelajar (lelaki)', 'subject', 'masculine', 'dual'),
(209, 'الطَّالِبَتَانِ', 'Dua pelajar (perempuan)', 'subject', 'feminine', 'dual'),
(210, 'الطُّلَّابُ', 'Pelajar-pelajar (lelaki)', 'subject', 'masculine', 'plural'),
(211, 'الطَّالِبَاتُ', 'Pelajar-pelajar (perempuan)', 'subject', 'feminine', 'plural'),
(300, 'الدَّرْسَ', 'Pelajaran', 'object', 'masculine', 'singular'),
(301, 'الْكِتَابَ', 'Buku', 'object', 'masculine', 'singular'),
(302, 'الْقُرْآنَ', 'Al-Quran', 'object', 'masculine', 'singular'),
(303, 'الْوَاجِبَ', 'Tugasan', 'object', 'masculine', 'singular'),
(304, 'الْقِصَّةَ', 'Cerita', 'object', 'feminine', 'singular'),
(305, 'الرِّسَالَةَ', 'Pesanan', 'object', 'feminine', 'singular');

-- --------------------------------------------------------

--
-- Table structure for table `sentences`
--

CREATE TABLE `sentences` (
  `id` int(11) NOT NULL,
  `arabic_sentence` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sentences`
--

INSERT INTO `sentences` (`id`, `arabic_sentence`, `created_at`) VALUES
(1, 'طالبتان', '2025-12-23 03:29:55'),
(2, 'الطالبة', '2025-12-23 03:31:14');

-- --------------------------------------------------------

--
-- Table structure for table `wheel_answers`
--

CREATE TABLE `wheel_answers` (
  `id` int(11) NOT NULL,
  `wheel_item_id` int(11) DEFAULT NULL,
  `correct_words` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wheel_items`
--

CREATE TABLE `wheel_items` (
  `id` int(11) NOT NULL,
  `arabic_text` text NOT NULL,
  `english_description` text NOT NULL,
  `category` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wheel_items`
--

INSERT INTO `wheel_items` (`id`, `arabic_text`, `english_description`, `category`) VALUES
(1, '١. م + خ<br>مفرد مذكر', 'Single Masculine (Mufrad Muzakkar)', 'subject'),
(2, '٢. م + خ<br>مفرد مؤنث', 'Single Feminine (Mufrad Muannath)', 'subject'),
(3, '٣. م + خ<br>مثنى مذكر', 'Dual Masculine (Muthanna Muzakkar)', 'subject'),
(4, '٤. م + خ<br>مثنى مؤنث', 'Dual Feminine (Muthanna Muannath)', 'subject'),
(5, '٥. م + خ<br>جمع مذكر', 'Plural Masculine (Jamak Muzakkar)', 'subject'),
(6, '٦. م + خ<br>جمع مؤنث', 'Plural Feminine (Jamak Muannath)', 'subject'),
(7, '٧. ف + فا<br>(٣+ مؤنث)<br>ف + فا + م به', 'Verb (3+ Feminine)', 'verb'),
(8, '٨. ف + فا<br>(٣+ مذكر)<br>ف + فا + م به', 'Verb (3+ Masculine)', 'verb'),
(9, '٩. ف + فا<br>(٢ مؤنث)<br>ف + فا + م به', 'Verb (2 Feminine)', 'verb'),
(10, '١٠. ف + فا<br>(٢ مذكر)<br>ف + فا + م به', 'Verb (2 Masculine)', 'verb'),
(11, '١١. ف + فا<br>(١ مؤنث)<br>ف + فا + م به', 'Verb (1 Feminine)', 'verb'),
(12, '١٢. ف + فا<br>(١ مذكر)<br>ف + فا + م به', 'Verb (1 Masculine)', 'verb');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `arabic_words`
--
ALTER TABLE `arabic_words`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sentences`
--
ALTER TABLE `sentences`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wheel_answers`
--
ALTER TABLE `wheel_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wheel_item_id` (`wheel_item_id`);

--
-- Indexes for table `wheel_items`
--
ALTER TABLE `wheel_items`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `arabic_words`
--
ALTER TABLE `arabic_words`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=306;

--
-- AUTO_INCREMENT for table `sentences`
--
ALTER TABLE `sentences`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `wheel_answers`
--
ALTER TABLE `wheel_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wheel_items`
--
ALTER TABLE `wheel_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wheel_answers`
--
ALTER TABLE `wheel_answers`
  ADD CONSTRAINT `wheel_answers_ibfk_1` FOREIGN KEY (`wheel_item_id`) REFERENCES `wheel_items` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
