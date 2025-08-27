-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 16, 2023 at 01:30 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `unimasoft`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` int NOT NULL,
  `p` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `p`) VALUES
(1, 'Unimasoft is a company operating in the technology sectors, including Design, Animation, Software, Robotics, & IoT. Unimasoft also has dynamic fields such as management and branding.\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `animasi`
--

CREATE TABLE `animasi` (
  `id` int NOT NULL,
  `img` text NOT NULL,
  `h2` text NOT NULL,
  `span` text NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `animasi`
--

INSERT INTO `animasi` (`id`, `img`, `h2`, `span`, `link`) VALUES
(2, '6525fb807f2a9.png', 'SEQUENCE', 'While the gecko was asleep, he woke up because he was choking on an insect. When the bug came out, the gecko ran away in fear. But the insect followed it, until it didn\'t realise it had climbed on the gecko\'s head. The insect wants to be friends with the gecko. ', 'https://youtu.be/5gxJDcl6dYo?si=w-0NcOGy8Brotd1W'),
(3, '6525fb9f1b5a2.png', 'QUEUE', 'A gecko who can\'t wait to do something. From being impatient in queuing for groceries, to being impatient in driving. What should be done by gecko? Video 3 (public toilet)', 'https://youtu.be/UrVX63D3vUA?si=0nvRIjc3YLmBMU8d'),
(4, '6525fbe99c7c2.png', 'ALLERGY', 'A gecko who doesn\'t take care of his hygiene, so he gets itchy spots all over his body. The doctor gave him medicine and taught the gecko how to keep his body clean and healthy.', 'https://youtu.be/1T_rHdo_wN0?si=1riGZjzpolvTzvuK'),
(5, '6525fc3dd70e4.png', 'SNACKSWITCHED', 'A stingy gecko does not want to share cookies and another gecko takes cookies without permission, capable of making the gecko furious, even though in his bag, he still has cookies.', 'https://youtu.be/PHeFpsqBttM?si=kKgxazIIYc98FvIS'),
(6, '6525fc5a882b8.png', 'COLOUR FIGHTING', 'Two geckos whose different colour preferences put them at odds. After some thought, it turns out that doing something together with their different favourites isn\'t bad and makes it more fun.', 'https://youtu.be/Jr9iyhHcgE8?si=TavPiOmgeAR2NtOF'),
(7, '6525fb6896a2f.png', 'PUBLIC TOILET', 'A gecko who couldn\'t resist going to the bathroom. It knocked on the door, and even kicked the door to hurry the person using it. But... what happened next?', 'https://youtu.be/5uy4Qdh4urY?si=EfyTod73Wui2y9ry');

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int NOT NULL,
  `maps` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `p` text NOT NULL,
  `iconIG` text NOT NULL,
  `linkIG` text NOT NULL,
  `iconFB` text NOT NULL,
  `linkFB` text NOT NULL,
  `iconTelephone` text NOT NULL,
  `linkNomor` text NOT NULL,
  `nomor` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `maps`, `p`, `iconIG`, `linkIG`, `iconFB`, `linkFB`, `iconTelephone`, `linkNomor`, `nomor`) VALUES
(1, 'https://maps.app.goo.gl/ZquQicMUsFnd3Unr7', 'Raya Sengkaling Road, Sengkaling, Mulyoagung, District. Dau, Malang Regency, East Java 65151', 'bx bxl-instagram-alt', 'https://www.instagram.com/unimasoft_id/', 'bx bxl-facebook-circle', 'https://web.facebook.com/unimasoft.team/', 'bx bxs-phone', 'http://unimasoft.test/tel:+6281343099431', '+62 813 4309 9431');

-- --------------------------------------------------------

--
-- Table structure for table `footer`
--

CREATE TABLE `footer` (
  `id` int NOT NULL,
  `img` text NOT NULL,
  `title` text NOT NULL,
  `p` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `footer`
--

INSERT INTO `footer` (`id`, `img`, `title`, `p`) VALUES
(1, '651cf0fdf2b3b.png', 'Unimasoft', 'Unimasoft is a company operating in the technology sectors, including Design, Animation, Software, Robotics, & IoT. Unimasoft also has dynamic fields such as management and branding.\r\n\r\n\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `game`
--

CREATE TABLE `game` (
  `id` int NOT NULL,
  `img` text NOT NULL,
  `h2` text NOT NULL,
  `span` text NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `game`
--

INSERT INTO `game` (`id`, `img`, `h2`, `span`, `link`) VALUES
(1, '6522af900ebed.png', 'Commando : Delta Eartch Conflict', 'An intense 2.5D platformer game with character customization, gripping storyline, and challenging gameplay, where players aim to restore peace to Delta Earth and determine its fate.', '#'),
(2, '6522b1ad89c5a.png', 'Garuda the Protector 3D', 'An RPG with Garuda as the main character, where players must complete levels, face challenges, battle powerful enemies, improve their skills, find rare items, and master Garuda\'s Heroic powers to achieve victory.', '#'),
(3, '6522b2cadf2c8.png', 'Garuda the Protector 2D', 'A 2D adventure game where players choose the character Garuda to rescue a princess from monster attacks. This game offers various levels with increasingly challenging obstacles, including additional enemies, traps, and changes to the level map.', '#'),
(4, '6522b44f1fb1d.png', 'Air Force Lunc', 'A video game with an aircraft and alien theme offers an exciting experience as a pilot combating alien attacks. There are various levels with challenges, different types and skins of aircraft, and 12 pilots with special abilities to assist in the fight against aliens.', '#'),
(5, '6522b49ea8b7b.png', 'Edugator', 'This Augmented Reality educational game takes learning to a new level. By combining cutting-edge AR technology with brain-stimulating questions, this game sparks curiosity, enhances understanding of the world around us, and nurtures an interest in learning in a fun and interactive way. ', '#');

-- --------------------------------------------------------

--
-- Table structure for table `home`
--

CREATE TABLE `home` (
  `id` int NOT NULL,
  `h1` text NOT NULL,
  `p` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `home`
--

INSERT INTO `home` (`id`, `h1`, `p`) VALUES
(1, 'UNIVERSAL ANIMATION AND SOFTWARE', 'Innovative Technology Solutions for the Future <br> We turn ideas into reality through Design, Animation, Software, Robotics and IoT');

-- --------------------------------------------------------

--
-- Table structure for table `opening_hours`
--

CREATE TABLE `opening_hours` (
  `id` int NOT NULL,
  `li` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `opening_hours`
--

INSERT INTO `opening_hours` (`id`, `li`) VALUES
(1, 'Mon - Fri: 09:00 - 17:00'),
(2, 'Saturday: 09:00 - 12:00'),
(3, 'Sunday: Close');

-- --------------------------------------------------------

--
-- Table structure for table `our_service`
--

CREATE TABLE `our_service` (
  `id` int NOT NULL,
  `link` text NOT NULL,
  `li` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `our_service`
--

INSERT INTO `our_service` (`id`, `link`, `li`) VALUES
(1, '#about', 'About Us '),
(2, '#service', 'Services'),
(3, '', 'Portfolio'),
(4, '', 'Opening Hours'),
(5, '', 'Contact Us');

-- --------------------------------------------------------

--
-- Table structure for table `portfolio`
--

CREATE TABLE `portfolio` (
  `id` int NOT NULL,
  `img` text NOT NULL,
  `h2` text NOT NULL,
  `span` text NOT NULL,
  `link` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `portfolio`
--

INSERT INTO `portfolio` (`id`, `img`, `h2`, `span`, `link`) VALUES
(1, '65250847a66e8.png', 'GHG STAND', 'Global Health Research Group on Sustainable Treatment for Anxiety and Depression in Indonesia.', 'https://ghstand.id/'),
(2, 'kemenkesfinal.png', 'SP2TP', 'Integrated Recording and Reporting System for Malang District Health Service Community Health Center', 'http://sp2tpdinkes.malangkab.go.id/'),
(3, 'sakipfinal.png', 'SAKIP', 'The system integrates planning, budgeting, and performance reporting in line with financial accountability.', 'https://sam-dpkpck.malangkab.go.id/'),
(4, 'puprlogo.png', 'Coastal Engineering Center', 'Coastal Engineering Center, Directorate General of Water Resources, Ministry of Public Works and Public Housing, Republic of Indonesia.', 'https://www.balaipantai.com/'),
(5, 'kabmalangfinal.png', 'Sutera Emas', 'Sutera Emas is a breakthrough in speeding up data collection by empowering trained cadres at the grassroots level, specifically in the Rukun Tetangga (RT) areas.', 'https://suteraemas.malangkab.go.id/'),
(6, 'kabmalangfinal.png', 'Astaga', 'Astaga data application Malang District health office.', 'http://keluargasehat.malangkab.go.id/'),
(10, '6522bae0b4ab9.png', 'DPK-CPK', 'The Department of Housing, Settlement Areas, and Regional Infrastructure', 'https://example.com'),
(11, '65250b08454bc.png', 'RN BILLING SERVICE', 'Billing MikroTik PPPoE and Hotspot A powerful billing application and Radius server Billing for ISP RTRWNET and Hotspot', 'https://rnbilling.lintasdaya.net.id/index.php?_route=home'),
(12, '65250ce532c69.png', 'SI-PENA', 'Information System for Rental Payment of Rusunawa Kota Malang', 'https://sipena.site/');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int NOT NULL,
  `img` text NOT NULL,
  `h4` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `img`, `h4`) VALUES
(1, '651d08b6b9023.png', 'We are a reliable partner in the digital transformation journey of companies, from a medium to large companies.'),
(2, '651d08d60663c.png', 'We combine leading technology with innovation to transform business processes into automated digital solutions.'),
(3, '651d08df30a96.png', 'We understand that the future of business is digital, and we are ready to help you achieve a competitive advantage through the best technology solutions.');

-- --------------------------------------------------------

--
-- Table structure for table `social_media`
--

CREATE TABLE `social_media` (
  `id` int NOT NULL,
  `icon` text NOT NULL,
  `linkIg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `icon2` text NOT NULL,
  `linkFb` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `social_media`
