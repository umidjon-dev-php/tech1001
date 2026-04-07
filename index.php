<?php

/**
 * Laravel Subdirectory Bootstrap
 * 
 * Forwards requests from /bot/tech1001/ to Laravel's public/index.php
 * with corrected server variables for proper routing.
 */

// Fix SCRIPT_NAME so Laravel computes the correct base URL
$_SERVER['SCRIPT_NAME'] = '/bot/tech1001/index.php';
$_SERVER['PHP_SELF'] = '/bot/tech1001/index.php';
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/index.php';

// Change working directory to public/
chdir(__DIR__ . '/public');

// Include the real Laravel entry point
require __DIR__ . '/public/index.php';
