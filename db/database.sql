-- Crearea bazei de date
CREATE DATABASE IF NOT EXISTS collectors_app_db;
USE collectors_app_db;

-- Tabelul pentru utilizatorii autentificati
CREATE TABLE users (
    userId INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    emailAddress VARCHAR(100) NOT NULL UNIQUE,
    passwordHash VARCHAR(255) NOT NULL,
    registrationDate DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabelul pentru colectii (gruparea obiectelor)
CREATE TABLE collections (
    collectionId INT AUTO_INCREMENT PRIMARY KEY,
    userId INT NOT NULL,
    collectionName VARCHAR(100) NOT NULL,
    collectionDescription TEXT,
    isShared BOOLEAN DEFAULT FALSE, -- Pentru functionalitatea de partajare
    creationDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (userId) REFERENCES users(userId) ON DELETE CASCADE
);

-- Tabelul principal pentru obiectele de interes
CREATE TABLE items (
    itemId INT AUTO_INCREMENT PRIMARY KEY,
    collectionId INT NOT NULL,
    itemName VARCHAR(150) NOT NULL,
    itemCategory VARCHAR(50) NOT NULL, -- dopuri de pluta, marci postale, etc.
    itemImagePath VARCHAR(255),
    marketValue DECIMAL(10, 2),
    originCountry VARCHAR(100),
    usagePeriod VARCHAR(100),
    itemHistory TEXT,
    hasOriginalLabel BOOLEAN DEFAULT FALSE,
    additionDate DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (collectionId) REFERENCES collections(collectionId) ON DELETE CASCADE
);

-- Indecsi pentru optimizarea cautarii multi-criteriale si a clasamentelor
CREATE INDEX index_item_category ON items(itemCategory);
CREATE INDEX index_market_value ON items(marketValue);
CREATE INDEX index_origin_country ON items(originCountry);