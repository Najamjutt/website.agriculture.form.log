<?php

// ================= DATABASE CONFIG =================
define('DB_HOST', 'localhost');
define('DB_NAME', 'farmlog_db');
define('DB_USER', 'root');
define('DB_PASS', '');


// ================= SESSION START =================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// ================= DATABASE CONNECTION =================
function getDB() {

    static $pdo = null;

    if ($pdo === null) {

        try {

            $pdo = new PDO(

                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",

                DB_USER,

                DB_PASS,

                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );

        } catch (PDOException $e) {

            jsonResponse(false, 'Database connection failed: ' . $e->getMessage());
        }
    }

    return $pdo;
}


// ================= CHECK LOGIN =================
function isLoggedIn() {

    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}


// ================= REQUIRE LOGIN =================
function requireLogin() {

    if (!isLoggedIn()) {

        jsonResponse(false, 'Please login first.');
    }
}


// ================= JSON RESPONSE =================
function jsonResponse($success, $message, $data = []) {

    header('Content-Type: application/json');

    echo json_encode([

        'success' => $success,

        'message' => $message,

        'data' => $data

    ]);

    exit;
}

?>