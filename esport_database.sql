CREATE TABLE `esport_venues` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `location` varchar(255) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `status` enum('Active','Maintenance') DEFAULT 'Active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `esport_equipment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `condition` varchar(100) DEFAULT 'Good',
  `status` enum('Available','Unavailable') DEFAULT 'Available',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `esport_bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` varchar(50) NOT NULL,
  `booking_type` enum('Venue','Equipment') NOT NULL,
  `item_id` int(11) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `purpose` text,
  `quantity` int(11) DEFAULT 1,
  `participants` int(11) DEFAULT 0,
  `status` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `remarks` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert Some Dummy Data
INSERT INTO `esport_venues` (`name`, `location`, `capacity`, `status`) VALUES 
('Gelanggang Futsal A', 'Kompleks Sukan UMT', 20, 'Active'),
('Gelanggang Futsal B', 'Kompleks Sukan UMT', 20, 'Active'),
('Dewan Badminton', 'Kompleks Sukan UMT', 50, 'Active');

INSERT INTO `esport_equipment` (`name`, `quantity`, `condition`, `status`) VALUES 
('Bola Sepak', 10, 'Good', 'Available'),
('Raket Badminton', 15, 'Good', 'Available'),
('Net Sepak Takraw', 5, 'Good', 'Available');
