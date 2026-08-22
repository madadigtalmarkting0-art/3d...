CREATE DATABASE IF NOT EXISTS fabify3d
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE fabify3d;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('previous','graduation','products') NOT NULL,
    title VARCHAR(200) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) DEFAULT 0,
    button_text VARCHAR(100) DEFAULT 'Book Now',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE DATABASE IF NOT EXISTS fabify3d
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE fabify3d;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category ENUM('previous','graduation','products') NOT NULL,
    title VARCHAR(200) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0,
    button_text VARCHAR(100) DEFAULT 'Book Now',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE DATABASE fabify3d
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE fabify3d;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admins (username, password)
VALUES ('admin', SHA2('admin123', 256));

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category ENUM('previous','graduation','printed') NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT,
    customer_name VARCHAR(150) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(150),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE DATABASE IF NOT EXISTS fabify3d
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE fabify3d;

-- =========================
-- ADMIN
-- =========================

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Login:
-- username: admin
-- password: admin123

INSERT INTO admins (username, password)
VALUES (
    'admin',
    SHA2('admin123', 256)
);


-- =========================
-- PROJECTS
-- =========================

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,

    title VARCHAR(255) NOT NULL,

    category ENUM(
        'previous',
        'graduation',
        'printed'
    ) NOT NULL,

    image VARCHAR(255) NOT NULL,

    description TEXT NOT NULL,

    price DECIMAL(10,2) NOT NULL DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
);


-- =========================
-- BOOKINGS
-- =========================

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,

    project_id INT NOT NULL,

    customer_name VARCHAR(150) NOT NULL,

    phone VARCHAR(50) NOT NULL,

    email VARCHAR(150),

    message TEXT,

    status ENUM(
        'new',
        'contacted',
        'completed',
        'cancelled'
    ) DEFAULT 'new',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (project_id)
    REFERENCES projects(id)
    ON DELETE CASCADE
);

  CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  customer_name VARCHAR(255),
  phone VARCHAR(50),
  point VARCHAR(50),
  note TEXT,
  stored_file VARCHAR(255),
  file_size BIGINT,        -- بالبايت
  project_size VARCHAR(100),
  price DECIMAL(10,2),
  status VARCHAR(50) DEFAULT 'New',
  created_at DATETIME
 );

 CREATE DATABASE fabify3d;

USE fabify3d;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
 