--

INSERT INTO `social_media` (`id`, `icon`, `linkIg`, `icon2`, `linkFb`) VALUES
(1, 'bx bxl-instagram-alt', 'https://www.instagram.com/unimasoft_id/', 'bx bxl-facebook-circle', 'https://web.facebook.com/unimasoft.team/');

-- --------------------------------------------------------

--
-- Table structure for table `telephone`
--

CREATE TABLE `telephone` (
  `id` int NOT NULL,
  `icon` text NOT NULL,
  `linkNomor` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `nomor` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `telephone`
--

INSERT INTO `telephone` (`id`, `icon`, `linkNomor`, `nomor`) VALUES
(1, 'bx bxs-phone', 'http://unimasoft.test/tel:+6281343099431', '+62 813 4309 9431');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int NOT NULL,
  `username` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `fullname` text NOT NULL,
  `email` text NOT NULL,
  `password` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `last_login` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `username`, `fullname`, `email`, `password`, `last_login`) VALUES
(2, 'admin', 'Zamah Sari', 'zamahsari@gmail.com', 'admin123', '0000-00-00 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `animasi`
--
ALTER TABLE `animasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footer`
--
ALTER TABLE `footer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `game`
--
ALTER TABLE `game`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `home`
--
ALTER TABLE `home`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `opening_hours`
--
ALTER TABLE `opening_hours`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `our_service`
--
ALTER TABLE `our_service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `portfolio`
--
ALTER TABLE `portfolio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_media`
--
ALTER TABLE `social_media`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `telephone`
--
ALTER TABLE `telephone`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `animasi`
--
ALTER TABLE `animasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `footer`
--
ALTER TABLE `footer`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `game`
--
ALTER TABLE `game`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `home`
--
ALTER TABLE `home`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `opening_hours`
--
ALTER TABLE `opening_hours`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `our_service`
--
ALTER TABLE `our_service`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `portfolio`
--
ALTER TABLE `portfolio`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `social_media`
--
ALTER TABLE `social_media`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `telephone`
--
ALTER TABLE `telephone`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
