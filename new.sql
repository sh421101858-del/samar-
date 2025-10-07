CREATE DATABASE IF NOT EXISTS خبراتي CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE خبراتي;

CREATE TABLE طالبه (
  رقم INT AUTO_INCREMENT PRIMARY KEY,
  اسم VARCHAR(100),
  ايميل VARCHAR(150) UNIQUE,
  كلمه_سر VARCHAR(255)
);

CREATE TABLE فئات (
  رقم INT AUTO_INCREMENT PRIMARY KEY,
  اسم_الفئه VARCHAR(100)
);

CREATE TABLE اخبار (
  رقم INT AUTO_INCREMENT PRIMARY KEY,
  عنوان VARCHAR(200),
  رقم_الفئه INT,
  تفاصيل TEXT,
  صوره VARCHAR(255),
  رقم_المستخدمة INT,
  محذوف TINYINT(1) DEFAULT 0,
  انشئت TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

