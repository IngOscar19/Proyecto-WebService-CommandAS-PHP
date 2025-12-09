-- =====================================================
-- 1. CREACIÓN DE BASE DE DATOS Y TABLAS
-- =====================================================
CREATE DATABASE IF NOT EXISTS `db_restaurant` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_restaurant`;

-- Tabla: Categorías
CREATE TABLE IF NOT EXISTS `category` (
  `idcategory` VARCHAR(36) NOT NULL PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Productos
CREATE TABLE IF NOT EXISTS `products` (
  `idproducts` VARCHAR(36) NOT NULL PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `price` DECIMAL(10,2) NOT NULL,
  `description` TEXT NULL,
  `category_idcategory` VARCHAR(36) NOT NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_idcategory`) REFERENCES `category` (`idcategory`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Ingredientes
CREATE TABLE IF NOT EXISTS `ingredients` (
  `idingredients` VARCHAR(36) NOT NULL PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `extra` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `cost` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `stock` INT NOT NULL DEFAULT 0,
  `required` TINYINT(1) NOT NULL DEFAULT 0,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Productos_Ingredientes
CREATE TABLE IF NOT EXISTS `products_ingredients` (
  `id` VARCHAR(36) NOT NULL PRIMARY KEY,
  `products_idProducts` VARCHAR(36) NOT NULL,
  `ingredients_idingredients` VARCHAR(36) NOT NULL,
  `required` TINYINT(1) NOT NULL DEFAULT 0,
  `extra` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_prod_ingr_product` FOREIGN KEY (`products_idProducts`) REFERENCES `products` (`idproducts`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_prod_ingr_ingredient` FOREIGN KEY (`ingredients_idingredients`) REFERENCES `ingredients` (`idingredients`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Usuarios
CREATE TABLE IF NOT EXISTS `users` (
  `idusers` VARCHAR(36) NOT NULL PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `rol` TINYINT(1) NOT NULL DEFAULT 3 COMMENT '0=admin, 1=cajero, 2=cocinero, 3=cliente',
  `actual_order` VARCHAR(36) NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_users_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Favoritos
CREATE TABLE IF NOT EXISTS `favorites` (
  `idfavorites` VARCHAR(36) NOT NULL PRIMARY KEY,
  `users_idusers` VARCHAR(36) NOT NULL,
  `products_idproducts` VARCHAR(36) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uk_user_product` (`users_idusers`, `products_idproducts`),
  CONSTRAINT `fk_favorites_user` FOREIGN KEY (`users_idusers`) REFERENCES `users` (`idusers`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_favorites_product` FOREIGN KEY (`products_idproducts`) REFERENCES `products` (`idproducts`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Orden
CREATE TABLE IF NOT EXISTS `order` (
  `idorder` VARCHAR(36) NOT NULL PRIMARY KEY,
  `date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total` DECIMAL(10,2) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=pendiente, 1=preparando, 2=lista, 3=entregada, 4=cancelada',
  `origin` VARCHAR(50) NULL,
  `comments` TEXT NULL,
  `client` VARCHAR(100) NOT NULL,
  `users_idusers` VARCHAR(36) NOT NULL,
  `start_order` TIMESTAMP NULL,
  `finish_order` TIMESTAMP NULL,
  `active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_order_user` FOREIGN KEY (`users_idusers`) REFERENCES `users` (`idusers`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Detalles de Orden
CREATE TABLE IF NOT EXISTS `order_details` (
  `idorderdetail` VARCHAR(36) NOT NULL PRIMARY KEY,
  `unit_price` DECIMAL(10,2) NOT NULL,
  `order_type` VARCHAR(50) NULL,
  `comments` TEXT NULL,
  `order_idorder` VARCHAR(36) NOT NULL,
  `products_idproducts` VARCHAR(36) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_order_details_order` FOREIGN KEY (`order_idorder`) REFERENCES `order` (`idorder`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_order_details_product` FOREIGN KEY (`products_idproducts`) REFERENCES `products` (`idproducts`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla: Not Ingredient (Extras/Exclusiones)
CREATE TABLE IF NOT EXISTS `not_ingredient` (
  `idnot_ingredient` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `ingredients_idingredients` VARCHAR(36) NOT NULL,
  `order_details_idorderdetail` VARCHAR(36) NOT NULL,
  `type` TINYINT(1) NOT NULL COMMENT '0=excluir, 1=extra',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_not_ingr_ingredient` FOREIGN KEY (`ingredients_idingredients`) REFERENCES `ingredients` (`idingredients`) ON UPDATE CASCADE,
  CONSTRAINT `fk_not_ingr_order_detail` FOREIGN KEY (`order_details_idorderdetail`) REFERENCES `order_details` (`idorderdetail`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- 2. INSERCIÓN DE DATOS INICIALES (POBLADO)
-- =====================================================

-- --- A. USUARIOS (Contraseña: 'admin123' para todos) ---
INSERT IGNORE INTO `users` (`idusers`, `name`, `email`, `password`, `phone`, `rol`, `active`) VALUES
('user-001', 'Administrador', 'admin@asburger.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1234567890', 0, 1),
('user-002', 'Cajero Principal', 'cajero@asburger.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0987654321', 1, 1),
('user-003', 'Chef Ramsay', 'chef@asburger.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '1122334455', 2, 1),
('user-004', 'Cliente Frecuente', 'cliente@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '5566778899', 3, 1);

-- --- B. CATEGORÍAS ---
INSERT IGNORE INTO `category` (`idcategory`, `name`, `description`) VALUES
('cat-001', 'Hamburguesas', 'Las mejores del condado'),
('cat-002', 'Bebidas', 'Refrescos fríos'),
('cat-003', 'Snacks', 'Papas y complementos');

-- --- C. INGREDIENTES ---
INSERT IGNORE INTO `ingredients` (`idingredients`, `name`, `cost`, `stock`, `active`) VALUES
('ing-001', 'Pan Artesanal', 5.00, 100, 1),
('ing-002', 'Carne Res', 20.00, 100, 1),
('ing-003', 'Queso Americano', 5.00, 100, 1),
('ing-004', 'Lechuga', 2.00, 100, 1),
('ing-005', 'Tomate', 3.00, 100, 1),
('ing-006', 'Tocino', 8.00, 50, 1),
('ing-007', 'Refresco Cola', 15.00, 200, 1),
('ing-008', 'Papas', 10.00, 500, 1);

-- --- D. PRODUCTOS ---
INSERT IGNORE INTO `products` (`idproducts`, `name`, `price`, `description`, `category_idcategory`) VALUES
('prod-001', 'Hamburguesa Clásica', 80.00, 'Carne, queso y vegetales', 'cat-001'),
('prod-002', 'Hamburguesa Bacon', 110.00, 'Con doble tocino crujiente', 'cat-001'),
('prod-003', 'Coca Cola', 25.00, 'Lata 355ml bien fría', 'cat-002'),
('prod-004', 'Papas Fritas', 35.00, 'Orden individual con sal', 'cat-003');

-- --- E. RELACIÓN PRODUCTO-INGREDIENTE ---
INSERT IGNORE INTO `products_ingredients` (`id`, `products_idProducts`, `ingredients_idingredients`, `required`, `extra`) VALUES
('pi-001', 'prod-001', 'ing-001', 1, 0), -- Clásica lleva Pan
('pi-002', 'prod-001', 'ing-002', 1, 0), -- Clásica lleva Carne
('pi-003', 'prod-001', 'ing-003', 1, 0), -- Clásica lleva Queso
('pi-004', 'prod-001', 'ing-006', 0, 15),-- Clásica puede llevar Extra Tocino
('pi-005', 'prod-002', 'ing-006', 1, 0), -- Bacon lleva Tocino de base
('pi-006', 'prod-003', 'ing-007', 1, 0); -- Coca lleva liquido coca

-- --- F. FAVORITOS ---
INSERT IGNORE INTO `favorites` (`idfavorites`, `users_idusers`, `products_idproducts`) VALUES
('fav-001', 'user-004', 'prod-001'); -- Al cliente le gusta la Clásica

-- --- G. ORDEN DE PRUEBA (Para que el Chef vea algo al entrar) ---
-- Status 0 = Pendiente (El chef la debe ver en su pantalla)
INSERT IGNORE INTO `order` (`idorder`, `date`, `total`, `status`, `client`, `users_idusers`) VALUES
('ord-001', NOW(), 115.00, 0, 'Cliente Frecuente', 'user-004');

INSERT IGNORE INTO `order_details` (`idorderdetail`, `unit_price`, `order_type`, `order_idorder`, `products_idproducts`) VALUES
('det-001', 80.00, '1', 'ord-001', 'prod-001'), -- 1 Hamburguesa
('det-002', 35.00, '1', 'ord-001', 'prod-004'); -- 1 Papas