-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 23, 2025 at 07:57 AM
-- Server version: 10.1.38-MariaDB
-- PHP Version: 7.1.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lawhilldb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tbl`
--

CREATE TABLE `admin_tbl` (
  `id` int(11) NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `mobile` int(12) NOT NULL,
  `address` varchar(20) NOT NULL,
  `adminprofileimage` blob NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_tbl`
--

INSERT INTO `admin_tbl` (`id`, `fullname`, `email`, `mobile`, `address`, `adminprofileimage`, `password`) VALUES
(2, 'Fakhii Juma Mcheketa', 'lawhill24@gmail.com', 715435712, 'Buza Kanisani', 0x36366263613361643663653039362e37343233353430322e706e67, 'b827d91222843c30a12aada6c5339728');

-- --------------------------------------------------------

--
-- Table structure for table `article_tbl`
--

CREATE TABLE `article_tbl` (
  `id` int(11) NOT NULL,
  `article_name` varchar(255) NOT NULL,
  `article_desc` text NOT NULL,
  `article_publisher` varchar(255) NOT NULL,
  `article_declimer` text NOT NULL,
  `article_img` blob NOT NULL,
  `article_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `article_tbl`
--

INSERT INTO `article_tbl` (`id`, `article_name`, `article_desc`, `article_publisher`, `article_declimer`, `article_img`, `article_date`) VALUES
(18, 'Change of Names After Registration of Birth in Tanzania.', 'Introduction\r\nSimilar to other jurisdictions, it is mandatory to register an event of birth of a living child in Tanzania.\r\nAccording to the Births and Deaths Registration Act, the duty of registering a child by providing the\r\nparticulars to the authority is vested upon a father or/and mother of the newly born child, or in\r\ncircumstances where the father or mother fails to do so, an occupier of a building where an event of birth\r\nhas occurred or any other person who was present at the time the birth was occurring and/or had\r\nknowledge that such child in born is duty bound to provide the particulars to the Authorities for\r\nregistration.\r\n\r\nWhen should an event of birth be registered\r\nAny event of birth in Tanzania has to be registered within three months after the birth of a child. And\r\nwhen the period lapses, a childbirth will be registered by the district-registrar upon his satisfaction as to\r\nthe correctness of particulars presented for registration, and payment of the prescribed fee- subject to\r\napproval by the Administrator- General (formerly registrar-general) at the Registration, Insolvency and\r\nTrusteeship Agency (RITA).\r\n\r\nChange of name of a child after registration\r\nIt is allowed to change a name of a child in Tanzania. Before September 2019, it was a requirement of the\r\nlaw that when a child is born in Tanzania and that child is not given the name or the name given is altered,\r\nthe parent or guardian may, within two years of registration and on payment of the required fee register\r\nthe name given or the new name of a child. But recent amendment of the law through Written Laws\r\n(Miscellaneous Amendments) (No.4) Act, 2019 has extended the time for registration of a name of the\r\nchild or the new name after a change of name to eighteen years.\r\nTherefore, it is now the position of the law that, when a birth of a child is registered without a name\r\nand/or the parent or guardian wants to change the name of a child, it may be done any time before such\r\nchild attains the age of eighteen years.\r\n\r\nThe possibility of changing the name by an adult (above the age of eighteen years) in Tanzania\r\nThe Registration of Documents Act in Tanzania recognises adoption of new names by an individual\r\nthrough preparing and registering a legal document known as â€˜Deed poll for change of nameâ€™. However,\r\nthe Deed Poll does not result to change of the names in the Birth certificates, academic certificates or\r\nother credentials. One will be required to submit his/her certificates with the initial names together with\r\nthe Deed Poll at all times when he is required to submit such documents or particulars.', 'Godfrey Mwashuramo', 'This article is not intended to provide legal advice but to provide general information on the matter covered in the Article. The article does not constitute and is not to be relied upon as legal advice. LAWHILL shall not be responsible for any loss in the event this Article is relied upon without seeking our professional advice first.', 0x6173736574732f696d616765732f61727469636c655f696d672f4c617748696c6c2e706e67, '2024-09-27 07:47:57');

-- --------------------------------------------------------

--
-- Table structure for table `careers_tbl`
--

CREATE TABLE `careers_tbl` (
  `id` int(11) NOT NULL,
  `career_title` text NOT NULL,
  `career_location` text NOT NULL,
  `career_post` text NOT NULL,
  `career_type` varchar(20) NOT NULL,
  `career_desc` text NOT NULL,
  `career_file` varchar(255) NOT NULL,
  `career_expire` text NOT NULL,
  `career_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `careers_tbl`
--

INSERT INTO `careers_tbl` (`id`, `career_title`, `career_location`, `career_post`, `career_type`, `career_desc`, `career_file`, `career_expire`, `career_date`) VALUES
(3, 'Legal Officer', 'Dodoma', 'Fulltime', '1', 'Dealing with all users for the application of the people', 'assets/images/career_data/Interviewin Guide.pdf', '', '0000-00-00 00:00:00'),
(4, 'Accountant', 'Dar Es Salaam', 'Internship', '2', 'Preparing Payroll of all employments', 'assets/images/career_data/Accountant.pdf', '', '2024-08-27 10:10:41'),
(6, 'Cleaner', 'Dar Es Salaam', 'Fulltime', '5', 'Making all office to be in good environment', 'assets/images/career_data/MOTOR INSURANCE PROPOSAL FORM (FOR HIRE _ REWARD).pdf', '', '2024-08-27 10:13:23'),
(7, 'Guard', 'Dar Es Salaam', 'Fulltime', '1', 'Secure all properties of the company', 'assets/images/career_data/Mitch and More Capital Limited .pdf', '2024-09-12', '2024-08-27 12:48:04');

-- --------------------------------------------------------

--
-- Table structure for table `events_tbl`
--

CREATE TABLE `events_tbl` (
  `id` int(11) NOT NULL,
  `event_title` text NOT NULL,
  `event_details` text NOT NULL,
  `category` varchar(200) NOT NULL,
  `event_img` blob NOT NULL,
  `event_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `events_tbl`
--

INSERT INTO `events_tbl` (`id`, `event_title`, `event_details`, `category`, `event_img`, `event_date`) VALUES
(13, 'ZUMBA DAY.', 'Relax and have play on Zumba saturday with LAWHILL team. A team that masters the art of play hard work harder will guarantee the best results. LAWHILL team earlier having a relaxed ZUMBA Sarturday after a hectic week because we highly believe employees should relax and have play days once in a while to bring the team together and build mental relaxation ðŸ§˜â€â™€ï¸', 'Event', 0x6173736574732f696d616765732f6576656e74735f696d672f312e6a7067, '2024-09-27 06:43:28'),
(14, 'IN-HOUSE PRESENTATION', 'LAWHILL Friday Presentation on Aviation Law in Tanzania. While traced on Background of Aviation Law in Tanzania reference was made to the Chicago Convention of 1944, also we looked at the financing arrangements on purchasing the Aircrafts, Registration of the Aircraft and the Freedom of the Air.', 'News', 0x6173736574732f696d616765732f6576656e74735f696d672f61312e6a706567, '2024-09-27 06:55:34'),
(15, 'NETWORKING AND STRATEGIC EVENT', 'On the 20th July 2024 on a Saturday ,our Corporate Affairs Manager attended the Networking and strategic event hosted by the Connectors Club Tz at Julius Nyerere Convention Center on behalf of the firm.', 'Event', 0x6173736574732f696d616765732f6576656e74735f696d672f612e6a706567, '2024-09-27 06:55:47'),
(16, 'Tanzania Investment Center (TIC) EVENT', 'On 25th July 2024, the LAWHILL team had the honor of attending a remarkable conference that brought together local investors across Tanzania to discuss the current improvements in investment sector brought about by the new Tanzania Investment Act no. 38 of 2022 and its regulations. ðŸ¤âœ¨', 'Event', 0x6173736574732f696d616765732f6576656e74735f696d672f61612e6a706567, '2024-09-27 06:57:36'),
(17, '70th Annual General Meeting', 'Our legal team recently participated in the 70th Annual General Meeting of the Tanganyika Law Society (TLS) in the vibrant city of Dodoma whose guest of Honour was Dr. Samia Suluhu Hasan who was represented by the esteemed Dr. Doto Biteko, the Deputy Prime Minister and Minister of Energy.', 'Event', 0x6173736574732f696d616765732f6576656e74735f696d672f61302e706e67, '2024-09-27 07:00:58'),
(18, '70th PARTY', 'The 1970s on their way to relax and dance to the 2000s song ðŸ˜ŽðŸ˜‚', 'News', 0x6173736574732f696d616765732f6576656e74735f696d672f61332e6a7067, '2024-09-27 07:05:32'),
(19, 'BAGAMOYO OFFICE DAY OUT', 'LAWHILL team retreat for relaxing and having fun to clear our mindset.', 'News', 0x6173736574732f696d616765732f6576656e74735f696d672f616161612e6a7067, '2024-09-27 07:08:48'),
(20, 'CONSTRUCTION LAW CONFERENCE', 'Construction Law Conference and FIDIC Conditions of Contract Workshop.', 'Event', 0x6173736574732f696d616765732f6576656e74735f696d672f61616161612e6a706567, '2024-09-27 07:10:55'),
(21, 'Join us in Celebrating Our Achievement.', 'We are thrilled to announce that LAWHILL has been ranked in Chambers and Partners for General Business Law in 2024 along with our Principal Partner, Dr. Erasmo Nyika, earning an individual ranking as a Lawyer in General Business Law.', 'News', 0x6173736574732f696d616765732f6576656e74735f696d672f342e6a7067, '2024-09-27 07:28:03');

-- --------------------------------------------------------

--
-- Table structure for table `news_tbl`
--

CREATE TABLE `news_tbl` (
  `id` int(11) NOT NULL,
  `news_title` text NOT NULL,
  `news_details` text NOT NULL,
  `news_img_one` blob NOT NULL,
  `news_date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `news_tbl`
--

INSERT INTO `news_tbl` (`id`, `news_title`, `news_details`, `news_img_one`, `news_date`) VALUES
(10, 'Join us in Celebrating Our Achievement', 'We are thrilled to announce that LAWHILL has been ranked in Chambers and Partners for General Business Law in 2024 along with our Principal Partner, Dr. Erasmo Nyika, earning an individual ranking as a Lawyer in General Business Law.', 0x6173736574732f696d616765732f6e6577735f696d672f342e6a7067, '2024-09-27 07:27:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_tbl`
--
ALTER TABLE `admin_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article_tbl`
--
ALTER TABLE `article_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `careers_tbl`
--
ALTER TABLE `careers_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `events_tbl`
--
ALTER TABLE `events_tbl`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `news_tbl`
--
ALTER TABLE `news_tbl`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_tbl`
--
ALTER TABLE `admin_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `article_tbl`
--
ALTER TABLE `article_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `careers_tbl`
--
ALTER TABLE `careers_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `events_tbl`
--
ALTER TABLE `events_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `news_tbl`
--
ALTER TABLE `news_tbl`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
