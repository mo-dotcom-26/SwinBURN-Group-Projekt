-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost
-- Thời gian đã tạo: Th12 05, 2026 lúc 06:15 AM
-- Phiên bản máy phục vụ: 10.11.19-MariaDB
-- Phiên bản PHP: 8.3.37

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `swinburn_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `about`
--

CREATE TABLE `about` (
  `member_id` int(11) NOT NULL,
  `member_name` varchar(100) NOT NULL,
  `project1_contribution` text NOT NULL,
  `project2_contribution` text NOT NULL,
  `quote_original` text NOT NULL,
  `quote_translation` text NOT NULL,
  `quote_language` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `about`
--

INSERT INTO `about` (`member_id`, `member_name`, `project1_contribution`, `project2_contribution`, `quote_original`, `quote_translation`, `quote_language`) VALUES
(1, 'Nguyễn Nguyên Thùy Trâm', 'Developed the Jobs page, including job descriptions and required HTML content', 'Converted the Jobs page to PHP and retrieved job information from the jobs database table.', 'Học tập là hành trình, không phải đích đến.', 'Learning is a journey, not a destination.', 'vi'),
(2, 'Nguyễn Thanh Tuấn', 'Developed the website stylesheet and created the shared visual design for all pages.', 'Updated and maintained the shared CSS stylesheet for the dynamic PHP website.', 'Thiết kế tốt bắt đầu từ sự thấu hiểu người dùng.', 'Good design begins with understanding users.', 'vi'),
(3, 'Nguyễn Nhật Nam', 'Developed the Apply page and implemented the job application form, provided support', 'Converted the application form to PHP, implemented server-side validation', 'Mỗi dòng code là một bước tiến nhỏ.', 'Every line of code is a small step forward.', 'vi'),
(4, 'Nguyễn Duy Mạnh', 'Developed the About page, including team information, member quotes, and accessibility improvements.', 'Created the swinburne database, inserted member contribution records, and developed about.php to dynamically retrieve and display member information from MySQL.', 'Làm việc nhóm giúp chúng ta học nhanh hơn.', 'Teamwork helps us learn faster.', 'vi'),
(5, 'Moritz Campioni', 'Developed the Home page, including the company introduction and main navigation structure.', 'Converted the Home page to PHP and integrated shared navigation components across the website.', 'Zusammenarbeit macht aus einzelnen Ideen starke Ergebnisse.', 'Collaboration turns individual ideas into strong solutions.', 'de');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `eoi`
--

CREATE TABLE `eoi` (
  `EOInumber` int(10) UNSIGNED NOT NULL,
  `job_reference` char(5) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('female','male','other','prefer-not-to-say') NOT NULL,
  `country` enum('Vietnam','Australia') NOT NULL,
  `street_address` varchar(40) NOT NULL,
  `suburb` varchar(40) NOT NULL,
  `state` varchar(20) NOT NULL,
  `postcode` varchar(5) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `skills` set('html-css','javascript','ux-ui-design','accessibility','sql','seo','product-listings','analytics') NOT NULL,
  `other_skills` text DEFAULT NULL,
  `status` enum('New','Current','Final') NOT NULL DEFAULT 'New',
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `eoi`
--

INSERT INTO `eoi` (`EOInumber`, `job_reference`, `first_name`, `last_name`, `date_of_birth`, `gender`, `country`, `street_address`, `suburb`, `state`, `postcode`, `email`, `phone`, `skills`, `other_skills`, `status`, `submitted_at`) VALUES
(1, 'MKT01', 'Lan Anh', 'Nguyễn', '2000-01-15', 'female', 'Vietnam', '12 Nguyen Hue', 'District 1', 'TP Ho Chi Minh', '70000', 'lan.anh@example.com', '0901234567', 'html-css,accessibility,sql', 'Comfortable with Git and Jira.', 'New', '2026-12-04 03:06:05'),
(2, 'SEC02', 'Emma', 'Wilson', '1999-11-21', 'female', 'Australia', '45 Collins St', 'Melbourne', 'VIC', '3000', 'emma@example.com', '0412345678', 'html-css,javascript,ux-ui-design', '', 'Current', '2026-12-04 03:06:05'),
(4, 'MKT01', 'T', 'N', '1990-04-23', 'prefer-not-to-say', 'Vietnam', 'HCM', 'HCM', 'TP Ho Chi Minh', '52827', 'name@gg.com', '0956629267', 'html-css', 'i like dogs', 'New', '2026-12-04 04:48:18'),
(5, 'MKT01', 'T', 'N', '1990-04-23', 'prefer-not-to-say', 'Vietnam', 'HCM', 'HCM', 'TP Ho Chi Minh', '52827', 'name@gg.com', '0956629267', 'html-css', 'i like dogs', 'New', '2026-12-04 04:55:32');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `featured_bundles`
--

CREATE TABLE `featured_bundles` (
  `bundle_id` int(11) NOT NULL,
  `category` varchar(100) NOT NULL,
  `bundle_name` varchar(120) NOT NULL,
  `items_included` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `featured_bundles`
--

INSERT INTO `featured_bundles` (`bundle_id`, `category`, `bundle_name`, `items_included`, `price`, `display_order`) VALUES
(1, 'Study Essentials', 'Starter Pack', 'Sleek Notebook, Pen Set', 15.00, 1),
(2, 'Study Essentials', 'Focus Kit', 'Study Earbuds, Notebook', 45.00, 2),
(3, 'Tech Gear', 'Library Pro Bundle', 'Noise-Cancelling Earbuds, Portable Charger', 85.00, 3),
(4, 'Creative Workflow', 'Beginner Artist', '100pg Sketch Book, Customizable Pencil Set', 20.00, 4),
(5, 'Creative Workflow', 'Aspiring Painter', 'Easel, Quality Oil Paints, 3 Brush Combo', 89.00, 5),
(6, 'Creative Workflow', 'Crafty Kit', 'Hot Glue Gun (glue included), Modeling Figurine, Box Cutter + Attachments', 55.00, 6),
(7, 'Exam Prep', 'All-Nighter Cram Pack', 'Highlighters, Index Cards, Desk Lamp, Reusable Coffee Tumbler, Earplugs', 38.00, 7),
(8, 'Coding & Lab', 'STEM Bench Kit', 'Breadboard, Jumper Wires, Digital Multimeter', 64.00, 8),
(9, 'Desk Ergonomics', 'Posture & Grip Set', 'Wrist Rest, Ergonomic Stylus, Laptop Stand, Cable Clips', 72.00, 9);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `jobs`
--

CREATE TABLE `jobs` (
  `job_reference` varchar(5) NOT NULL,
  `title` varchar(60) NOT NULL,
  `quote_text` text DEFAULT NULL,
  `quote_author` varchar(1000) DEFAULT NULL,
  `about_role` text NOT NULL,
  `duties` text NOT NULL,
  `success` text NOT NULL,
  `requirements` text NOT NULL,
  `benefits_title` varchar(60) NOT NULL,
  `benefits` text NOT NULL,
  `posted_date` date NOT NULL,
  `closing_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `jobs`
