<?php
/**
 * Royal Village International Foundation Configuration
 */

// Show errors during development (user can disable this in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'royalcms');
define('DB_USER', 'root');
define('DB_PASS', '');

// Admin Credentials
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', '1234');

// Stripe Credentials (Optional)
define('STRIPE_SECRET_KEY', '');
define('STRIPE_PUBLIC_KEY', '');

// Helper function to establish database connection using PDO
function getDBConnection() {
    $host = DB_HOST;
    $db   = DB_NAME;
    $user = DB_USER;
    $pass = DB_PASS;
    $charset = 'utf8mb4';

    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        return new PDO($dsn, $user, $pass, $options);
    } catch (\PDOException $e) {
        // Output clean connection error if the database isn't imported yet
        die("<div style='font-family:sans-serif;padding:20px;background:#fef2f2;border:1px solid #fee2e2;border-radius:10px;margin:20px;'>
            <h3 style='color:#991b1b;margin-top:0;'>Database Connection Error</h3>
            <p>Could not connect to the database <strong>$db</strong> on host <strong>$host</strong>.</p>
            <p>Please ensure:</p>
            <ol>
                <li>XAMPP is running and MySQL/MariaDB server is started.</li>
                <li>You have imported the <a href='schema.sql' style='color:#7e22ce;font-weight:bold;'>schema.sql</a> file via phpMyAdmin or your MySQL CLI.</li>
            </ol>
            <p style='font-size:12px;color:#6b7280;margin-bottom:0;'>Error Details: " . htmlspecialchars($e->getMessage()) . "</p>
        </div>");
    }
}

// Session helper for admin authentication
function startAdminSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function checkAdminAuth() {
    startAdminSession();
    if (!isset($_SESSION['rvif_admin']) || $_SESSION['rvif_admin'] !== true) {
        header('Location: /ROYALCMS/admin/login.php');
        exit;
    }
}
