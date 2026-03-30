<?php

define('DB_HOST', 'MySQL-8.0');
define('DB_NAME', 'file_sharing');
define('DB_USER', 'root');
define('DB_PASS', '');

// Пути
define('STORAGE_PATH', __DIR__ . '/storage/');
define('QUEUE_PATH', __DIR__ . '/queue/');
define('LOG_FILE', __DIR__ . '/app.log');


if (!is_dir(STORAGE_PATH)) mkdir(STORAGE_PATH, 0777, true);
if (!is_dir(QUEUE_PATH)) mkdir(QUEUE_PATH, 0777, true);
if (!is_dir(__DIR__ . '/ratelimit/')) mkdir(__DIR__ . '/ratelimit/', 0777, true);


define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST']);
?>