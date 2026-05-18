-- FLAMES Love Calculator — Database Schema
-- Run this file once after cloning the repo

CREATE DATABASE IF NOT EXISTS `flames_db`
  CHARACTER SET utf8 COLLATE utf8_unicode_ci;

USE `flames_db`;

CREATE TABLE IF NOT EXISTS `flames_history` (
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `name1`        VARCHAR(100) NOT NULL,
    `name2`        VARCHAR(100) NOT NULL,
    `result`       CHAR(1)      NOT NULL,
    `result_text`  VARCHAR(30)  NOT NULL,
    `letter_count` INT          NOT NULL DEFAULT 0,
    `created_at`   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
