-- MySQL 8 / MariaDB. Повторный импорт не удаляет заказы и учётные записи.
CREATE DATABASE IF NOT EXISTS eshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eshop;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS catalog (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(180) NOT NULL,
    author VARCHAR(140) NOT NULL,
    price DECIMAL(10,2) NOT NULL CHECK (price > 0),
    pubyear SMALLINT UNSIGNED NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id CHAR(32) NOT NULL UNIQUE,
    customer VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(35) NOT NULL,
    address VARCHAR(350) NOT NULL,
    created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS ordered_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id CHAR(32) NOT NULL,
    item_id INT UNSIGNED NOT NULL,
    quantity SMALLINT UNSIGNED NOT NULL CHECK (quantity BETWEEN 1 AND 99),
    unit_price DECIMAL(10,2) NOT NULL,
    UNIQUE (order_id, item_id),
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES catalog(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(40) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    created TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

DROP PROCEDURE IF EXISTS spAddItemToCatalog;
DROP PROCEDURE IF EXISTS spGetCatalog;
DROP PROCEDURE IF EXISTS spGetItemsForBasket;
DROP PROCEDURE IF EXISTS spSaveOrder;
DROP PROCEDURE IF EXISTS spSaveOrderedItems;
DROP PROCEDURE IF EXISTS spGetOrders;
DROP PROCEDURE IF EXISTS spGetOrderedItems;
DROP PROCEDURE IF EXISTS spSaveAdmin;
DROP PROCEDURE IF EXISTS spGetAdmin;

DELIMITER //
CREATE PROCEDURE spAddItemToCatalog(IN t VARCHAR(180), IN a VARCHAR(140), IN p DECIMAL(10,2), IN y SMALLINT)
BEGIN
    INSERT INTO catalog(title, author, price, pubyear) VALUES(t,a,p,y);
END//
CREATE PROCEDURE spGetCatalog()
BEGIN
    SELECT * FROM catalog ORDER BY id DESC;
END//
CREATE PROCEDURE spGetItemsForBasket(IN ids TEXT)
BEGIN
    SELECT * FROM catalog WHERE FIND_IN_SET(id,ids) > 0 ORDER BY FIND_IN_SET(id,ids);
END//
CREATE PROCEDURE spSaveOrder(IN num CHAR(32), IN person VARCHAR(120), IN mail VARCHAR(190),
                              IN tel VARCHAR(35), IN addr VARCHAR(350))
BEGIN
    INSERT INTO orders(order_id,customer,email,phone,address) VALUES(num,person,mail,tel,addr);
END//
CREATE PROCEDURE spSaveOrderedItems(IN num CHAR(32), IN book_id INT UNSIGNED, IN qty SMALLINT)
BEGIN
    INSERT INTO ordered_items(order_id,item_id,quantity,unit_price)
    SELECT num,id,qty,price FROM catalog WHERE id=book_id;
    IF ROW_COUNT() <> 1 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Book unavailable';
    END IF;
END//
CREATE PROCEDURE spGetOrders()
BEGIN
    SELECT * FROM orders ORDER BY id DESC;
END//
CREATE PROCEDURE spGetOrderedItems(IN num CHAR(32))
BEGIN
    SELECT c.id,c.title,c.author,c.pubyear,oi.unit_price AS price,oi.quantity
    FROM ordered_items oi INNER JOIN catalog c ON oi.item_id=c.id
    WHERE oi.order_id=num ORDER BY oi.id;
END//
CREATE PROCEDURE spSaveAdmin(IN username VARCHAR(40), IN digest VARCHAR(255), IN mail VARCHAR(190))
BEGIN
    INSERT INTO admins(login,password,email) VALUES(username,digest,mail);
END//
CREATE PROCEDURE spGetAdmin(IN username VARCHAR(40))
BEGIN
    SELECT * FROM admins WHERE login=username;
END//
DELIMITER ;

INSERT IGNORE INTO catalog(id,title,author,price,pubyear) VALUES
(1,'Маленький принц','Антуан де Сент-Экзюпери',390.00,2023),
(2,'Двадцать тысяч лье под водой','Жюль Верн',820.00,2021),
(3,'Белые ночи','Фёдор Достоевский',420.00,2022),
(4,'Джейн Эйр','Шарлотта Бронте',750.00,2024),
(5,'Записки о Шерлоке Холмсе','Артур Конан Дойл',690.00,2023),
(6,'Алиса в Стране чудес','Льюис Кэрролл',530.00,2024);
