
SET FOREIGN_KEY_CHECKS = 0;
DROP VIEW  IF EXISTS course_resources;
DROP TABLE IF EXISTS deadline;
DROP TABLE IF EXISTS resource;
DROP TABLE IF EXISTS module;
DROP TABLE IF EXISTS announcement;
DROP TABLE IF EXISTS resource_type;
DROP TABLE IF EXISTS course;
DROP TABLE IF EXISTS level;
SET FOREIGN_KEY_CHECKS = 1;


CREATE TABLE level (
  level_id    INT AUTO_INCREMENT PRIMARY KEY,
  level_name  VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;


CREATE TABLE course (
  course_id     INT AUTO_INCREMENT PRIMARY KEY,
  title         VARCHAR(100) NOT NULL,
  description   VARCHAR(255) NOT NULL,
  image_url     VARCHAR(500) NOT NULL,
  image_alt     VARCHAR(150) NOT NULL,
  course_link   VARCHAR(255) NOT NULL,
  length_weeks  INT NOT NULL,
  level_id      INT NOT NULL,
  FOREIGN KEY (level_id) REFERENCES level(level_id)
) ENGINE=InnoDB;


CREATE TABLE module (
  module_id      INT AUTO_INCREMENT PRIMARY KEY,
  course_id      INT NOT NULL,
  module_number  INT NOT NULL,
  module_title   VARCHAR(100) NOT NULL,
  FOREIGN KEY (course_id) REFERENCES course(course_id),
  UNIQUE (course_id, module_number)
) ENGINE=InnoDB;

CREATE TABLE resource_type (
  type_id    INT AUTO_INCREMENT PRIMARY KEY,
  type_name  VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;


CREATE TABLE resource (
  resource_id  INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(100) NOT NULL,
  url          VARCHAR(255) NOT NULL,
  description  VARCHAR(255) NOT NULL,
  course_id    INT NULL,
  type_id      INT NOT NULL,
  FOREIGN KEY (course_id) REFERENCES course(course_id),
  FOREIGN KEY (type_id)   REFERENCES resource_type(type_id)
) ENGINE=InnoDB;


CREATE TABLE announcement (
  announcement_id  INT AUTO_INCREMENT PRIMARY KEY,
  title            VARCHAR(100) NOT NULL,
  message          VARCHAR(255) NOT NULL,
  posted_date      DATE NOT NULL
) ENGINE=InnoDB;


CREATE TABLE deadline (
  deadline_id  INT AUTO_INCREMENT PRIMARY KEY,
  title        VARCHAR(100) NOT NULL,
  due_date     DATE NOT NULL,
  course_id    INT NOT NULL,
  FOREIGN KEY (course_id) REFERENCES course(course_id)
) ENGINE=InnoDB;
