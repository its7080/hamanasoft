-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 03, 2025 at 09:32 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `innvasoft`
--

-- --------------------------------------------------------

--
-- Table structure for table `particulars`
--

CREATE TABLE `particulars` (
  `particulars_id` int(11) NOT NULL,
  `particulars_header_id` int(11) NOT NULL,
  `particulars_name` varchar(255) NOT NULL,
  `particulars_charges` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `particulars`
--

INSERT INTO `particulars` (`particulars_id`, `particulars_header_id`, `particulars_name`, `particulars_charges`) VALUES
(89, 1, 'Remote Support / Consultation', '₹500'),
(90, 1, 'On-Site Visit (Within Kolkata)', '₹800'),
(91, 2, 'Application / Driver Installation', '₹700'),
(92, 2, 'Virus Removal & Security Setup', '₹1,000'),
(93, 2, 'OS Re-installation (Without Data Backup)', '₹1,200'),
(94, 2, 'Fresh OS + Drivers + Basic Software (License Required)', '₹1,800'),
(95, 2, 'Preventive Maintenance (Min 10 PCs)', '₹300 / PC'),
(96, 3, 'LAN / WiFi Setup, Printer/File Sharing, RJ45, IP Config', '₹1,200'),
(97, 3, 'Routine Health Check (up to 10 PCs)', '₹1,000'),
(98, 3, 'Routine Health Check (10–25 PCs)', '₹2,500'),
(99, 3, 'Router / Switch Configuration', '₹2,000'),
(100, 3, 'Firewall & Security Appliance Setup', '₹6,000'),
(101, 4, 'Application / Driver Issue', '₹900'),
(102, 4, 'Virus Removal', '₹1,200'),
(103, 4, 'OS Re-installation', '₹1,500'),
(104, 4, 'Fresh OS + Drivers + Software (Std)', '₹2,000'),
(105, 4, 'OS Upgrade/Downgrade + Setup (Adv)', '₹2,800'),
(106, 5, 'Hardware Diagnosis (Pick & Drop)', '₹800'),
(107, 5, 'Preventive Maintenance (Overheating/Fan Clean)', '₹1,200'),
(108, 5, 'Basic Hardware Replacement (RAM, HDD, SSD, Battery)', '₹1,000'),
(109, 5, 'Motherboard / No Display / Major Issue (Min)', '₹4,500'),
(110, 6, 'Basic Server Issue / Application', '₹2,500'),
(111, 6, 'Linux / Unix Server Setup', '₹4,000'),
(112, 6, 'Windows Server + AD / Microsoft Setup (Licensed)', '₹8,000'),
(113, 6, 'Routine Health Check (Single Server)', '₹5,500'),
(114, 6, 'VMware / Hyper-V Virtualization Setup', '₹10,000'),
(115, 6, 'Database Server Setup (MySQL/Postgres/SQL Server)', '₹12,000'),
(116, 7, 'Monitor Check/Repair (LCD/LED)', '₹1,000'),
(117, 7, 'Printer (Inkjet / Deskjet)', '₹800'),
(118, 7, 'Printer (LaserJet / High-End)', '₹1,500'),
(119, 7, 'Multi-Function Printer Setup (Scan/Fax/Share)', '₹1,800'),
(120, 8, 'Mail Server Setup (up to 25 Users)', '₹12,000'),
(121, 8, 'Firewall Setup (Windows/Linux)', '₹15,000 – ₹20,000'),
(122, 8, 'VPN (Site-to-Site / Client-to-Server)', '₹8,000'),
(123, 8, 'Antivirus Server Setup (up to 25 Users)', '₹9,000'),
(124, 8, 'Endpoint Protection & DLP Setup', '₹15,000'),
(125, 9, 'Level 1 Engineer (1–2 yrs exp)', '₹1,000'),
(126, 9, 'Level 2 Engineer (3–5 yrs exp)', '₹1,500'),
(127, 9, 'Level 3 Engineer (6+ yrs exp)', '₹2,000'),
(128, 10, 'Desktop AMC (Non-Comprehensive)', '₹4,000 / PC'),
(129, 10, 'Laptop AMC (Non-Comprehensive)', '₹4,000 / Laptop'),
(130, 10, 'Network Support AMC (LAN/WiFi/Router)', '₹1,200 / Device'),
(131, 10, 'Software Support AMC (OS, Office, Outlook, Backup)', '₹1,200 / Device'),
(132, 10, 'Remote Desktop Support', '₹1,000 / Device'),
(133, 11, 'Basic Website (Static, 5 Pages)', '₹12,000'),
(134, 11, 'Dynamic Website with Admin Panel', '₹25,000'),
(135, 11, 'E-Commerce Website', '₹40,000'),
(136, 11, 'Corporate Website + Branding Pack', '₹60,000'),
(137, 12, 'Android App (Basic)', '₹30,000'),
(138, 12, 'iOS App (Basic)', '₹40,000'),
(139, 12, 'Cross Platform App (Flutter/React)', '₹50,000'),
(140, 12, 'Enterprise Mobility App', '₹1,00,000'),
(141, 13, 'Domain + Hosting (1 Year)', '₹5,000'),
(142, 13, 'VPS Hosting (Monthly)', '₹3,000'),
(143, 13, 'Cloud Server Setup (AWS/Azure/GCP)', '₹18,000'),
(144, 13, 'Backup & DRaaS (Monthly)', '₹6,000'),
(145, 14, 'Penetration Testing (Website/App)', '₹25,000'),
(146, 14, 'SOC / SIEM Setup', '₹60,000'),
(147, 14, 'Security Awareness Training', '₹8,000'),
(148, 14, '24/7 Security Monitoring', '₹35,000 / Month'),
(149, 15, 'On-Premise Backup Setup', '₹7,000'),
(150, 15, 'Cloud Backup Integration', '₹10,000'),
(151, 15, 'Data Recovery (Logical Issues)', '₹15,000'),
(152, 15, 'Data Migration (Server/Cloud)', '₹18,000'),
(153, 16, 'IT Audit & Roadmap Planning', '₹18,000'),
(154, 16, 'Employee IT Training (Per Day)', '₹8,000'),
(155, 16, 'Software Licensing Consultation', '₹5,000'),
(156, 17, 'ERP Setup (ODOO/ERPNext)', '₹70,000'),
(157, 17, 'CRM Deployment (Zoho/SuiteCRM)', '₹50,000'),
(158, 17, 'Custom Business Software Development', '₹1,00,000'),
(159, 18, 'AI Chatbot Setup', '₹40,000'),
(160, 18, 'Machine Learning Model (Custom)', '₹70,000'),
(161, 18, 'Process Automation (RPA)', '₹50,000'),
(162, 19, 'WooCommerce Store Setup', '₹30,000'),
(163, 19, 'Shopify Store Development', '₹35,000'),
(164, 19, 'Multi-Vendor Marketplace', '₹1,00,000'),
(165, 20, 'SEO Optimization (Monthly)', '₹12,000'),
(166, 20, 'Social Media Marketing (Monthly)', '₹18,000'),
(167, 20, 'Google Ads / PPC Campaign', '₹20,000'),
(168, 20, 'Complete Digital Marketing Pack', '₹50,000 / Month');

-- --------------------------------------------------------

--
-- Table structure for table `particulars_header`
--

CREATE TABLE `particulars_header` (
  `particulars_header_id` int(11) NOT NULL,
  `particulars_header_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `particulars_header`
--

INSERT INTO `particulars_header` (`particulars_header_id`, `particulars_header_name`) VALUES
(1, 'Visit Charges'),
(2, 'Desktop Call Charges'),
(3, 'Network Call Charges'),
(4, 'Laptop Call Charges'),
(5, 'Laptop Hardware Service'),
(6, 'Server Call Charges'),
(7, 'Monitor & Printer Repair'),
(8, 'Software & Security Support'),
(9, 'Resident Engineer'),
(10, 'Annual Maintenance Contract (AMC)'),
(11, 'Web Development & Design'),
(12, 'Mobile App Development'),
(13, 'Cloud & Hosting Services'),
(14, 'Cybersecurity Services'),
(15, 'Data & Backup Solutions'),
(16, 'IT Consultancy & Training'),
(17, 'ERP & Business Applications'),
(18, 'AI, ML & Automation'),
(19, 'E-Commerce Solutions'),
(20, 'Digital Marketing Services');

-- --------------------------------------------------------

--
-- Table structure for table `products_listing`
--

CREATE TABLE `products_listing` (
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_desc` text DEFAULT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products_listing`
--

INSERT INTO `products_listing` (`product_id`, `product_name`, `product_desc`, `product_price`, `product_img`) VALUES
(1, 'Business Website', 'A responsive website for small businesses.', 8000.00, 'uploads/business_website.jpg'),
(2, 'E-Commerce Platform', 'Full-featured online store with payment gateway.', 25000.00, 'uploads/ecommerce_platform.jpg'),
(3, 'Mobile App Development', 'Custom Android & iOS apps for your business.', 30000.00, 'uploads/mobile_app.jpg'),
(4, 'Web Hosting + Domain', '1 Year domain registration and secure hosting.', 3500.00, 'uploads/hosting_domain.jpg'),
(5, 'Annual Maintenance Contract', 'Comprehensive AMC package for IT support.', 12000.00, 'uploads/amc.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `particulars`
--
ALTER TABLE `particulars`
  ADD PRIMARY KEY (`particulars_id`),
  ADD KEY `particulars_header_id` (`particulars_header_id`);

--
-- Indexes for table `particulars_header`
--
ALTER TABLE `particulars_header`
  ADD PRIMARY KEY (`particulars_header_id`);

--
-- Indexes for table `products_listing`
--
ALTER TABLE `products_listing`
  ADD PRIMARY KEY (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `particulars`
--
ALTER TABLE `particulars`
  MODIFY `particulars_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=169;

--
-- AUTO_INCREMENT for table `particulars_header`
--
ALTER TABLE `particulars_header`
  MODIFY `particulars_header_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `products_listing`
--
ALTER TABLE `products_listing`
  MODIFY `product_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `particulars`
--
ALTER TABLE `particulars`
  ADD CONSTRAINT `particulars_ibfk_1` FOREIGN KEY (`particulars_header_id`) REFERENCES `particulars_header` (`particulars_header_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
