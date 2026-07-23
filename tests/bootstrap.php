<?php
/**
 * PHPUnit bootstrap for Deenz Organics.
 *
 * Loads the Composer autoloader and the include-based "modules" under test.
 * `includes/db.php` performs top-level side effects (defining DB constants,
 * attempting a PDO connection, and starting a session). In the CLI/test
 * environment the PDO connection fails gracefully and is caught, leaving
 * `$pdo` as null, so the file can be safely loaded here for testing its
 * helper functions.
 */

error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

// Start the session before including db.php so that CSRF helpers work
// deterministically and no "headers already sent" warning is emitted.
if (session_status() === PHP_SESSION_NONE) {
    @session_start();
}

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/reviews_data.php';
