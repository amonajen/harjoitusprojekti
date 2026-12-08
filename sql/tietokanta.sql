-- Finance Tracker: database tables and fixed categories
-- Import into the empty database finance_tracker in phpMyAdmin.
-- Warning: importing again drops all tables and deletes all data.

SET NAMES utf8mb4;

-- Drop tables that reference other tables first
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS recurring;
DROP TABLE IF EXISTS budgets;
DROP TABLE IF EXISTS categories;

-- Fixed list of categories, the user cannot add new ones
-- icon: Material Symbols icon name, color: color of the icon circle
CREATE TABLE categories (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(50) NOT NULL,
  type ENUM('income', 'expense') NOT NULL,
  icon VARCHAR(30) NOT NULL,
  color CHAR(7) NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Recurring rules (Could): new transactions are created from these
-- next_date: when the next transaction is added
-- active: 1 = repeating, 0 = stopped
CREATE TABLE recurring (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  category_id INT NOT NULL,
  frequency ENUM('weekly', 'monthly', 'yearly') NOT NULL,
  start_date DATE NOT NULL,
  next_date DATE NOT NULL,
  active BOOLEAN NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  FOREIGN KEY (category_id) REFERENCES categories (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Income and expense transactions
-- amount is always positive, income or expense comes from the category type
-- recurring_id is NULL when the transaction was added by hand
CREATE TABLE transactions (
  id INT NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  date DATE NOT NULL,
  category_id INT NOT NULL,
  recurring_id INT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (category_id) REFERENCES categories (id),
  FOREIGN KEY (recurring_id) REFERENCES recurring (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Monthly budgets (Could): one budget per month
-- month format YYYY-MM, for example 2026-12
CREATE TABLE budgets (
  id INT NOT NULL AUTO_INCREMENT,
  month CHAR(7) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY month (month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Expenses get ids 1-8, income ids 9-12,
-- so Other is last in both groups when sorted by id
INSERT INTO categories (name, type, icon, color) VALUES
('Food', 'expense', 'restaurant', '#bd8482'),
('Housing', 'expense', 'home', '#b07263'),
('Transport', 'expense', 'directions_bus', '#d9b3a2'),
('Health', 'expense', 'medical_services', '#c9a18f'),
('Shopping', 'expense', 'shopping_bag', '#9c6b6f'),
('Entertainment', 'expense', 'movie', '#e3c4b8'),
('Bills & Subscriptions', 'expense', 'receipt_long', '#7f6470'),
('Other', 'expense', 'more_horiz', '#8a7076'),
('Salary', 'income', 'work', '#bce1b1'),
('Benefits', 'income', 'account_balance', '#bce1b1'),
('Gifts', 'income', 'redeem', '#bce1b1'),
('Other', 'income', 'more_horiz', '#bce1b1');