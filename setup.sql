CREATE DATABASE IF NOT EXISTS workshop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE workshop_db;

CREATE TABLE faculty (
    faculty_id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_name VARCHAR(255) NOT NULL
);

INSERT INTO faculty (faculty_name) VALUES
('คณะวิทยาศาสตร์และเทคโนโลยี'),
('คณะครุศาสตร์'),
('สำนักวิชาบริหารรัฐกิจ'),
('สำนักวิชานิติศาสตร์');

CREATE TABLE topics (
    topic_id INT AUTO_INCREMENT PRIMARY KEY,
    topic_title VARCHAR(255) NOT NULL,
    speaker VARCHAR(255),
    event_date DATE,
    location VARCHAR(255),
    description TEXT,
    image_banner VARCHAR(255)
);

INSERT INTO topics (topic_title, speaker, event_date, location, description, image_banner)
VALUES ('เส้นทางสู่การเข้าถึงแหล่งทุนการวิจัยภาครัฐและภาคเอกชน',
'รศ.ดร.ศักดา จงแก้ววัฒนา, ดร.ฤทัยภัทร พิมลศรี',
'2020-12-15',
'ห้อง M3 อาคารปฏิบัติการ สำนักวิชาวิทยาศาสตร์สุขภาพ มหาวิทยาลัยราชภัฏเชียงราย',
'สถาบันวิจัยและพัฒนา ขอเชิญท่านร่วมเสวนาทางวิชาการ...',
'banner.jpg'),
('การวิเคราะห์ข้อมูลด้วย Python สำหรับงานวิจัย', 'ผศ.ดร.ณัฐพล ทองสุข', '2021-03-10', 'ห้องปฏิบัติการคอมพิวเตอร์ อาคารเรียนรวม', 'พื้นฐานการใช้ Python เพื่อการวิเคราะห์ข้อมูล งานวิจัย และการสร้างกราฟเพื่อสื่อสารผลลัพธ์', 'banner2.jpg'),
('แนวทางการเขียนข้อเสนอขอทุนวิจัยฉบับมืออาชีพ', 'ดร.ปานวาด ศรีสุวรรณ', '2021-05-20', 'ห้องประชุมใหญ่ อาคารวิจัย', 'เทคนิคการเขียนข้อเสนอวิจัย การจัดทำงบประมาณ และการตอบข้อซักถามจากผู้ให้ทุน', 'banner3.jpg'),
('การสื่อสารผลงานวิชาการและการนำเสนออย่างมีประสิทธิภาพ', 'รศ.ดร.มาริสา ลีลานนท์', '2021-07-15', 'ห้องสัมมนา 2 อาคารกิจกรรม', 'ฝึกทักษะการสื่อสารผลงานวิจัย การเตรียมสไลด์ และการตอบคำถามในเวทีวิชาการ', 'banner4.jpg');

CREATE TABLE training (
    training_id INT AUTO_INCREMENT PRIMARY KEY,
    topic_id INT,
    fullname VARCHAR(255) NOT NULL,
    faculty_id INT,
    phone VARCHAR(20),
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (topic_id) REFERENCES topics(topic_id),
    FOREIGN KEY (faculty_id) REFERENCES faculty(faculty_id)
);

-- optional sample registration
INSERT INTO training (topic_id, fullname, faculty_id, phone, email) VALUES
(1, 'สมชาย ใจดี', 1, '0812345678', 'sam@example.com');