--

INSERT INTO `jobs` (`job_reference`, `title`, `quote_text`, `quote_author`, `about_role`, `duties`, `success`, `requirements`, `benefits_title`, `benefits`, `posted_date`, `closing_date`) VALUES
('MKT01', 'Marketing Generalist', 'A generalist understands that tactics without strategy is the noise before defeat, but strategy without execution is just a daydream. Our job is to bridge the gap between business reality and creative magic.', 'Mark Ritson, a marketing professor, consultant, and columnist', 'We are hiring a Marketing Generalist to own our day-to-day marketing execution and help shape our strategy, working with Sales and IT so that what we promote matches what we can deliver. You will report to the Marketing Manager, with a dotted line to Sales and the UX / Technical team.', 'Plan and run campaigns across email, content, social, and events against agreed targets\nTurn product and technical information from IT into clear messaging for customers\nWork with UX and engineering to turn new site features, redesigned product pages, and improved application workflows into clear customer-facing messaging\nUse customer behavior data (conversion rates, drop-off points, search terms) to suggest improvements to product listings and key user journeys\nPartner with Sales on lead quality, handoff, and feedback on what is converting\nRun A/B tests with the UX team and report what the results mean for marketing\nTrack performance in Google Analytics and our CRM, and report monthly on conversion rate, customer acquisition cost, and repeat purchase rate\nCheck campaigns against relevant requirements before launch, including consumer protection, advertising standards, and data privacy\nSupport the response to public-facing problems (outages, listing errors, customer complaints) by following our escalation plan, owned by the Marketing Manager', 'First 30 days: you understand our customers, platform, product catalog, and current channels\nFirst 90 days: you own a specific campaign or channel and reach its agreed target\nFirst 12 months: a concrete outcome such as a repeatable acquisition process or improved conversion on key product categories', 'A balance of creative skills (copy, campaigns) and analytical skills (analytics, testing, reporting)\nAbility to explain technical and UX topics in plain language to customers and colleagues\nClear, organized communication when handling several projects across teams\nInterest in how users move through a website, from discovering a product to completing an application or purchase\nRespect for working with a diverse team and across departments', 'What we offer', 'Salary: AUD 75,000 – 90,000 per year, paid monthly\nAnnual performance bonus of up to 5% for meeting agreed conversion targets\nHealth insurance, 20 days paid leave, flexible standard working hours, and an annual learning budget of AUD 1,500\nGrowth path toward Senior Marketing Specialist or Marketing Manager, based on performance and role scope', '2026-10-28', '2026-11-30'),
('SAL03', 'Sales Specialist', NULL, NULL, 'As our Sales Specialist, you will drive revenue growth by finding and winning new business, building lasting relationships with clients, and explaining clearly how our platform helps them sell. You will work closely with Marketing and the Technical/UX team so that what you promise clients matches what the platform delivers. You will report to the Sales Manager, with a dotted line to Marketing and the UX / Technical team.', 'Find and qualify new opportunities through inbound leads from Marketing, outreach, referrals, and events\nRun the sales process from first contact to signed deal, and keep records in our CRM\nPresent the platform\'s value to clients, including product listing tools, storefront features, and application and onboarding workflows\nBuild and maintain relationships with existing clients, and spot opportunities to expand their use of the platform\nAnalyze market trends and client needs to adjust your approach and suggest sales strategies\nShare client feedback with Marketing and the Technical/UX team, so that common requests and onboarding problems reach the people who can fix them\nForecast your pipeline and report monthly on new accounts, revenue, conversion rate, and pipeline value', 'First 30 days: you know our platform, pricing, and ideal client profile, and have shadowed client calls and demos\nFirst 90 days: you are running your own pipeline and have reached the agreed number of qualified opportunities\nFirst 12 months: you are meeting your agreed annual quota and own a client segment or territory', 'Years in sales, account management, or a similar client-facing role (e-commerce or SaaS experience is a plus)\nStrong foundation in sales techniques, including prospecting, negotiation, and closing\nAbility to explain a technical product and its value in plain language\nComfort with data: reading market and pipeline numbers and acting on them\nClear, organized communication when managing several clients and deadlines\nRespect for working across teams and with clients from diverse backgrounds', 'What we offer', 'Base salary: AUD 70,000 – 85,000 per year, paid monthly\nCommission of 5% on new revenue each quarter, uncapped, paid with the following quarter\'s first pay\nQuarterly bonus of AUD 2,000 for exceeding 120% of quota\nHealth insurance, 20 days paid leave, standard working hours, a phone allowance of AUD 50 per month, and sales coaching\nGrowth path toward Senior Sales Specialist, Account Manager, or Sales Team Lead, based on performance and role scope', '2026-10-28', '2026-11-30'),
('SEC02', 'Security Engineer', NULL, NULL, 'As our Security Engineer, you will design, implement, and maintain the security controls that protect our platform, networks, and customer data. You will work closely with engineering, UX, and IT so that new features ship securely and vulnerabilities are fixed quickly. You will report to the Head of Security, with a dotted line to Engineering, the UX / Technical team, and IT', 'Design and maintain security controls for our systems and networks, including firewalls, network segmentation, and encryption of data in transit and at rest\nReview new features, product listing changes, and online application workflows with engineering and UX before release, and flag risks early\nRun regular security assessments, including vulnerability scans, penetration tests, and code and configuration reviews, and track findings through to remediation\nMonitor network and application traffic for suspicious activity using our SIEM, IDS/IPS, and WAF tooling, and tune alerts to reduce noise\nProtect customer accounts and checkout flows against threats such as credential stuffing, account takeover, and bot abuse\nLead the technical response to security incidents following our incident response plan, then write up what happened and what will change\nWrite and maintain security policies and procedures, and help the team follow them in practice\nKeep our controls aligned with relevant requirements, such as PCI DSS, privacy laws, and industry standards\nOn-call arrangements, if any, will be confirmed in writing before an offer is made', 'What success looks like:\nFirst 30 days: you understand our architecture, data flows, and current security tooling, and have reviewed open vulnerabilities\nFirst 90 days: you own vulnerability management and alert triage, and reduce the average time to remediate critical findings against the agreed target\nFirst 12 months: a concrete outcome such as a repeatable security review built into the release process and a tested incident response plan', 'What we are looking for:\nYears of experience in security engineering, or a bachelor\'s degree in computer science, information technology, or a related field combined with strong hands-on projects\nSolid knowledge of network security, encryption, firewalls, and intrusion detection and prevention systems\nExperience with vulnerability management and security incident response\nAbility to explain risk in plain language to non-security colleagues and help them make good decisions\nClear, organized communication when handling several priorities under pressure\nNice to have: certifications such as CISSP, CISM, or CEH, and experience securing e-commerce or web applications', 'What we offer:', 'Salary: AUD 110,000 – 140,000 per year, paid monthly\nOn-call allowance of AUD 500 per rostered week, plus time off in lieu after major incidents\nHealth insurance, 20 days paid leave, standard working hours, an annual certification budget of AUD 3,000, and a company laptop\nGrowth path toward Senior Security Engineer or Security Lead, based on performance and role scope', '2026-10-28', '2026-11-30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(30) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$ckS0kTCOEDQSy7prmNEWSeq0.C4E/cnaTfQ0z.r5bHbGiQ5x.upAy', '2026-12-04 12:13:16');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `about`
--
ALTER TABLE `about`
  ADD PRIMARY KEY (`member_id`);

--
-- Chỉ mục cho bảng `eoi`
--
ALTER TABLE `eoi`
  ADD PRIMARY KEY (`EOInumber`),
  ADD KEY `idx_eoi_job` (`job_reference`),
  ADD KEY `idx_eoi_name` (`last_name`,`first_name`),
  ADD KEY `idx_eoi_status` (`status`);

--
-- Chỉ mục cho bảng `featured_bundles`
--
ALTER TABLE `featured_bundles`
  ADD PRIMARY KEY (`bundle_id`);

--
-- Chỉ mục cho bảng `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`job_reference`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `uq_users_username` (`username`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `about`
--
ALTER TABLE `about`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `eoi`
--
ALTER TABLE `eoi`
  MODIFY `EOInumber` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `featured_bundles`
--
ALTER TABLE `featured_bundles`
  MODIFY `bundle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
