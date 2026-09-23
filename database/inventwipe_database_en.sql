-- ============================================================
-- Invent-Wipe Database Schema (English column names)
-- Based on Stage_opdracht_Invent-Wipe.docx
-- 7 tables: user, system, disk, wipe, actions, license, stock
-- Database: MySQL 8.0+ (InnoDB, utf8mb4)
-- ============================================================

CREATE DATABASE IF NOT EXISTS inventwipe
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventwipe;

SET FOREIGN_KEY_CHECKS = 0;

-- ------------------------------------------------------------
-- 1. user  (customer / user account - API_key for USB stick, password for website login)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
    user_id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    company_name        VARCHAR(150) NOT NULL,
    contact_name        VARCHAR(150) NOT NULL,
    address1            VARCHAR(150),
    address2            VARCHAR(150),
    postal_code         VARCHAR(20),
    city                VARCHAR(100),
    phone_number        VARCHAR(30),
    email               VARCHAR(150) NOT NULL,
    logo                VARCHAR(255)            COMMENT '.jpg file path',
    valid_until         DATE,
    active              TINYINT(1) NOT NULL DEFAULT 1,
    password            VARCHAR(255) NOT NULL   COMMENT 'Argon2id / bcrypt hash',
    api_key             VARBINARY(255) NOT NULL COMMENT 'AES-256 encrypted, plaintext format XXXX-XXXX-XXXX-XXXX-XXXX',
    license_points      INT NOT NULL DEFAULT 0,
    role                ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_email (email),
    UNIQUE KEY uq_user_contact_name (contact_name)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 2. system  (hardware system inventory)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `system`;
