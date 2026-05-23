CREATE DATABASE konditer_db;
USE konditer_db;

CREATE TABLE products (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT,
    image VARCHAR(255),
    category VARCHAR(100) DEFAULT 'cake',
    PRIMARY KEY (id)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

CREATE TABLE news (
    id INT(11) NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    date DATE,
    PRIMARY KEY (id)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT INTO products (name, price, description, image, category) VALUES
('Наполеон классический', 1200.00, 'Торт из слоёного теста с заварным кремом', 'napoleon.jpg', 'cake'),
('Медовик', 1350.00, 'Медовые коржи со сметанным кремом', 'medovik.jpg', 'cake'),
('Эклеры', 800.00, 'Заварные пирожные с масляным кремом', 'ekler.jpg', 'pastry'),
('Тирамису', 1600.00, 'Кофейный десерт с маскарпоне', 'tiramisu.jpg', 'cake');

INSERT INTO news (title, content, date) VALUES
('Новый цех открыт', 'Мы расширили производство, теперь печём ещё больше вкусностей!', '2021-03-15'),
('Акция на медовик', 'Скидка 20% на торт Медовик до конца месяца', '2021-10-01');