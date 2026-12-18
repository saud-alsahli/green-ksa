<?php
/* ---------- Database settings (XAMPP/WAMP defaults) ---------- */
define('DB_HOST', getenv('GREEN_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('GREEN_DB_PORT') ?: '3306');
define('DB_NAME', getenv('GREEN_DB_NAME') ?: 'green_ksa');
define('DB_USER', getenv('GREEN_DB_USER') ?: 'root');
define('DB_PASS', getenv('GREEN_DB_PASS') !== false ? getenv('GREEN_DB_PASS') : '');

define('SITE_NAME', 'Green KSA');
define('SITE_TAGLINE', 'Sustainability & Vision 2030');
