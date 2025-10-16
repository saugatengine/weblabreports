-- Seed data for Restaurant Management System
USE restaurant_db;

-- Users (password for all below is 'password')
-- Bcrypt hash for 'password' from Laravel default
SET @bcrypt_password := '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9X4n.50xWvD2u/5C8o5hGy';

INSERT INTO users (name, email, password_hash, role, phone) VALUES
('Admin User', 'admin@example.com', @bcrypt_password, 'admin', '111-111-1111'),
('Alice Employee', 'alice@restaurant.com', @bcrypt_password, 'employee', '222-222-2222'),
('Bob Employee', 'bob@restaurant.com', @bcrypt_password, 'employee', '333-333-3333'),
('Charlie Customer', 'charlie@example.com', @bcrypt_password, 'customer', '444-444-4444'),
('Diana Customer', 'diana@example.com', @bcrypt_password, 'customer', '555-555-5555');

-- Tables
INSERT INTO restaurant_tables (table_number, capacity, status) VALUES
(1, 2, 'available'),
(2, 2, 'available'),
(3, 4, 'available'),
(4, 4, 'available'),
(5, 6, 'available'),
(6, 6, 'available'),
(7, 8, 'available'),
(8, 8, 'available'),
(9, 10, 'available'),
(10, 10, 'available');

-- Menu categories
INSERT INTO menu_categories (name) VALUES
('Starters'), ('Main Course'), ('Desserts'), ('Beverages');

-- Menu items
INSERT INTO menu_items (category_id, name, description, price, is_available) VALUES
(1, 'Tomato Soup', 'Creamy tomato soup', 3.50, 1),
(1, 'Garlic Bread', 'Toasted bread with garlic and butter', 2.50, 1),
(2, 'Margherita Pizza', 'Classic cheese and tomato pizza', 8.99, 1),
(2, 'Grilled Chicken', 'Herb grilled chicken with sides', 12.50, 1),
(2, 'Veggie Burger', 'Grilled veggie patty with fries', 7.99, 1),
(3, 'Chocolate Brownie', 'Warm brownie with ice cream', 4.50, 1),
(3, 'Cheesecake', 'New York style cheesecake', 4.75, 1),
(4, 'Cola', 'Chilled fizzy drink', 1.50, 1),
(4, 'Orange Juice', 'Freshly squeezed', 2.50, 1),
(4, 'Coffee', 'Hot brewed coffee', 2.00, 1);

-- Optional: Sample order for demonstration
-- Create a sample order for Charlie Customer
INSERT INTO orders (customer_id, table_id, placed_by, status, total_amount)
VALUES ((SELECT id FROM users WHERE email='charlie@example.com'), 3, NULL, 'pending', 0.00);

SET @sample_order_id := LAST_INSERT_ID();

INSERT INTO order_items (order_id, menu_item_id, quantity, unit_price, total_price)
VALUES
(@sample_order_id, (SELECT id FROM menu_items WHERE name='Garlic Bread'), 2, 2.50, 5.00),
(@sample_order_id, (SELECT id FROM menu_items WHERE name='Margherita Pizza'), 1, 8.99, 8.99);

-- Update order total
UPDATE orders SET total_amount = (
  SELECT IFNULL(SUM(total_price), 0) FROM order_items WHERE order_id = @sample_order_id
) WHERE id = @sample_order_id;
