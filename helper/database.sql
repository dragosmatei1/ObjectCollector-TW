CREATE DATABASE IF NOT EXISTS collectors_app_db;
USE collectors_app_db;

CREATE TABLE users (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    emailAddress VARCHAR(100) NOT NULL UNIQUE,
    passwordHash VARCHAR(255) NOT NULL,
    registrationDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE collections (
    collectionId INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    collectionName VARCHAR(100) NOT NULL,
    collectionDescription TEXT,
    isShared BOOLEAN DEFAULT FALSE,
    creationDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (userId) REFERENCES users(userId) ON DELETE CASCADE
);

CREATE TABLE items (
    itemId INT AUTO_INCREMENT PRIMARY KEY,
    collectionId INT NOT NULL,
    itemName VARCHAR(150) NOT NULL,
    itemCategory VARCHAR(50) NOT NULL,
    itemImagePath VARCHAR(255),
    marketValue DECIMAL(10, 2),
    originCountry VARCHAR(100),
    usagePeriod VARCHAR(100),
    itemHistory TEXT,
    hasOriginalLabel BOOLEAN DEFAULT FALSE,
    additionDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (collectionId) REFERENCES collections(collectionId) ON DELETE CASCADE
);

CREATE INDEX index_item_category ON items(itemCategory);
CREATE INDEX index_market_value ON items(marketValue);
CREATE INDEX index_origin_country ON items(originCountry);