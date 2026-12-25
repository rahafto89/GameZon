-- انشاء قاعدة البيانات
CREATE DATABASE GameZone;
USE GameZone;

-- جدول العملاء
CREATE TABLE Customers (
  CustomerID INT AUTO_INCREMENT PRIMARY KEY,
  FullName VARCHAR(100) NOT NULL,
  Email VARCHAR(100) NOT NULL UNIQUE
);

-- جدول الالعاب
CREATE TABLE Games (
  GameID INT AUTO_INCREMENT PRIMARY KEY,
  Title VARCHAR(100) NOT NULL,
  Genre VARCHAR(50),
  Platform VARCHAR(50),
  Price DECIMAL(8,2) NOT NULL
);

-- جدول الطلبات، مربوط بالعملاء والالعاب
CREATE TABLE Orders (
  OrderID INT AUTO_INCREMENT PRIMARY KEY,
  CustomerID INT NOT NULL,
  GameID INT NOT NULL,
  Quantity INT NOT NULL CHECK (Quantity > 0),
  OrderDate DATE NOT NULL,
  FOREIGN KEY (CustomerID) REFERENCES Customers(CustomerID),
  FOREIGN KEY (GameID) REFERENCES Games(GameID)
);

-- جدول الاستفسارات
CREATE TABLE Enquiries (
  EnquiryID INT AUTO_INCREMENT PRIMARY KEY,
  FullName VARCHAR(100) NOT NULL,
  Email VARCHAR(100) NOT NULL,
  Message TEXT NOT NULL
);

-- اضافة بيانات تجريبية
INSERT INTO Customers (FullName, Email) VALUES ('Test Customer', 'test@example.com');
INSERT INTO Games (Title, Genre, Platform, Price) VALUES
('Sky Quest', 'Adventure', 'PS5', 199.00),
('Speed Racer', 'Racing', 'Xbox', 149.00),
('Puzzle World', 'Puzzle', 'PC', 79.00);
INSERT INTO Orders (CustomerID, GameID, Quantity, OrderDate) VALUES (1, 1, 2, '2026-12-21');
INSERT INTO Enquiries (FullName, Email, Message) VALUES ('Test Customer', 'test@example.com', 'Is Sky Quest available?');

-- عرض كل الالعاب
SELECT * FROM Games;

-- البحث عن لعبة
SELECT * FROM Games WHERE Title LIKE '%Sky%';

-- عرض الطلبات مع العميل واللعبة والمجموع
SELECT o.OrderID, c.FullName, g.Title, o.Quantity, o.Quantity * g.Price AS Total
FROM Orders o
INNER JOIN Customers c ON o.CustomerID = c.CustomerID
INNER JOIN Games g ON o.GameID = g.GameID;

-- تعديل وحذف
UPDATE Games SET Price = 179.00 WHERE GameID = 1;
DELETE FROM Enquiries WHERE EnquiryID = 1;
