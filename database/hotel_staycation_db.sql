CREATE DATABASE IF NOT EXISTS hotel_staycation_db CHARACTER SET utf8mb4;
USE hotel_staycation_db;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS payments,bookings,rooms,room_types,users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users(user_id INT PRIMARY KEY AUTO_INCREMENT,full_name VARCHAR(100) NOT NULL,email VARCHAR(100) UNIQUE NOT NULL,password_hash VARCHAR(255) NOT NULL,contact_no VARCHAR(20) NOT NULL,role ENUM('Guest','Admin') NOT NULL DEFAULT 'Guest',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)ENGINE=InnoDB;
CREATE TABLE room_types(type_id INT PRIMARY KEY AUTO_INCREMENT,type_name VARCHAR(50) UNIQUE NOT NULL,base_rate DECIMAL(10,2) NOT NULL CHECK(base_rate>0),max_guests INT NOT NULL CHECK(max_guests>=1),description TEXT,amenities VARCHAR(255),is_villa TINYINT(1) DEFAULT 0,amenity_fee DECIMAL(10,2) DEFAULT 0,weekend_multiplier DECIMAL(4,2) DEFAULT 1.00)ENGINE=InnoDB;
CREATE TABLE rooms(room_id INT PRIMARY KEY AUTO_INCREMENT,room_number VARCHAR(15) UNIQUE NOT NULL,type_id INT NOT NULL,status ENUM('Available','Occupied','Maintenance') NOT NULL DEFAULT 'Available',CONSTRAINT fk_room_type FOREIGN KEY(type_id) REFERENCES room_types(type_id) ON DELETE RESTRICT)ENGINE=InnoDB;
CREATE TABLE bookings(booking_id INT PRIMARY KEY AUTO_INCREMENT,user_id INT NOT NULL,room_id INT NOT NULL,check_in_date DATE NOT NULL,check_out_date DATE NOT NULL,total_amount DECIMAL(10,2) NOT NULL CHECK(total_amount>=0),booking_status ENUM('Pending','Confirmed','Checked-In','Completed','Cancelled') DEFAULT 'Pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,CONSTRAINT fk_bookings_user FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE RESTRICT,CONSTRAINT fk_bookings_room FOREIGN KEY(room_id) REFERENCES rooms(room_id) ON DELETE RESTRICT,CONSTRAINT chk_stay_dates CHECK(check_out_date>check_in_date),INDEX idx_overlap(room_id,check_in_date,check_out_date))ENGINE=InnoDB;
CREATE TABLE payments(payment_id INT PRIMARY KEY AUTO_INCREMENT,booking_id INT NOT NULL,amount_paid DECIMAL(10,2) NOT NULL CHECK(amount_paid>0),payment_method ENUM('Cash','GCash','Bank Transfer','Credit Card') NOT NULL,reference_no VARCHAR(50) NULL,payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,CONSTRAINT fk_pay_booking FOREIGN KEY(booking_id) REFERENCES bookings(booking_id) ON DELETE RESTRICT)ENGINE=InnoDB;
INSERT INTO users(full_name,email,password_hash,contact_no,role) VALUES
('Hotel Admin','admin@hotel.com','$2y$10$TtJlZGR2tcFwFxLeik1OaO84PLNbvBbdsLemyKt7cixQL/iFrqCe2','09170000000','Admin'),
('Juan Dela Cruz','juan@example.com','$2y$10$SY.FXK3WB9WLIovQRbzGyuvZe.3OMVFvYFMpDD62hTFRrrNRTpqk.','09171112222','Guest'),
('Maria Santos','maria@example.com','$2y$10$SY.FXK3WB9WLIovQRbzGyuvZe.3OMVFvYFMpDD62hTFRrrNRTpqk.','09183334444','Guest');
INSERT INTO room_types(type_name,base_rate,max_guests,description,amenities,is_villa,amenity_fee,weekend_multiplier) VALUES
('Standard Room',1800,2,'Cozy room with queen bed, perfect for a quick getaway.','Wi-Fi, A/C, Cable TV',0,0,1),
('Deluxe Room',2800,3,'Spacious room with city view and a work desk.','Wi-Fi, A/C, Mini fridge, Breakfast',0,0,1),
('Family Suite',4200,6,'Two-bedroom suite ideal for families and barkada.','Wi-Fi, A/C, Kitchenette, Living area',0,0,1),
('Pool Villa',6500,8,'Private villa with its own pool and garden.','Private pool, Wi-Fi, Karaoke, BBQ grill',1,1500,1.2),
('Presidential Villa',12000,10,'Our top villa with infinity pool and butler service.','Infinity pool, Butler, Jacuzzi, Mini bar',1,3000,1.25);
INSERT INTO rooms(room_number,type_id,status) VALUES('S-101',1,'Available'),('S-102',1,'Available'),('S-103',1,'Maintenance'),('D-201',2,'Available'),('D-202',2,'Available'),('D-203',2,'Available'),('F-301',3,'Available'),('F-302',3,'Available'),('V-401',4,'Available'),('V-402',4,'Available'),('V-403',4,'Available'),('P-501',5,'Available');
INSERT INTO bookings(user_id,room_id,check_in_date,check_out_date,total_amount,booking_status) VALUES
(2,4,CURDATE(),DATE_ADD(CURDATE(),INTERVAL 2 DAY),5600,'Confirmed'),
(3,9,DATE_ADD(CURDATE(),INTERVAL 3 DAY),DATE_ADD(CURDATE(),INTERVAL 5 DAY),14500,'Pending'),
(2,1,DATE_SUB(CURDATE(),INTERVAL 5 DAY),DATE_SUB(CURDATE(),INTERVAL 3 DAY),3600,'Completed');
INSERT INTO payments(booking_id,amount_paid,payment_method,reference_no) VALUES(1,5600,'GCash','GC-100234'),(3,3600,'Cash','CASH-001');
