-- =====================================================================
-- Menu digjitale për restorant - struktura e databazës + të dhëna demo
-- Shkolla Digjitale, PHP dhe MySQL
--
-- UDHËZIM: Zgjidhe më parë databazën në phpMyAdmin, pastaj përdor
-- "Import" dhe zgjidh këtë skedar. Skedari NUK krijon databazën, sepse
-- hostimet falas e krijojnë atë nga paneli i tyre.
--
-- KUJDES: Skedari fshin tabelat categories, menu_items dhe admins nëse
-- ekzistojnë (DROP TABLE). Mos e importo përsëri mbi një menu aktive.
--
-- Tabela admins krijohet BOSH. Nuk ka llogari apo fjalëkalime në këtë
-- skedar. Llogaria e adminit krijohet nga admin/setup.php.
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS menu_items;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS admins;

SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- categories: id, name
-- ---------------------------------------------------------------------
CREATE TABLE categories (
  id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(80)  NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- menu_items: id, category_id, name, description, price
-- category_id lidhet me categories.id (çelës i huaj)
-- ---------------------------------------------------------------------
CREATE TABLE menu_items (
  id          INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  category_id INT UNSIGNED  NOT NULL,
  name        VARCHAR(120)  NOT NULL,
  description VARCHAR(255)  NOT NULL DEFAULT '',
  price       DECIMAL(8,2)  NOT NULL,
  PRIMARY KEY (id),
  KEY idx_menu_items_category (category_id),
  CONSTRAINT fk_menu_items_category
    FOREIGN KEY (category_id) REFERENCES categories (id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT chk_menu_items_price CHECK (price >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- admins: id, username, password_hash (bosh, pa llogari reale)
-- ---------------------------------------------------------------------
CREATE TABLE admins (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username      VARCHAR(50)  NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Të dhëna demo: 4 kategori
-- ---------------------------------------------------------------------
INSERT INTO categories (id, name) VALUES
  (1, 'Paraushqime'),
  (2, 'Pjata kryesore'),
  (3, 'Ëmbëlsira'),
  (4, 'Pije');

-- ---------------------------------------------------------------------
-- Të dhëna demo: 12 artikuj (çmimet janë në euro)
-- ---------------------------------------------------------------------
INSERT INTO menu_items (category_id, name, description, price) VALUES
  (1, 'Sallatë Shope',            'Domate, kastravec, speca të pjekur dhe djathë i bardhë i grirë, me vaj ulliri.', 3.80),
  (1, 'Pite me spinaq',           'Petë të holla të pjekura në furrë, me spinaq dhe gjizë.', 3.00),
  (1, 'Djathë i pjekur me mjaltë','Djathë i pjekur në prush, me mjaltë mali dhe arra.', 4.50),

  (2, 'Qebapa me lepinje',        'Dhjetë qebapa të pjekura në skarë, me qepë të freskët dhe kajmak.', 6.50),
  (2, 'Tavë kosi',                'Mish qengji i gatuar ngadalë, me salcë kosi dhe vezë, e pjekur në furrë.', 8.90),
  (2, 'Biftek viçi',             'Biftek 250 g me perime të pjekura dhe salcë me piper të zi.', 14.50),

  (3, 'Bakllavë',                 'Petë të holla me arra dhe shurup të lehtë me limon.', 3.00),
  (3, 'Trileçe',                  'Biskotë e njomur në tri lloje qumështi, me karamel.', 3.50),
  (3, 'Revani',                   'Kek me smërrë, i njomur në shurup dhe i shoqëruar me krem.', 2.80),

  (4, 'Kafe espreso',             'Kafe e përzier me aromë të plotë.', 1.20),
  (4, 'Limonadë shtëpie',         'Limon i shtrydhur, nenexhik dhe pak mjaltë.', 2.80),
  (4, 'Çaj mali',                 'Çaj i nxehtë me bimë të thara nga bjeshkët.', 1.50);