CREATE TABLE `system` (
    system_id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id                 INT UNSIGNED NOT NULL,
    project_name            VARCHAR(150),
    serial_number           VARCHAR(150),
    asset_number            VARCHAR(150),
    article_group           VARCHAR(100),
    brand                   VARCHAR(100),
    model                   VARCHAR(100),
    article_number          VARCHAR(100),
    chassis_type            VARCHAR(100),
    admin_password          VARCHAR(255),
    motherboard             VARCHAR(150),
    bios_version            VARCHAR(100),
    processor               VARCHAR(150),
    cpu_count               SMALLINT UNSIGNED,
    cores                   SMALLINT UNSIGNED,
    threads                 SMALLINT UNSIGNED,
    total_memory_gb         DECIMAL(8,2),
    memory_slots_used       SMALLINT UNSIGNED,
    memory_slots_total      SMALLINT UNSIGNED,
    memory_type             VARCHAR(50),
    sound_controller        VARCHAR(150),
    graphics_card           VARCHAR(150),
    network_card            VARCHAR(150),
    optical_drive           VARCHAR(100),
    webcam                  VARCHAR(50),
    wifi                    VARCHAR(100),
    bluetooth               VARCHAR(100),
    physical_ports          VARCHAR(255)  COMMENT '(manual)',
    screen_type             VARCHAR(100),
    screen_diagonal         DECIMAL(5,2),
    max_resolution          VARCHAR(50),
    touchscreen             TINYINT(1)    COMMENT '(manual)',
    keyboard                VARCHAR(100)  COMMENT '(manual)',
    mouse                   VARCHAR(100)  COMMENT '(manual)',
    battery                 VARCHAR(100),
    power_supply_adapter    VARCHAR(100),
    color                   VARCHAR(50),
    manufacture_date        DATE,
    manufacture_country     VARCHAR(100),
    width_cm                DECIMAL(6,2),
    depth_cm                DECIMAL(6,2),
    height_cm               DECIMAL(6,2),
    weight_kg               DECIMAL(6,2),
    recorded_at             DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes                   TEXT          COMMENT '(manually entered during invent)',
    KEY idx_system_user (user_id),
    KEY idx_system_serial_number (serial_number),
    CONSTRAINT fk_system_user
        FOREIGN KEY (user_id) REFERENCES `user`(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 3. disk  (disk inventory - system_id nullable, disk can be submitted standalone)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `disk`;
CREATE TABLE `disk` (
    disk_id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id             INT UNSIGNED NOT NULL,
    system_id           INT UNSIGNED NULL COMMENT 'can be empty (kan leeg zijn)',
    project_name        VARCHAR(150),
    serial_number       VARCHAR(150),
    asset_number        VARCHAR(150),
    oem_brand           VARCHAR(100),
    oem_model_number    VARCHAR(100),
    brand               VARCHAR(100),
    model_number        VARCHAR(100),
    extra_description   VARCHAR(255)  COMMENT '(manual)',
    size_gb             DECIMAL(10,2),
    interface           VARCHAR(50),
    ssd                 TINYINT(1),
    form_factor         VARCHAR(20),
    rotation_speed      VARCHAR(20),
    ports               VARCHAR(50),
    buffer              VARCHAR(50),
    firmware            VARCHAR(100),
    smart_status        VARCHAR(50),
    power_on_hours      INT UNSIGNED,
    power_cycle_count   INT UNSIGNED,
    wear_level          DECIMAL(5,2),
    data_units_read     BIGINT UNSIGNED,
    data_units_written  BIGINT UNSIGNED,
    bracket             VARCHAR(100)  COMMENT '(manual)',
    recorded_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    notes               TEXT,
    KEY idx_disk_user (user_id),
    KEY idx_disk_system (system_id),
    KEY idx_disk_serial_number (serial_number),
    CONSTRAINT fk_disk_user
        FOREIGN KEY (user_id) REFERENCES `user`(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_disk_system
        FOREIGN KEY (system_id) REFERENCES `system`(system_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 4. wipe  (wipe results per disk, one disk can have multiple wipe records)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `wipe`;
CREATE TABLE `wipe` (
    wipe_id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    disk_id             INT UNSIGNED NOT NULL,
    wiped_at            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    wipe_method         VARCHAR(100),
    elapsed_time        INT UNSIGNED COMMENT 'in seconds',
    erasure_rounds      SMALLINT UNSIGNED,
    sectors_overwritten BIGINT UNSIGNED,
    report_uuid         CHAR(36),
    `timestamp`         DATETIME,
    software_version    VARCHAR(50),
    KEY idx_wipe_disk (disk_id),
    UNIQUE KEY uq_wipe_report_uuid (report_uuid),
    CONSTRAINT fk_wipe_disk
        FOREIGN KEY (disk_id) REFERENCES `disk`(disk_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 5. license  (license point reservation/usage - created before actions since actions references it)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `license`;
CREATE TABLE `license` (
    license_id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id             INT UNSIGNED NOT NULL,
    reserved_at         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status              ENUM('reserved','used','expired') NOT NULL DEFAULT 'reserved',
    expires_at          DATETIME NOT NULL COMMENT 'default 48 hours after reservation',
    action_type         ENUM('invent','wipe') NOT NULL,
    KEY idx_license_user (user_id),
    KEY idx_license_status (status),
    CONSTRAINT fk_license_user
        FOREIGN KEY (user_id) REFERENCES `user`(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 6. actions  (log of every invent/wipe action, links user/system/disk/license)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `actions`;
CREATE TABLE `actions` (
    action_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    system_id       INT UNSIGNED NULL,
    disk_id         INT UNSIGNED NULL,
    action_type     ENUM('invent','wipe') NOT NULL,
    status          ENUM('success','failed') NOT NULL,
    action_date     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    json_id         VARCHAR(100) COMMENT 'reference to the uploaded JSON result',
    license_id      INT UNSIGNED NULL COMMENT 'license record consumed by this action',
    KEY idx_actions_user (user_id),
    KEY idx_actions_system (system_id),
    KEY idx_actions_disk (disk_id),
    KEY idx_actions_license (license_id),
    CONSTRAINT fk_actions_user
        FOREIGN KEY (user_id) REFERENCES `user`(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_actions_system
        FOREIGN KEY (system_id) REFERENCES `system`(system_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_actions_disk
        FOREIGN KEY (disk_id) REFERENCES `disk`(disk_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_actions_license
        FOREIGN KEY (license_id) REFERENCES `license`(license_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- 7. stock  (Windau Diensten internal stock table, tracks whether a system/disk is in stock)
-- ------------------------------------------------------------
DROP TABLE IF EXISTS `stock`;
CREATE TABLE `stock` (
    stock_id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL COMMENT 'usually the Windau Diensten account',
    system_id       INT UNSIGNED NULL,
    disk_id         INT UNSIGNED NULL,
    in_stock        TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'yes/no',
    remark          TEXT,
    KEY idx_stock_user (user_id),
    KEY idx_stock_system (system_id),
    KEY idx_stock_disk (disk_id),
    CONSTRAINT fk_stock_user
        FOREIGN KEY (user_id) REFERENCES `user`(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_stock_system
        FOREIGN KEY (system_id) REFERENCES `system`(system_id)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_stock_disk
        FOREIGN KEY (disk_id) REFERENCES `disk`(disk_id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- Entity Relationship overview
-- ============================================================
-- user (1) ───< system    (one user can have many systems)
-- user (1) ───< disk      (one user can have many disks)
-- user (1) ───< license   (one user can have many license records)
-- user (1) ───< actions   (one user can have many action log records)
-- user (1) ───< stock     (one user/Windau can have many stock records)
-- system (1) ───< disk    (one system can have many disks, disk.system_id can be NULL)
-- system (1) ───< actions (optional link)
-- system (1) ───< stock   (optional link)
-- disk (1) ───< wipe      (one disk can have many wipe records)
-- disk (1) ───< actions   (optional link)
-- disk (1) ───< stock     (optional link)
-- license (1) ───< actions (one license record consumed by one action, optional link)
-- ============================================================
