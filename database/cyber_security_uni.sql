CREATE DATABASE IF NOT EXISTS `cyber_security_uni`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE `cyber_security_uni`;

CREATE TABLE IF NOT EXISTS `users` (
    `user_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_name` VARCHAR(45) NOT NULL,
    `password` VARCHAR(45) NOT NULL,
    `two_factor_secret` VARCHAR(64) DEFAULT NULL,
    PRIMARY KEY (`user_id`),
    UNIQUE KEY `users_user_name_unique` (`user_name`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;
