-- phpMyAdmin SQL Dump
-- version 5.1.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2026 at 06:17 PM
-- Server version: 5.7.24
-- PHP Version: 8.3.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bestcart_accounts`
--

-- --------------------------------------------------------

--
-- Table structure for table `countries`
--

CREATE TABLE `countries` (
  `country_id` int(10) UNSIGNED NOT NULL,
  `country_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `iso2` char(2) COLLATE utf8mb4_unicode_ci NOT NULL,
  `calling_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `countries`
--

INSERT INTO `countries` (`country_id`, `country_name`, `iso2`, `calling_code`) VALUES
(1, 'Afghanistan', 'AF', '+93'),
(2, 'Albania', 'AL', '+355'),
(3, 'Algeria', 'DZ', '+213'),
(4, 'Andorra', 'AD', '+376'),
(5, 'Angola', 'AO', '+244'),
(6, 'Antigua and Barbuda', 'AG', '+1 268'),
(7, 'Argentina', 'AR', '+54'),
(8, 'Armenia', 'AM', '+374'),
(9, 'Australia', 'AU', '+61'),
(10, 'Austria', 'AT', '+43'),
(11, 'Azerbaijan', 'AZ', '+994'),
(12, 'Bahamas', 'BS', '+1 242'),
(13, 'Bahrain', 'BH', '+973'),
(14, 'Bangladesh', 'BD', '+880'),
(15, 'Barbados', 'BB', '+1 246'),
(16, 'Belarus', 'BY', '+375'),
(17, 'Belgium', 'BE', '+32'),
(18, 'Belize', 'BZ', '+501'),
(19, 'Benin', 'BJ', '+229'),
(20, 'Bhutan', 'BT', '+975'),
(21, 'Bolivia', 'BO', '+591'),
(22, 'Bosnia and Herzegovina', 'BA', '+387'),
(23, 'Botswana', 'BW', '+267'),
(24, 'Brazil', 'BR', '+55'),
(25, 'Brunei', 'BN', '+673'),
(26, 'Bulgaria', 'BG', '+359'),
(27, 'Burkina Faso', 'BF', '+226'),
(28, 'Burundi', 'BI', '+257'),
(29, 'Cambodia', 'KH', '+855'),
(30, 'Cameroon', 'CM', '+237'),
(31, 'Canada', 'CA', '+1'),
(32, 'Cape Verde', 'CV', '+238'),
(33, 'Central African Republic', 'CF', '+236'),
(34, 'Chad', 'TD', '+235'),
(35, 'Chile', 'CL', '+56'),
(36, 'China', 'CN', '+86'),
(37, 'Colombia', 'CO', '+57'),
(38, 'Comoros', 'KM', '+269'),
(39, 'Costa Rica', 'CR', '+506'),
(40, 'Croatia', 'HR', '+385'),
(41, 'Cuba', 'CU', '+53'),
(42, 'Cyprus', 'CY', '+357'),
(43, 'Czech Republic', 'CZ', '+420'),
(44, 'Democratic Republic of the Congo', 'CD', '+243'),
(45, 'Denmark', 'DK', '+45'),
(46, 'Djibouti', 'DJ', '+253'),
(47, 'Dominica', 'DM', '+1 767'),
(48, 'Dominican Republic', 'DO', '+1 809'),
(49, 'Ecuador', 'EC', '+593'),
(50, 'Egypt', 'EG', '+20'),
(51, 'El Salvador', 'SV', '+503'),
(52, 'Equatorial Guinea', 'GQ', '+240'),
(53, 'Eritrea', 'ER', '+291'),
(54, 'Estonia', 'EE', '+372'),
(55, 'Eswatini', 'SZ', '+268'),
(56, 'Ethiopia', 'ET', '+251'),
(57, 'Fiji', 'FJ', '+679'),
(58, 'Finland', 'FI', '+358'),
(59, 'France', 'FR', '+33'),
(60, 'Gabon', 'GA', '+241'),
(61, 'Gambia', 'GM', '+220'),
(62, 'Georgia', 'GE', '+995'),
(63, 'Germany', 'DE', '+49'),
(64, 'Ghana', 'GH', '+233'),
(65, 'Greece', 'GR', '+30'),
(66, 'Grenada', 'GD', '+1 473'),
(67, 'Guatemala', 'GT', '+502'),
(68, 'Guinea', 'GN', '+224'),
(69, 'Guinea-Bissau', 'GW', '+245'),
(70, 'Guyana', 'GY', '+592'),
(71, 'Haiti', 'HT', '+509'),
(72, 'Honduras', 'HN', '+504'),
(73, 'Hungary', 'HU', '+36'),
(74, 'Iceland', 'IS', '+354'),
(75, 'India', 'IN', '+91'),
(76, 'Indonesia', 'ID', '+62'),
(77, 'Iran', 'IR', '+98'),
(78, 'Iraq', 'IQ', '+964'),
(79, 'Ireland', 'IE', '+353'),
(80, 'Israel', 'IL', '+972'),
(81, 'Italy', 'IT', '+39'),
(82, 'Ivory Coast', 'CI', '+225'),
(83, 'Jamaica', 'JM', '+1 876'),
(84, 'Japan', 'JP', '+81'),
(85, 'Jordan', 'JO', '+962'),
(86, 'Kazakhstan', 'KZ', '+7'),
(87, 'Kenya', 'KE', '+254'),
(88, 'Kiribati', 'KI', '+686'),
(89, 'Kuwait', 'KW', '+965'),
(90, 'Kyrgyzstan', 'KG', '+996'),
(91, 'Laos', 'LA', '+856'),
(92, 'Latvia', 'LV', '+371'),
(93, 'Lebanon', 'LB', '+961'),
(94, 'Lesotho', 'LS', '+266'),
(95, 'Liberia', 'LR', '+231'),
(96, 'Libya', 'LY', '+218'),
(97, 'Liechtenstein', 'LI', '+423'),
(98, 'Lithuania', 'LT', '+370'),
(99, 'Luxembourg', 'LU', '+352'),
(100, 'Madagascar', 'MG', '+261'),
(101, 'Malawi', 'MW', '+265'),
(102, 'Malaysia', 'MY', '+60'),
(103, 'Maldives', 'MV', '+960'),
(104, 'Mali', 'ML', '+223'),
(105, 'Malta', 'MT', '+356'),
(106, 'Marshall Islands', 'MH', '+692'),
(107, 'Mauritania', 'MR', '+222'),
(108, 'Mauritius', 'MU', '+230'),
(109, 'Mexico', 'MX', '+52'),
(110, 'Micronesia', 'FM', '+691'),
(111, 'Moldova', 'MD', '+373'),
(112, 'Monaco', 'MC', '+377'),
(113, 'Mongolia', 'MN', '+976'),
(114, 'Montenegro', 'ME', '+382'),
(115, 'Morocco', 'MA', '+212'),
(116, 'Mozambique', 'MZ', '+258'),
(117, 'Myanmar', 'MM', '+95'),
(118, 'Namibia', 'NA', '+264'),
(119, 'Nauru', 'NR', '+674'),
(120, 'Nepal', 'NP', '+977'),
(121, 'Netherlands', 'NL', '+31'),
(122, 'New Zealand', 'NZ', '+64'),
(123, 'Nicaragua', 'NI', '+505'),
(124, 'Niger', 'NE', '+227'),
(125, 'Nigeria', 'NG', '+234'),
(126, 'North Korea', 'KP', '+850'),
(127, 'North Macedonia', 'MK', '+389'),
(128, 'Norway', 'NO', '+47'),
(129, 'Oman', 'OM', '+968'),
(130, 'Pakistan', 'PK', '+92'),
(131, 'Palau', 'PW', '+680'),
(132, 'Palestine', 'PS', '+970'),
(133, 'Panama', 'PA', '+507'),
(134, 'Papua New Guinea', 'PG', '+675'),
(135, 'Paraguay', 'PY', '+595'),
(136, 'Peru', 'PE', '+51'),
(137, 'Philippines', 'PH', '+63'),
(138, 'Poland', 'PL', '+48'),
(139, 'Portugal', 'PT', '+351'),
(140, 'Qatar', 'QA', '+974'),
(141, 'Republic of the Congo', 'CG', '+242'),
(142, 'Romania', 'RO', '+40'),
(143, 'Russia', 'RU', '+7'),
(144, 'Rwanda', 'RW', '+250'),
(145, 'Saint Kitts and Nevis', 'KN', '+1 869'),
(146, 'Saint Lucia', 'LC', '+1 758'),
(147, 'Saint Vincent and the Grenadines', 'VC', '+1 784'),
(148, 'Samoa', 'WS', '+685'),
(149, 'San Marino', 'SM', '+378'),
(150, 'Sao Tome and Principe', 'ST', '+239'),
(151, 'Saudi Arabia', 'SA', '+966'),
(152, 'Senegal', 'SN', '+221'),
(153, 'Serbia', 'RS', '+381'),
(154, 'Seychelles', 'SC', '+248'),
(155, 'Sierra Leone', 'SL', '+232'),
(156, 'Singapore', 'SG', '+65'),
(157, 'Slovakia', 'SK', '+421'),
(158, 'Slovenia', 'SI', '+386'),
(159, 'Solomon Islands', 'SB', '+677'),
(160, 'Somalia', 'SO', '+252'),
(161, 'South Africa', 'ZA', '+27'),
(162, 'South Korea', 'KR', '+82'),
(163, 'South Sudan', 'SS', '+211'),
(164, 'Spain', 'ES', '+34'),
(165, 'Sri Lanka', 'LK', '+94'),
(166, 'Sudan', 'SD', '+249'),
(167, 'Suriname', 'SR', '+597'),
(168, 'Sweden', 'SE', '+46'),
(169, 'Switzerland', 'CH', '+41'),
(170, 'Syria', 'SY', '+963'),
(171, 'Taiwan', 'TW', '+886'),
(172, 'Tajikistan', 'TJ', '+992'),
(173, 'Tanzania', 'TZ', '+255'),
(174, 'Thailand', 'TH', '+66'),
(175, 'Timor-Leste', 'TL', '+670'),
(176, 'Togo', 'TG', '+228'),
(177, 'Tonga', 'TO', '+676'),
(178, 'Trinidad and Tobago', 'TT', '+1 868'),
(179, 'Tunisia', 'TN', '+216'),
(180, 'Turkey', 'TR', '+90'),
(181, 'Turkmenistan', 'TM', '+993'),
(182, 'Tuvalu', 'TV', '+688'),
(183, 'Uganda', 'UG', '+256'),
(184, 'Ukraine', 'UA', '+380'),
(185, 'United Arab Emirates', 'AE', '+971'),
(186, 'United Kingdom', 'GB', '+44'),
(187, 'United States', 'US', '+1'),
(188, 'Uruguay', 'UY', '+598'),
(189, 'Uzbekistan', 'UZ', '+998'),
(190, 'Vanuatu', 'VU', '+678'),
(191, 'Vatican City', 'VA', '+39'),
(192, 'Venezuela', 'VE', '+58'),
(193, 'Vietnam', 'VN', '+84'),
(194, 'Yemen', 'YE', '+967'),
(195, 'Zambia', 'ZM', '+260'),
(196, 'Zimbabwe', 'ZW', '+263');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `buyer_id` int(11) NOT NULL,
  `subtotal_amd` decimal(12,2) NOT NULL,
  `shipping_amd` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_amd` decimal(12,2) NOT NULL,
  `status` enum('pending_payment','paid','processing','shipped','delivered','cancelled','refunded') NOT NULL DEFAULT 'pending_payment',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `seller_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `quantity` int(10) UNSIGNED NOT NULL,
  `unit_price_amd` decimal(12,2) NOT NULL,
  `line_total_amd` decimal(12,2) NOT NULL,
  `commission_rate` decimal(5,2) NOT NULL DEFAULT '3.00',
  `commission_amd` decimal(12,2) NOT NULL,
  `seller_net_amd` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `provider` varchar(30) NOT NULL DEFAULT 'paynet',
  `provider_payment_id` varchar(255) DEFAULT NULL,
  `idempotency_key` varchar(255) NOT NULL,
  `amount_amd` decimal(12,2) NOT NULL,
  `status` enum('created','pending','succeeded','failed','cancelled','refunded') NOT NULL DEFAULT 'created',
  `checkout_url` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `paynet_webhook_deliveries`
--

CREATE TABLE `paynet_webhook_deliveries` (
  `id` int(11) NOT NULL,
  `delivery_id` varchar(100) NOT NULL,
  `event_type` varchar(100) NOT NULL,
  `order_id` varchar(100) DEFAULT NULL,
  `transaction_uuid` varchar(100) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT NULL,
  `amount` decimal(12,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `livemode` tinyint(1) NOT NULL DEFAULT '0',
  `received_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `processed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `paynet_webhook_events`
--

CREATE TABLE `paynet_webhook_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `delivery_id` varchar(255) NOT NULL,
  `event_type` varchar(100) NOT NULL,
  `provider_payment_id` varchar(255) DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `received_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `phone_types`
--

CREATE TABLE `phone_types` (
  `phone_type_id` int(10) UNSIGNED NOT NULL,
  `type_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phone_types`
--

INSERT INTO `phone_types` (`phone_type_id`, `type_code`, `type_name`, `description`) VALUES
(1, 'FIXED_LINE', 'Fixed Line', 'Traditional landline telephone number'),
(2, 'MOBILE', 'Mobile', 'Mobile telephone number'),
(3, 'FIXED_LINE_OR_MOBILE', 'Fixed Line or Mobile', 'Number that may be either fixed line or mobile'),
(4, 'TOLL_FREE', 'Toll-Free', 'Telephone number that can be called free of charge'),
(5, 'PREMIUM_RATE', 'Premium Rate', 'Telephone number with premium call charges'),
(6, 'SHARED_COST', 'Shared Cost', 'Telephone number with shared call charges'),
(7, 'VOIP', 'VoIP', 'Internet-based telephone number'),
(8, 'PERSONAL_NUMBER', 'Personal Number', 'Personal numbering service'),
(9, 'PAGER', 'Pager', 'Pager service number'),
(10, 'UAN', 'Universal Access Number', 'Universal access or company number'),
(11, 'VOICEMAIL', 'Voicemail', 'Voicemail access number'),
(12, 'UNKNOWN', 'Unknown', 'Number type cannot be determined');

-- --------------------------------------------------------

--
-- Table structure for table `seller_profiles`
--

CREATE TABLE `seller_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `seller_type` enum('individual','business') NOT NULL,
  `store_name` varchar(100) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `country` varchar(100) NOT NULL,
  `legal_form` enum('individual_entrepreneur','llc','other') DEFAULT NULL,
  `other_legal_entity` varchar(150) DEFAULT NULL,
  `legal_business_name` varchar(255) DEFAULT NULL,
  `registration_number` varchar(100) DEFAULT NULL,
  `registered_address` varchar(255) DEFAULT NULL,
  `verification_status` enum('pending','verified','rejected','more_information_required') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `seller_profiles`
