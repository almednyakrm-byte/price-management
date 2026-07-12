CREATE TABLE users (
  id INT AUTO_INCREMENT,
  username VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('guest', 'user', 'admin') NOT NULL DEFAULT 'guest',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY (email)
);

CREATE TABLE providers (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  address VARCHAR(255),
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE products (
  id INT AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  description TEXT,
  price DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
);

CREATE TABLE invoices (
  id INT AUTO_INCREMENT,
  provider_id INT NOT NULL,
  product_id INT NOT NULL,
  total DECIMAL(10, 2) NOT NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  FOREIGN KEY (provider_id) REFERENCES providers(id),
  FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE user_permissions (
  user_id INT NOT NULL,
  permission VARCHAR(255) NOT NULL,
  PRIMARY KEY (user_id, permission),
  FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (username, email, password, role) VALUES
('admin', 'admin@example.com', '$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

INSERT INTO providers (name) VALUES
('Provider 1'),
('Provider 2'),
('Provider 3');

INSERT INTO products (name, price) VALUES
('Product 1', 10.99),
('Product 2', 9.99),
('Product 3', 12.99);

INSERT INTO user_permissions (user_id, permission) VALUES
(1, 'index'),
(1, 'list_providers'),
(1, 'list_products'),
(1, 'list_invoices'),
(1, 'create_invoice'),
(1, 'view_invoice'),
(1, 'login'),
(1, 'register');

CREATE INDEX idx_users_email ON users (email);
CREATE INDEX idx_invoices_provider_id ON invoices (provider_id);
CREATE INDEX idx_invoices_product_id ON invoices (product_id);