-- ==========================
-- 1. USERS
-- ==========================

CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Создаём админа
INSERT INTO users (name, email, password, role)
VALUES (
    'admin',
    'admin@gmail.com',
    -- пароль: admin
    '$2y$10$Uo0WZaV59eY0Df0xS3Ux6uFzHoJxE3gC0cC.HQhKpRkC69/iQgUQ6',
    'admin'
);


-- ==========================
-- 2. CATEGORIES
-- ==========================

CREATE TABLE categories (
    id SERIAL PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

INSERT INTO categories (name) VALUES
('Общество'),
('Спорт'),
('Политика'),
('Технологии'),
('Развлечения');


-- ==========================
-- 3. ARTICLES
-- ==========================

CREATE TABLE articles (
    id SERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    text TEXT NOT NULL,
    image_url TEXT,
    category_id INT REFERENCES categories(id) ON DELETE SET NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ==========================
-- 4. COMMENTS
-- ==========================

CREATE TABLE comments (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    article_id INT NOT NULL REFERENCES articles(id) ON DELETE CASCADE,
    parent_id INT REFERENCES comments(id) ON DELETE CASCADE,
    text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ==========================
-- 5. COMMENT LIKES / DISLIKES
-- ==========================

CREATE TABLE comment_likes (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    comment_id INT NOT NULL REFERENCES comments(id) ON DELETE CASCADE,
    value SMALLINT NOT NULL CHECK (value IN (-1, 1)),
    UNIQUE (user_id, comment_id)
);


-- ==========================
-- ГОТОВО
-- ==========================

