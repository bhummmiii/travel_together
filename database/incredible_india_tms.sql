-- ============================================================
-- Incredible India TMS — Full Database Schema + Seed Data
-- Compatible with MySQL 5.7+ / MariaDB 10.x
-- ============================================================

CREATE DATABASE IF NOT EXISTS `incredible_india_tms`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `incredible_india_tms`;

-- ─── Admin Table ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `UserName`      VARCHAR(100)    NOT NULL,
    `Name`          VARCHAR(250)    NOT NULL,
    `EmailId`       VARCHAR(250)    NOT NULL UNIQUE,
    `MobileNumber`  BIGINT(10)      NOT NULL,
    `Password`      VARCHAR(255)    NOT NULL,
    `ProfileImage`  VARCHAR(100)    DEFAULT 'default.png',
    `updationDate`  TIMESTAMP       DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admin seed: username=admin, password=Admin@1234
INSERT INTO `admin` (`UserName`, `Name`, `EmailId`, `MobileNumber`, `Password`) VALUES
('admin', 'Admin User', 'admin@incredibleindia.com', 9876543210,
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uRpFAVeaU'); -- Admin@1234 (bcrypt placeholder - regenerate)

-- ─── Users Table ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tblusers` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `FullName`      VARCHAR(100)    NOT NULL,
    `MobileNumber`  CHAR(10)        NOT NULL,
    `EmailId`       VARCHAR(70)     NOT NULL UNIQUE,
    `Password`      VARCHAR(255)    NOT NULL,
    `ProfileImage`  VARCHAR(100)    DEFAULT 'default.png',
    `RegDate`       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    `UpdationDate`  TIMESTAMP       NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Tour Packages Table ─────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tbltourpackages` (
    `PackageId`         INT AUTO_INCREMENT PRIMARY KEY,
    `PackageName`       VARCHAR(200)    NOT NULL,
    `PackageType`       VARCHAR(150)    NOT NULL,
    `PackageLocation`   VARCHAR(150)    NOT NULL,
    `PackageRegion`     VARCHAR(100)    NOT NULL,
    `PackagePrice`      INT             NOT NULL,
    `DiscountedPrice`   INT             DEFAULT NULL,
    `PackageDuration`   VARCHAR(50)     NOT NULL,
    `PackageFeatures`   TEXT,
    `PackageDetails`    MEDIUMTEXT,
    `PackageImage`      VARCHAR(100)    DEFAULT 'default.jpg',
    `MaxPersons`        INT             DEFAULT 20,
    `IsActive`          TINYINT(1)      DEFAULT 1,
    `CreationDate`      TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    `UpdationDate`      TIMESTAMP       NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_type`    (`PackageType`),
    INDEX `idx_region`  (`PackageRegion`),
    INDEX `idx_active`  (`IsActive`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Booking Table ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tblbooking` (
    `BookingId`     INT AUTO_INCREMENT PRIMARY KEY,
    `PackageId`     INT             NOT NULL,
    `UserEmail`     VARCHAR(100)    NOT NULL,
    `NumberOfPersons` INT           DEFAULT 1,
    `FromDate`      VARCHAR(100)    NOT NULL,
    `ToDate`        VARCHAR(100)    NOT NULL,
    `Comment`       MEDIUMTEXT,
    `TotalAmount`   INT             NOT NULL,
    `RegDate`       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    `status`        INT             DEFAULT 0,
    `CancelledBy`   VARCHAR(10)     DEFAULT NULL,
    `UpdationDate`  TIMESTAMP       NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_user`    (`UserEmail`),
    INDEX `idx_pkg`     (`PackageId`),
    INDEX `idx_status`  (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Enquiry Table ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tblenquiry` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `FullName`      VARCHAR(100)    NOT NULL,
    `EmailId`       VARCHAR(100)    NOT NULL,
    `MobileNumber`  CHAR(10)        NOT NULL,
    `Subject`       VARCHAR(100)    NOT NULL,
    `Description`   MEDIUMTEXT      NOT NULL,
    `PostingDate`   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    `Status`        INT(1)          DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Issues / Support Tickets Table ─────────────────────────
CREATE TABLE IF NOT EXISTS `tblissues` (
    `id`                INT AUTO_INCREMENT PRIMARY KEY,
    `UserEmail`         VARCHAR(100)    NOT NULL,
    `Issue`             VARCHAR(100)    NOT NULL,
    `Description`       MEDIUMTEXT      NOT NULL,
    `PostingDate`       TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    `AdminRemark`       MEDIUMTEXT      DEFAULT NULL,
    `AdminRemarkDate`   TIMESTAMP       NULL ON UPDATE CURRENT_TIMESTAMP,
    `Status`            VARCHAR(20)     DEFAULT 'Open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── CMS Pages Table ─────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tblpages` (
    `id`        INT AUTO_INCREMENT PRIMARY KEY,
    `type`      VARCHAR(255)    NOT NULL UNIQUE,
    `detail`    LONGTEXT        NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Reviews Table ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tblreviews` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `PackageId`     INT             NOT NULL,
    `UserEmail`     VARCHAR(100)    NOT NULL,
    `Rating`        INT             NOT NULL CHECK (`Rating` BETWEEN 1 AND 5),
    `ReviewText`    MEDIUMTEXT      NOT NULL,
    `PostingDate`   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    `IsApproved`    TINYINT(1)      DEFAULT 0,
    INDEX `idx_pkg`     (`PackageId`),
    INDEX `idx_approved` (`IsApproved`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Wishlist Table ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `tblwishlist` (
    `id`            INT AUTO_INCREMENT PRIMARY KEY,
    `UserEmail`     VARCHAR(100)    NOT NULL,
    `PackageId`     INT             NOT NULL,
    `AddedDate`     TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_user_pkg` (`UserEmail`, `PackageId`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── Newsletter Subscribers ──────────────────────────────────
CREATE TABLE IF NOT EXISTS `tblnewsletter` (
    `id`        INT AUTO_INCREMENT PRIMARY KEY,
    `EmailId`   VARCHAR(100)    NOT NULL UNIQUE,
    `SubDate`   TIMESTAMP       DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─── CMS Pages Seed Data ─────────────────────────────────────
INSERT INTO `tblpages` (`type`, `detail`) VALUES
('aboutus', '<h2>About Incredible India TMS</h2><p>Incredible India Tourism Management System is a premier travel platform dedicated to showcasing the rich cultural heritage, natural beauty, and diverse experiences India has to offer. From the snow-capped peaks of the Himalayas to the sun-kissed beaches of Goa, from the ancient temples of Varanasi to the backwaters of Kerala — we curate unforgettable journeys across every corner of Bharat.</p><p>Our team of expert travel consultants, local guides, and hospitality professionals work tirelessly to ensure every traveler experiences the soul of India safely, comfortably, and memorably.</p><h3>Our Mission</h3><p>To promote responsible, sustainable, and immersive tourism across India while supporting local communities and preserving our cultural heritage for future generations.</p>'),
('privacy', '<h2>Privacy Policy</h2><p>Last updated: January 2025</p><p>Incredible India TMS respects your privacy and is committed to protecting your personal information. This policy outlines how we collect, use, and safeguard your data.</p><h3>Information We Collect</h3><ul><li>Name, email address, and mobile number during registration</li><li>Booking and travel preference data</li><li>Communication records (enquiries, support tickets)</li></ul><h3>How We Use Your Information</h3><ul><li>To process tour bookings and send confirmations</li><li>To respond to enquiries and support requests</li><li>To improve our services and personalize your experience</li></ul><p>We do not sell or share your personal data with third parties without your explicit consent, except as required by law.</p>'),
('terms', '<h2>Terms of Use</h2><p>By accessing and using Incredible India TMS, you agree to be bound by these Terms and Conditions.</p><h3>Booking Policy</h3><ul><li>All bookings are subject to availability and confirmation by our team.</li><li>Full payment is required at the time of booking confirmation.</li><li>Cancellations made 7+ days before departure: 80% refund. Less than 7 days: no refund.</li></ul><h3>User Responsibilities</h3><ul><li>Provide accurate personal information during registration and booking.</li><li>Carry valid government-issued ID during all tours.</li><li>Respect local customs, traditions, and environmental guidelines.</li></ul>'),
('contact', '<h2>Contact Us</h2><p>We''d love to hear from you! Reach out to us through any of the channels below.</p><div class="row mt-4"><div class="col-md-4"><h5><i class="fas fa-map-marker-alt text-saffron"></i> Address</h5><p>Ministry of Tourism (Prototype)<br>Janpath, Connaught Place<br>New Delhi - 110001</p></div><div class="col-md-4"><h5><i class="fas fa-phone text-saffron"></i> Phone</h5><p>Toll Free: 1800-11-1363<br>Mon–Sat: 9:00 AM – 6:00 PM</p></div><div class="col-md-4"><h5><i class="fas fa-envelope text-saffron"></i> Email</h5><p>info@incredibleindia.com<br>support@incredibleindia.com</p></div></div>');

-- ─── Tour Packages Seed Data (10 India Packages) ─────────────
INSERT INTO `tbltourpackages` (`PackageName`, `PackageType`, `PackageLocation`, `PackageRegion`, `PackagePrice`, `DiscountedPrice`, `PackageDuration`, `PackageFeatures`, `PackageDetails`, `PackageImage`, `MaxPersons`) VALUES

('Golden Triangle Classic',
 'Cultural',
 'Delhi, Agra, Jaipur',
 'North',
 25000, 21999,
 '5 Nights / 6 Days',
 'Hotel Stay (3-Star),All Meals Included,AC Transport,Expert Guide,Taj Mahal Visit,Jaipur City Tour,Delhi Monuments',
 '<h4>Package Overview</h4><p>Experience India''s most iconic heritage trail — the Golden Triangle connecting Delhi, Agra, and Jaipur. This carefully crafted 6-day journey takes you through centuries of Mughal grandeur and Rajput royalty.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrival in Delhi — Red Fort, Jama Masjid, Chandni Chowk</li><li><strong>Day 2:</strong> Delhi to Agra — Taj Mahal sunset visit, Mehtab Bagh</li><li><strong>Day 3:</strong> Agra Fort, Fatehpur Sikri, drive to Jaipur</li><li><strong>Day 4:</strong> Jaipur — Amber Fort, City Palace, Hawa Mahal</li><li><strong>Day 5:</strong> Jaipur local markets, Jantar Mantar</li><li><strong>Day 6:</strong> Departure from Jaipur/Delhi</li></ul><p>All meals, transport, and entrance fees included. Experienced English-speaking guides throughout.</p>',
 'golden-triangle.jpg', 20),

('Kerala Backwaters Bliss',
 'Family',
 'Alleppey, Munnar, Kochi',
 'South',
 35000, 29999,
 '6 Nights / 7 Days',
 'Houseboat Stay,Resort Accommodation,All Meals,Ayurvedic Spa,Tea Garden Visit,Backwater Cruise,Sunset Cruise',
 '<h4>Package Overview</h4><p>Discover the enchanting waterways and lush green landscapes of Kerala — truly God''s Own Country. Cruise through tranquil backwaters, stay on a luxury houseboat, and breathe in the aroma of Munnar''s tea gardens.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrive Kochi — Fort Kochi, Chinese Fishing Nets, Kathakali show</li><li><strong>Day 2:</strong> Kochi to Munnar — Tea gardens, Eravikulam National Park</li><li><strong>Day 3:</strong> Munnar — Mattupetty Dam, Echo Point, Top Station</li><li><strong>Day 4:</strong> Munnar to Alleppey — Backwater houseboat check-in</li><li><strong>Day 5:</strong> Full day houseboat cruise — canals, villages, paddy fields</li><li><strong>Day 6:</strong> Alleppey to Kochi — Ayurvedic massage, local markets</li><li><strong>Day 7:</strong> Departure from Kochi</li></ul>',
 'kerala-backwaters.jpg', 15),

('Leh-Ladakh Adventure',
 'Adventure',
 'Leh, Pangong Lake, Nubra Valley',
 'North',
 45000, NULL,
 '7 Nights / 8 Days',
 'Boutique Hotel Stay,All Meals,4WD Jeep Safari,Monastery Visits,Pangong Lake Camp,Bactrian Camel Ride,Acclimatization Day',
 '<h4>Package Overview</h4><p>Conquer the roof of the world on this thrilling Ladakh adventure. From the turquoise waters of Pangong Lake to the sand dunes of Nubra Valley, every moment is a breathtaking postcard.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrive Leh (3500m) — acclimatization, local walk</li><li><strong>Day 2:</strong> Leh — Shanti Stupa, Leh Palace, Leh Market</li><li><strong>Day 3:</strong> Leh to Nubra Valley — Khardung La Pass (world''s highest motorable road)</li><li><strong>Day 4:</strong> Nubra — Diskit Monastery, Bactrian Camel Safari, Hunder Sand Dunes</li><li><strong>Day 5:</strong> Nubra to Pangong Lake — overnight camp</li><li><strong>Day 6:</strong> Pangong Lake sunrise, return to Leh</li><li><strong>Day 7:</strong> Magnetic Hill, Gurudwara Pathar Sahib, River Rafting</li><li><strong>Day 8:</strong> Departure from Leh</li></ul>',
 'leh-ladakh.jpg', 12),

('Goa Sun & Sand',
 'Couple',
 'North Goa, South Goa',
 'West',
 20000, 16999,
 '4 Nights / 5 Days',
 'Beach Resort Stay,Breakfast Included,Airport Transfers,Water Sports,Dudhsagar Waterfall Trip,Old Goa Churches,Sunset Cruise',
 '<h4>Package Overview</h4><p>Unwind on Goa''s pristine golden beaches with this perfect couple getaway. Enjoy thrilling water sports, explore Portuguese heritage churches, and dance to the rhythm of Goa''s vibrant nightlife.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrive Goa — beach resort check-in, sunset at Calangute</li><li><strong>Day 2:</strong> North Goa — Baga, Anjuna, Vagator beaches; water sports</li><li><strong>Day 3:</strong> Dudhsagar Waterfall jeep safari, Mollem National Park</li><li><strong>Day 4:</strong> Old Goa churches (Basilica of Bom Jesus), Panaji city tour, sunset cruise</li><li><strong>Day 5:</strong> South Goa beaches — Palolem, Colva — departure</li></ul>',
 'goa.jpg', 20),

('Varanasi Spiritual Journey',
 'Pilgrimage',
 'Varanasi, Prayagraj, Sarnath',
 'North',
 15000, 12999,
 '3 Nights / 4 Days',
 'Heritage Hotel,All Meals,Ganga Aarti,Boat Ride at Sunrise,Sarnath Buddhist Tour,Prayagraj Sangam Visit,Local Temple Visits',
 '<h4>Package Overview</h4><p>Embark on a soul-stirring journey to Varanasi — the oldest living city on Earth. Witness the magnificent Ganga Aarti, take a sunrise boat ride on the sacred Ganges, and find spiritual solace in the City of Moksha.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrive Varanasi — evening Ganga Aarti at Dashashwamedh Ghat</li><li><strong>Day 2:</strong> Sunrise boat ride, Kashi Vishwanath Temple, Ghats walk</li><li><strong>Day 3:</strong> Sarnath (where Buddha gave first sermon), Buddhist Museum; Prayagraj Sangam visit</li><li><strong>Day 4:</strong> Banaras BHU campus, local silk market, departure</li></ul>',
 'varanasi.jpg', 20),

('Andaman Island Escape',
 'Beach',
 'Port Blair, Havelock Island, Neil Island',
 'East',
 50000, 44999,
 '5 Nights / 6 Days',
 'Beach Resort,Ferry Transfers,Scuba Diving,Snorkeling,Glass-bottom Boat,Cellular Jail Visit,Radhanagar Beach,All Meals',
 '<h4>Package Overview</h4><p>Escape to the pristine paradise of the Andaman Islands — crystal-clear waters, vibrant coral reefs, and lush tropical forests await. Ranked among Asia''s best beach destinations, Andaman offers a perfect blend of adventure and serenity.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrive Port Blair — Cellular Jail, Sound & Light show</li><li><strong>Day 2:</strong> Corbyn''s Cove Beach, Anthropological Museum, ferry to Havelock</li><li><strong>Day 3:</strong> Havelock — Radhanagar Beach (Asia''s Best Beach), Elephanta Beach</li><li><strong>Day 4:</strong> Scuba Diving / Snorkeling, Glass-bottom Boat Ride</li><li><strong>Day 5:</strong> Neil Island — Natural Bridge, Bharatpur Beach</li><li><strong>Day 6:</strong> Return to Port Blair — departure</li></ul>',
 'andaman.jpg', 15),

('Meghalaya Living Root Bridges',
 'Adventure',
 'Shillong, Cherrapunji, Mawlynnong',
 'Northeast',
 30000, 26999,
 '5 Nights / 6 Days',
 'Eco-Lodge Stay,All Meals,Living Root Bridge Trek,Nohkalikai Falls,Dawki River,Asia''s Cleanest Village,Local Khasi Culture',
 '<h4>Package Overview</h4><p>Discover the mystical green world of Meghalaya — the abode of clouds. Trek to the legendary double-decker living root bridges, stand at the edge of Nohkalikai Falls, and visit Mawlynnong — Asia''s cleanest village.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrive Shillong — Ward''s Lake, Don Bosco Museum, Police Bazaar</li><li><strong>Day 2:</strong> Cherrapunji — Nohkalikai Falls, Seven Sisters Falls, Mawsmai Cave</li><li><strong>Day 3:</strong> Living Root Bridges Trek — Nongriat village (6-hour trek)</li><li><strong>Day 4:</strong> Mawlynnong Village, Dawki River (crystal-clear boat ride)</li><li><strong>Day 5:</strong> Shillong — Elephant Falls, local markets</li><li><strong>Day 6:</strong> Departure from Shillong/Guwahati</li></ul>',
 'meghalaya.jpg', 12),

('Rajasthan Royal Heritage',
 'Cultural',
 'Udaipur, Jodhpur, Jaisalmer, Pushkar',
 'North',
 55000, 47999,
 '8 Nights / 9 Days',
 'Heritage Palace Hotel,All Meals,Camel Safari,Udaipur Lake Cruise,Desert Camp,Mehrangarh Fort,Folk Music & Dance Evening',
 '<h4>Package Overview</h4><p>Live like royalty on this grand Rajasthan heritage tour. From the romantic City of Lakes (Udaipur) to the majestic Blue City (Jodhpur) and the golden sand dunes of Jaisalmer — Rajasthan''s royal legacy will leave you spellbound.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1–2:</strong> Udaipur — City Palace, Lake Pichola cruise, Saheliyon-ki-Bari</li><li><strong>Day 3–4:</strong> Jodhpur — Mehrangarh Fort, Jaswant Thada, Umaid Bhawan Palace</li><li><strong>Day 5:</strong> Pushkar — Brahma Temple, Pushkar Lake</li><li><strong>Day 6–7:</strong> Jaisalmer — Golden Fort, Patwon ki Haveli, Sam Sand Dunes</li><li><strong>Day 8:</strong> Desert camp — camel safari, folk music under stars</li><li><strong>Day 9:</strong> Departure</li></ul>',
 'rajasthan.jpg', 20),

('Coorg Coffee Trail',
 'Nature',
 'Coorg, Mysuru, Wayanad',
 'South',
 22000, 18999,
 '4 Nights / 5 Days',
 'Coffee Plantation Resort,All Meals,Coffee Plantation Walk,Abbey Falls,Nagarhole National Park Safari,Mysore Palace Visit,Spice Garden Tour',
 '<h4>Package Overview</h4><p>Immerse yourself in the emerald highlands of Coorg — India''s coffee capital and the Scotland of India. Walk through aromatic coffee and spice plantations, chase misty waterfalls, and spot wildlife in Nagarhole National Park.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrive Mysuru — Mysore Palace, Chamundeshwari Temple</li><li><strong>Day 2:</strong> Mysuru to Coorg — coffee plantation resort, plantation walk</li><li><strong>Day 3:</strong> Coorg — Abbey Falls, Raja''s Seat, Namdroling Monastery</li><li><strong>Day 4:</strong> Nagarhole Safari (jeep), spice garden tour, local market</li><li><strong>Day 5:</strong> Return to Mysuru/Bangalore — departure</li></ul>',
 'coorg.jpg', 15),

('Darjeeling Tea & Tigers',
 'Wildlife',
 'Darjeeling, Siliguri, Dooars',
 'East',
 28000, 23999,
 '5 Nights / 6 Days',
 'Heritage Tea-Estate Bungalow,All Meals,Toy Train Ride,Sunrise at Tiger Hill,Tea Garden Tour,Dooars Jungle Safari,Teesta River Rafting',
 '<h4>Package Overview</h4><p>Sip freshly brewed Darjeeling tea with a view of Kanchenjunga (the world''s third-highest peak) on this magical East India journey. Ride the legendary Darjeeling Himalayan Railway (UNESCO), explore wildlife in the Dooars jungle, and brave the rapids of the Teesta River.</p><h5>Day-by-Day Itinerary</h5><ul><li><strong>Day 1:</strong> Arrive NJP/Bagdogra — transfer to Darjeeling by toy train</li><li><strong>Day 2:</strong> Sunrise at Tiger Hill (Kanchenjunga view), Batasia Loop, Ghoom Monastery</li><li><strong>Day 3:</strong> Tea garden tour, tea tasting, Padmaja Naidu Zoo (red pandas!)</li><li><strong>Day 4:</strong> Darjeeling to Dooars — Gorumara National Park</li><li><strong>Day 5:</strong> Gorumara/Jaldapara jungle safari (rhinos, elephants, tigers)</li><li><strong>Day 6:</strong> Teesta River rafting, departure from NJP</li></ul>',
 'darjeeling.jpg', 12);

-- ─── Sample Users (password: User@1234) ──────────────────────
INSERT INTO `tblusers` (`FullName`, `MobileNumber`, `EmailId`, `Password`) VALUES
('Rahul Sharma', '9876543210', 'rahul@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uRpFAVeaU'),
('Priya Patel', '8765432109', 'priya@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uRpFAVeaU');

-- ─── Sample Enquiries ─────────────────────────────────────────
INSERT INTO `tblenquiry` (`FullName`, `EmailId`, `MobileNumber`, `Subject`, `Description`) VALUES
('Amit Kumar', 'amit@gmail.com', '9812345678', 'Package Query', 'I am interested in the Golden Triangle package. Please share more details about hotel category and guide availability.'),
('Sunita Gupta', 'sunita@yahoo.com', '8901234567', 'Group Booking', 'We are a group of 15 people planning to visit Kerala in February. Can you offer a group discount?');
