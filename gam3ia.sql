-- phpMyAdmin SQL Dump
-- version 4.6.5.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 01, 2017 at 12:45 PM
-- Server version: 10.1.21-MariaDB
-- PHP Version: 7.0.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `gam3ia`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `activities_id` int(20) NOT NULL,
  `wasf` text COLLATE utf8_general_mysql500_ci NOT NULL,
  `start_date` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL,
  `end_date` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL,
  `activities_name` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL,
  `name` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_mysql500_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`activities_id`, `wasf`, `start_date`, `end_date`, `activities_name`, `name`) VALUES
(21, 'تم عمل مساعدات لطبة الجامعات فى دفع المصروفات فى بداية العام الدراسى لحوالى 2000  طالب باجمالى مبلغ اكثر مليون جنيه - ومستمرين فى تقديم الدعم لأبنائنا الطلاب', '-', '-', 'مساعدات اجتماعيه', 'دعم المصاريف الدراسيه'),
(22, 'مساعدة الطلبه فى حالات المرض والكوارث بدعم مالى', '-', '-', 'مساعدات اجتماعيه', 'دعم الطلبه فى حالات المرض والكوارس'),
(23, 'تم المشاركه فى العرس الجماعى للأيتام', '-', '-', 'مساعدات اجتماعيه', 'العرس الجماعى للأيتام'),
(24, 'تم انشاء مبنى سكنى وبه مقر الجمعيه على مساحة 1000 متر', '-', '-', 'بناء منشأت', 'بناء مبنى سكنى'),
(25, 'تم شراء عماره بمدينة مطروح للمصايف الخاصه بالطلبه واسرهم', '-', '-', 'مشروعات مختلفه', 'المصايف'),
(26, 'andرحلة عمره مستوى 4 نجوم and\r\n---------------------------and\r\nلمدة 11 يوم 10 ليالى ذهاب يوم 27 فبراير و عوده 8 مارس 2016 and\r\n---------------------------and\r\nالسعر بعد الدعم --- 5000 --- جنيه تسكين رباعى and\r\nللحجز تسكين ثنائي او ثلاثى حسب الامكانيات مع دفع الفرق and\r\n---------------------------and\r\nشامل الانتقالات ( طيران مصر للطيران )and\r\nوالاقامه والمزارات + وجبة غداء مغلفه يوميا طول مدة الرحلهand\r\n---------------------------and\r\nاخر موعد للحجز 15 يناير 2016 and\r\n---------------------------and\r\nللحجز والاستعلام :and\r\nمقر الجمعيه شارع الاشراف خلف مستشفى الجمعيه أعلى معامل وتحاليل سما سكانand\r\nللأستفسار :and\r\n 0133227975 - 01027126048 - 01222751850 and', '27 فبراير 2016', '8 مارس 2016', 'حج وعمره', 'رحلات العمره'),
(27, 'andفندق سي جل 4 نجوم بلاسand\r\nبسعر 650 جنيه للفرد فى الغردفه المزدوجه او الثلاثيهand\r\nلمدة 4 ايام و 3 ليالىand\r\n_____________________and\r\nتشمل على :and\r\n* الانتقالات ذهاب وعوده بأتوبيسات حديثه ومكيفه.and\r\n* الاقامه بفندق سي جل 4 نجوم بلاس صف اول على البحر مباشرة.and\r\n* الافطار + الغداء + العشاء + مشروبات طول اليوم (بوفيه مفتوح).and\r\n* استخدام 8 حمامات سباحه + استخدام 11 لعبه مائيه بالفندق + استخدام الشاطىء.and\r\n* مشرف محترف ومدرب على أعلى مستوى مرافق للمجموعه طوال الرحله لتنفيذ اى برامج خارجيه والعمل على راحة العميل.and\r\n_____________________and\r\nاسعار الاطفال :and\r\n* الطفل الاول حتى 6 سنوات مجانا فى الاقامه وفى حالة طلب \r\nكرسى بالباص يضاف مبلغ 180 جنيه قيمة الكرسى (اختيارى)and\r\n*الطفل الثانى من 6 الى 12 سنه تكلفة 400 جنيه شامله الاقامه + كرسى بالباص ( بشرط الاقامه مع زويهم )and\r\n_____________________and\r\nللحجز والاستعلام :and\r\n\r\nمقر الجمعيه شارع الاشراف خلف مستشفى الجمعيه أعلى معامل وتحاليل سما سكانand\r\n\r\nللأستفسار :and\r\n\r\n0133227975 - 01027126048', '29 يناير 2016', '1 فبراير 2016', 'معسكرات ورحلات', 'رحلات الغردقه لنصف العام'),
(28, 'andالاقامه بمركب 5 نجوم and\r\nبسعر 800 جنيه للفرد فى الغردفه المزدوجه او الثلاثيهand\r\nلمدة 4 ايام و 3 ليالىand\r\n_____________________and\r\nتشمل على :and\r\n* الانتقالات ذهاب وعوده بالقطار درجه ثانيه او اولى مكيفه حسب الامكانيات مع الجهات المختصه.and\r\n* الاقامه بمركب 5 نجوم بالوجبات ( فطار + غداء + عشاء ) بوفيه مفتوح.and\r\n* برنامج المزارات فى اسوان والاقصر وكوم امبو وادفو.and\r\n*  اكراميات اساسيه تدفع لحاملى الحقائب بالمركب .and\r\n* مشرف محترف ومدرب على أعلى مستوى مرافق للمجموعه طوال الرحله لتنفيذ اى برامج خارجيه والعمل على راحة العميل.and\r\n_____________________and\r\nاسعار الاطفال :and\r\n* الطفل الاول من 4 - 6 سنوات مجانا فى الاقامه والوجبات ويحصل على مبلغ 180 جنيه رسوم المزارات فقط وفى حالة حجز كورسى بالقطار يتم التنويه اثناء الحجز ويتم التحصيل اثناء الرحله حسب سعر التذكره and\r\n* الطفل الثانى 450 جنيه اقامه + برنامج المزارات ويتم تحصيل قيمة التذكره اثناء الرحله حسب السعر .and\r\n_____________________and\r\nللحجز والاستعلام :and\r\n\r\nمقر الجمعيه شارع الاشراف خلف مستشفى الجمعيه أعلى معامل وتحاليل سما سكانand\r\n\r\nللأستفسار :and\r\n\r\n0133227975 - 01027126048', '9 فبراير 2016', '12 فبراير 2016', 'معسكرات ورحلات', 'رحلات الاقصر واسوان لنصف العام');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id_activities` int(20) NOT NULL,
  `image` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_mysql500_ci;

--
-- Dumping data for table `images`
--

INSERT INTO `images` (`id_activities`, `image`) VALUES
(6, 'images/26fa65e9fbd551ac39337b12f7447edc.jpg'),
(6, 'images/26fa65e9fbd551ac39337b12f7447edc.jpg1e5a10961140f3ef19c246eccf7814a8.jpg'),
(10, 'images/4f1c89dc7a0d71076a163e9ac5fb70dd.jpg'),
(10, 'images/4f1c89dc7a0d71076a163e9ac5fb70dd.jpg839445d6cd42527c9cdcc8b142ec6dfe.jpg'),
(12, 'images/34ebaf171adefa854275cebc3cfb1dce.jpg'),
(12, 'images/34ebaf171adefa854275cebc3cfb1dce.jpg940b47333168edda142c856d8bd583f3.jpg'),
(12, 'images/512e7442a8cb8042fdd13977290180b3.png'),
(12, 'images/512e7442a8cb8042fdd13977290180b3.png682641bb028cda8764cea3908dc8cc1f.png'),
(12, 'images/512e7442a8cb8042fdd13977290180b3.png682641bb028cda8764cea3908dc8cc1f.pnga970e5dd768ab02bcb5f45a4c5ddef2e.png'),
(17, 'images/02a2ea369a291253b3c3085532b97b30.png'),
(17, 'images/c842e509d69ff70862906dc61f4bddbe.png'),
(17, 'images/c842e509d69ff70862906dc61f4bddbe.png435d3ae859c617dea598508ac32fdeca.jpg'),
(18, 'images/672b8a02c0a2b52cb650060536eb3cff.jpg'),
(16, 'images/dab072ee3ce5b2935dca94896351b197.png'),
(19, 'images/6e890ea3afbb77fba3de2b41ae813ecf.jpg'),
(20, 'images/0a1212660420d4182469e0f07047f6b6.jpg'),
(20, 'images/f3365996e3700c6e646715ef3b848b3c.png'),
(20, 'images/f3365996e3700c6e646715ef3b848b3c.pngc1d1693b873fa00a8d92f2d6315ac144.png'),
(20, 'images/f3365996e3700c6e646715ef3b848b3c.pngc1d1693b873fa00a8d92f2d6315ac144.png3033633f779f5ed248fb214539557c10.jpg'),
(20, 'images/f3365996e3700c6e646715ef3b848b3c.pngc1d1693b873fa00a8d92f2d6315ac144.png3033633f779f5ed248fb214539557c10.jpg8afd58b2087c6a81e3932d9d471cab71.jpg'),
(21, 'images/aba1e688a4e35391c4c224121ece562e.jpg'),
(21, 'images/175e70ce22ed4c702ae07432a907a0f0.jpg'),
(21, 'images/175e70ce22ed4c702ae07432a907a0f0.jpg787a5a0ba27fee1a9e6d20a90c201bd0.jpg'),
(21, 'images/175e70ce22ed4c702ae07432a907a0f0.jpg787a5a0ba27fee1a9e6d20a90c201bd0.jpged557e8166d5433c4424ae572c438113.jpg'),
(22, 'images/b5ba5ba639dfdb09949e0fa350d4031c.jpg'),
(22, 'images/b5ba5ba639dfdb09949e0fa350d4031c.jpgb065c08a73c349a732bd3e19cb25e122.jpg'),
(22, 'images/b5ba5ba639dfdb09949e0fa350d4031c.jpgb065c08a73c349a732bd3e19cb25e122.jpg9dbb58c4239def614e86ae4a5486d2d7.jpg'),
(23, 'images/f99d8b037571371c440c355627bed1a7.jpg'),
(23, 'images/f99d8b037571371c440c355627bed1a7.jpg3c048704c2d800c01bb968a5a822db39.jpg'),
(23, 'images/f99d8b037571371c440c355627bed1a7.jpg3c048704c2d800c01bb968a5a822db39.jpg0260761f35771b69d90b33cb288c911e.jpg'),
(23, 'images/f99d8b037571371c440c355627bed1a7.jpg3c048704c2d800c01bb968a5a822db39.jpg0260761f35771b69d90b33cb288c911e.jpg911f26aa3a86d0e5a7f9cb5acf8f57ca.jpg'),
(24, 'images/e9351010ed53802d1ed5a811a09c08d9.jpg'),
(25, 'images/c4660bc05ebd3462181291a33c33b5fa.jpg'),
(25, 'images/c4660bc05ebd3462181291a33c33b5fa.jpg23ba5d7086fa87f653a1e975c82264bc.jpg'),
(25, 'images/c4660bc05ebd3462181291a33c33b5fa.jpg23ba5d7086fa87f653a1e975c82264bc.jpgc4302a3af7919e6ee1f4f73761b7f347.jpg'),
(25, 'images/c4660bc05ebd3462181291a33c33b5fa.jpg23ba5d7086fa87f653a1e975c82264bc.jpgc4302a3af7919e6ee1f4f73761b7f347.jpg6150b82fb9a8cb124191eecb3dfb0f99.jpg'),
(27, 'images/8919cb4e8edc494d1747d2d79b9b8931.jpg'),
(27, 'images/8919cb4e8edc494d1747d2d79b9b8931.jpg5d9f12714ad1bcaabd99f64fd2de6ec8.jpg'),
(27, 'images/8919cb4e8edc494d1747d2d79b9b8931.jpg5d9f12714ad1bcaabd99f64fd2de6ec8.jpg690397021f93c7ed5252d5d41d64ad24.jpg'),
(27, 'images/8919cb4e8edc494d1747d2d79b9b8931.jpg5d9f12714ad1bcaabd99f64fd2de6ec8.jpg690397021f93c7ed5252d5d41d64ad24.jpg68d0388c70e7086e01c05d0a43107a4a.jpg'),
(27, 'images/8919cb4e8edc494d1747d2d79b9b8931.jpg5d9f12714ad1bcaabd99f64fd2de6ec8.jpg690397021f93c7ed5252d5d41d64ad24.jpg68d0388c70e7086e01c05d0a43107a4a.jpg48d75141f054b6b6b05ec072037d4e37.jpg'),
(28, 'images/0dd36c9d37d0e56fa1916a3be59ac689.png'),
(28, 'images/0dd36c9d37d0e56fa1916a3be59ac689.png154369be2cc2b47959df2de1886a26a9.jpg'),
(28, 'images/0dd36c9d37d0e56fa1916a3be59ac689.png154369be2cc2b47959df2de1886a26a9.jpgbcb0974dbac373226c57365d6385b564.jpg'),
(28, 'images/0dd36c9d37d0e56fa1916a3be59ac689.png154369be2cc2b47959df2de1886a26a9.jpgbcb0974dbac373226c57365d6385b564.jpg347d54defd3a42fa6017e405c06e0cbf.jpg'),
(28, 'images/0dd36c9d37d0e56fa1916a3be59ac689.png154369be2cc2b47959df2de1886a26a9.jpgbcb0974dbac373226c57365d6385b564.jpg347d54defd3a42fa6017e405c06e0cbf.jpg32555ebc8679321b4c23e9c13196850e.jpg'),
(26, 'images/5ca8a79d5fd15870f3f4dc52e5782893.jpg'),
(26, 'images/images (1).jpg'),
(26, 'images/images (2).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(20) NOT NULL,
  `title` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL,
  `content` text COLLATE utf8_general_mysql500_ci NOT NULL,
  `date` varchar(20) COLLATE utf8_general_mysql500_ci NOT NULL,
  `image` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_mysql500_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `date`, `image`) VALUES
(35, 'رحلة نصف السنه الغردقه بـ650 جنيه', 'الاقامه بفندق سي جل 4 نجوم بلاس بسعر 650 جنيه للفرد فى الغردفه المزدوجه او الثلاثيه لمدة 4 ايام و 3 ليالى للمزيد من التفاصيل فى قسم ( المعسكرات والرحلات والزيارات الترفيهية )', '29 يناير 2016', '../images/aac425c26fa1a5d10da0b3bc80b95c32.jpg'),
(36, 'رحلة نصف السنه الاقصر واسوان بـ800 جنيه', 'الاقامه بمركب 5 نجوم \r\n\r\nبسعر 800 جنيه للفرد فى الغردفه المزدوجه او الثلاثيه\r\n\r\nلمدة 4 ايام و 3 ليالى\r\nللمزيد من التفاصيل فى قسم ( المعسكرات والرحلات والزيارات الترفيهية )', '9 فبراير 2016', '../images/e2382b5b754dccdd2ca2ecc8c8fd2672.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(20) NOT NULL,
  `username` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL,
  `password` varchar(200) COLLATE utf8_general_mysql500_ci NOT NULL,
  `activities` int(20) NOT NULL,
  `news` int(20) NOT NULL,
  `root` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_mysql500_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `activities`, `news`, `root`) VALUES
(1, 'mostafa elbanna', '827ccb0eea8a706c4c34a16891f84e7b', 1, 1, 1),
(12, 'mona', 'bcb41ccdc4363c6848a1d760f26c28a0', 1, 1, 0),
(13, 'basem', '202cb962ac59075b964b07152d234b70', 1, 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`activities_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `activities_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;
--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