--

INSERT INTO `seller_profiles` (`id`, `user_id`, `seller_type`, `store_name`, `first_name`, `last_name`, `phone`, `country`, `legal_form`, `other_legal_entity`, `legal_business_name`, `registration_number`, `registered_address`, `verification_status`, `created_at`) VALUES
(1, 12, 'business', 'BestCart', 'Gagik', 'Nikoghosyan', '093772959', 'Armenia', 'llc', NULL, 'BestCart Corporation', '093772959', 'gagikbccorp@bccorp.com', 'pending', '2026-11-29 16:59:18'),
(2, 13, 'business', 'BC Corporation', 'Gagik', 'Nikoghosyan', '', 'Armenia', 'individual_entrepreneur', NULL, 'BestCart Corporation', '093772959', 'gagikbccorp@bccorp.com', 'pending', '2026-11-29 17:02:19'),
(3, 27, 'business', 'BESTCART CORP', 'Gagik1', 'Nikoghosyan1', '+37465748492309284756', 'Armenia', 'other', 'GLLC', 'BestCart Corporation1', '1257800875 1', 'gagiktestcorporation@gmailgtestbc1.com', 'pending', '2026-12-01 16:01:01'),
(4, 28, 'business', 'Gagiktest5', 'Gagik', 'Nikoghosyan', '093772959', 'Armenia', 'llc', NULL, 'Gagiktest5 Corporation', '12578008756', 'gagikbccorp@bccorp4.com', 'pending', '2026-12-01 16:02:25'),
(5, 29, 'individual', 'BC Corporation', 'Gagik', 'Nikoghosyan', '+37465748492309284756', 'Armenia', NULL, NULL, NULL, NULL, NULL, 'pending', '2026-12-01 16:32:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','seller','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'GagikTestUser1', 'gagik.nikoghosyan@outlook.com', '$2y$10$iL4MFOY3gmBpoMuVe9mQ0uLne959r79CC7/scA1miFLW8zRB1rInS', 'user'),
(2, 'GagikTestUser2', 'nikoghosyangagik67@gmail.com', '$2y$10$PM5WTNH.5P9WCFEWI0oy0u2moYB5EFZUC7GY.Xuzf4LxdbSxDscM2', 'user'),
(3, 'GagikSellerTestUser1', 'hasnikoghosyan211@gmail.com', '$2y$10$vBg2127cQteOlCrTPOFDjuBDZQpmrCKqhWcim1qNG1XUIYDWuw65K', 'user'),
(4, 'GagikTestUser3', 'gagiknikoghosyan@gmail.com', '$2y$10$8dsoNJ0VRh5aNpAVmRsTK.m8ZSjaFS03UID6cW7dteUU58Cvm5EeO', 'user'),
(5, 'GagikTestUser4', 'gagiktest@gmail.com', '$2y$10$NFzT4Wda3O8D1Jv1xTvgR.7RM7xEPhijX5Ogf/bJbyhgiofuP2vHO', 'user'),
(6, 'GagikTestUser5', 'gagiktest1@gmail.com', '$2y$10$2RAl1l9jefI9bvX7ewhN2eTksZ5MdfF7FoopzR8ztw0UklQYiyHlG', 'user'),
(7, 'GagikUltraAdmin', 'gagikadmin@gmail.com', '$2y$10$5u3ih3OMeJW.APbDwT4wn..Ckx1apdKZRqMNWkOFz.dQ5OROvnoGi', 'admin'),
(10, 'GagikSellerTest1', 'gagiksellertest@gmail.com', '$2y$10$Dnzo5dkiUknAoaUyKGgxdekG8rKkfiSqJdbQ6.21PLPH8K76M447q', 'seller'),
(11, 'GagikSellerTestUser2', 'gagiksellertest2@gmail.com', '$2y$10$acizzeP7Ro/4WJXVir7y2.kIYFezndLuAs98.ZcQFUpf9ym8YSD2q', 'seller'),
(12, 'GagikSellerTest_Official', 'gagikcorp@gmail.com', '$2y$10$kpbXdahAKyfi7gClXCG4IOj3gDgdDoCNIVdh4JRYp6YSmpAIH6.Qi', 'seller'),
(13, 'GagikSellerOfficialTEST', 'gagikbccorp@bccorpofficial.com', '$2y$10$6ubaXgyKg/XUd2LVuGXlCe1sr1vVqEYGKsaRZtnWgPzCRyRPAhLTy', 'seller'),
(27, 'GagikSellerTest4', 'gagikcorporation@gmail.com', '$2y$10$0kOgNNnKh8RCJ./YT4B2Iu7gB3i2j/uGZ4pmBpZTJiN.Rx2hmJfKq', 'seller'),
(28, 'GagikSellerTest5', 'gagikseller@gmail.com', '$2y$10$YCn9O1iVokhTXkS/D.b7z...GTPc0ygZF.JnjtX98hjVAfHWHwsBC', 'seller'),
(29, 'GagikSellerTest6', 'gagiktestseller@gmail.com', '$2y$10$uHNeYgM/PnV.Z72/ThDE7OEVuOkMo73p.9MyqQac9hhjyUbj3OGE6', 'seller');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `countries`
--
ALTER TABLE `countries`
  ADD PRIMARY KEY (`country_id`),
  ADD UNIQUE KEY `uq_countries_country_name` (`country_name`),
  ADD UNIQUE KEY `uq_countries_iso2` (`iso2`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_number` (`order_number`),
  ADD KEY `fk_orders_buyer` (`buyer_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_seller` (`seller_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `idempotency_key` (`idempotency_key`),
  ADD UNIQUE KEY `provider_payment_id` (`provider_payment_id`),
  ADD KEY `fk_payments_order` (`order_id`);

--
-- Indexes for table `paynet_webhook_deliveries`
--
ALTER TABLE `paynet_webhook_deliveries`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `delivery_id` (`delivery_id`);

--
-- Indexes for table `paynet_webhook_events`
--
ALTER TABLE `paynet_webhook_events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `delivery_id` (`delivery_id`);

--
-- Indexes for table `phone_types`
--
ALTER TABLE `phone_types`
  ADD PRIMARY KEY (`phone_type_id`),
  ADD UNIQUE KEY `uq_phone_types_type_code` (`type_code`);

--
-- Indexes for table `seller_profiles`
--
ALTER TABLE `seller_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `countries`
--
ALTER TABLE `countries`
  MODIFY `country_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `paynet_webhook_deliveries`
--
ALTER TABLE `paynet_webhook_deliveries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `paynet_webhook_events`
--
ALTER TABLE `paynet_webhook_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `phone_types`
--
ALTER TABLE `phone_types`
  MODIFY `phone_type_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `seller_profiles`
--
ALTER TABLE `seller_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_buyer` FOREIGN KEY (`buyer_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_order_items_seller` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);

--
-- Constraints for table `seller_profiles`
--
ALTER TABLE `seller_profiles`
  ADD CONSTRAINT `fk_seller_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
