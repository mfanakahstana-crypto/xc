<?php
// Database Configuration
define(constant_name: 'DB_HOST', value: 'localhost');
define(constant_name: 'DB_USER', value: 'mobieaexpertadmin');
define(constant_name: 'DB_PASS', value: 'mobieaadmin2003');
define(constant_name: 'DB_NAME', value: 'mobiea');

// Site Configuaration
define(constant_name: 'SITE_URL', value: 'https://mobieaexpert.com');
define(constant_name: 'SITE_NAME', value: 'Mobi EA Expert Admin');

// Upload Configuaration
define(constant_name: 'UPLOAD_DIR', value: __DIR__ . '/uploads/');
define(constant_name: 'MAX_FILE_SIZE', value: 5 * 1024 * 1024); //5MB
define(constant_name: 'ALLOWED_EXTENSIONS', value: ['ex4', 'ex5']);

// Session Confiquaration
ini_set(option: 'session.cookie_httponly', value: 1);
ini_set(option: 'session.use_only_cookies', value: 1);
ini_set(option: 'session.cookie_secure', value: 1);

// Timezone
date_default_timezone_set(timezoneId: 'Africa/Johannesburg');

// Error Reporting
error_reporting(error_level: (E_ALL));
ini_set(option: 'display_errors', value: 1);

// Database Connection Function
function getDBConnection(): mysqli {
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli(hostname: DB_HOST, username: DB_USER, password: DB_PASS, database: DB_NAME);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset(charset: "utf8mb4");
    }
    
    return $conn;
}

// Sanitization Functions
function sanitizeInput($data): string {
    $data = trim(string: $data);
    $data = stripslashes(string: $data);
    $data = htmlspecialchars(string: $data, flags: ENT_QUOTES, encoding: 'UTF-8');
    return $data;
}

// Check if user is logged in
function isLoggedIn(): bool {
    return isset($_SESSION['admin_id']);
}

// Require login
function requireLogin(): void {
    if (!isLoggedIn()) {
        header(header: "Location: login.php");
        exit();
    }
}

// File upload validation
function validateFileUpload($file): array {
    $errors = [];
    
    if ($file['error'] !== UPLOAD_ERR_OK && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $errors[] = "File upload error";
        return $errors;
    }
    
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return $errors; // No file uploaded, which is okay
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        $errors[] = "File size must be less than " . (MAX_FILE_SIZE / 1024 / 1024) . "7MB";
    }
    
    $extension = strtolower(string: pathinfo(path: $file['name'], flags: PATHINFO_EXTENSION));
    if (!in_array(needle: $extension, haystack: ALLOWED_EXTENSIONS)) {
        $errors[] = "Only " . implode(separator: ", ", array: ALLOWED_EXTENSIONS) . " files are allowed";
    }
    
    return $errors;
}
?>

