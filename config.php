<?php
/**
 * KONFIGURIMI LOKAL (Laragon). Skedar privat, jashtë GitHub me .gitignore
 *
 * 1. Kopjoje këtë skedar dhe quaje config.php (në të njëjtën dosje).
 * 2. Ndrysho vlerat më poshtë me të dhënat e tua.
 *
 * config.php përjashtohet nga GitHub me .gitignore. Mos e publiko kurrë.
 * Këtu ka vetëm vlera shembull, jo të dhëna reale.
 */

// --- Databaza MySQL ---------------------------------------------------
// Në localhost (XAMPP) zakonisht: host=localhost, user=root, pa fjalëkalim.
// Në hostim (InfinityFree / AwardSpace) përdor të dhënat nga paneli i hostimit.
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'restaurant_menu');
define('DB_USER', 'root');
define('DB_PASS', '');

// --- Të dhënat e restorantit (shfaqen te menuja publike) -------------
define('SITE_NAME',    'Furra e Vjetër');
define('SITE_TAGLINE', 'Kuzhinë tradicionale, e gatuar ngadalë në furrë druri.');
define('SITE_HOURS',   'Çdo ditë, 11:00 - 23:00');
define('SITE_ADDRESS', 'Rruga Shembull 12, Prishtinë');
define('SITE_PHONE',   '+383 44 000 000');

// --- Siguria ------------------------------------------------------------
// Kodi që kërkohet vetëm një herë te admin/setup.php për të krijuar adminin.
// Vendos një kod të gjatë dhe unik (min. 8 karaktere). Nëse e lë këtë vlerë
// shembull, setup.php nuk do të punojë.
define('SETUP_KEY', 'laragon-setup-2026');

// true = paneli i adminit hapet vetëm me HTTPS (vendose true në hostim).
// false = lejon HTTP (vetëm për localhost).
define('FORCE_HTTPS', false);

// true = shfaq gabimet PHP (vetëm gjatë zhvillimit, kurrë në hostim).
define('APP_DEBUG', true);
