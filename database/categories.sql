-- Категории маркетплейса «Лавка».
-- Сначала импортируйте database/schema.sql. Файл можно импортировать повторно: существующие записи пропускаются.
SET NAMES utf8mb4;

INSERT IGNORE INTO categories (id, parent_id, name, slug, sort) VALUES
(1, NULL, 'Керамика', 'keramika', 10),
(2, 1, 'Посуда', 'posuda', 0),
(3, 1, 'Вазы и кашпо', 'vazy-i-kashpo', 0),
(4, 1, 'Фигурки', 'figurki', 0),
(5, NULL, 'Текстиль', 'tekstil', 20),
(6, 5, 'Одежда', 'odezhda', 0),
(7, 5, 'Пледы и подушки', 'pledy-i-podushki', 0),
(8, 5, 'Сумки', 'sumki', 0),
(9, NULL, 'Печать и постеры', 'pechat-i-postery', 30),
(10, 9, 'Постеры', 'postery', 0),
(11, 9, 'Открытки', 'otkrytki', 0),
(12, 9, 'Стикеры', 'stikery', 0),
(13, NULL, 'Украшения', 'ukrasheniya', 40),
(14, 13, 'Серьги', 'sergi', 0),
(15, 13, 'Кольца', 'kolca', 0),
(16, 13, 'Подвески', 'podveski', 0),
(17, NULL, 'Дерево', 'derevo', 50),
(18, 17, 'Кухонные принадлежности', 'kuhonnye-prinadlezhnosti', 0),
(19, 17, 'Декор', 'dekor', 0),
(20, 17, 'Игрушки', 'igrushki', 0),
(21, NULL, 'Цифровые товары', 'cifrovye-tovary', 60),
(22, 21, 'Шаблоны', 'shablony', 0),
(23, 21, 'Шрифты', 'shrifty', 0),
(24, 21, 'Иконки и графика', 'ikonki-i-grafika', 0),
(25, 21, 'Фото и текстуры', 'foto-i-tekstury', 0);
