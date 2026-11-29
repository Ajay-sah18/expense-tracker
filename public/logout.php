<?php

require_once __DIR__ . "/../config/session.php";

// Only allow POST requests.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Verify the CSRF token.
$submittedToken = $_POST["csrf_token"] ?? "";

if (
    !is_string($submittedToken) ||
    !hash_equals($_SESSION["csrf_token"] ?? "", $submittedToken)
) {
    http_response_code(403);
    exit("Invalid form submission. Please try again.");
}

// Clear all session variables
$_SESSION = [];

// Remove the session cookie from the browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(session_name(), "", [
        "expires" => time() - 42000,
        "path" => $params["path"],
        "domain" => $params["domain"],
        "secure" => $params["secure"],
        "httponly" => $params["httponly"],
        "samesite" => $params["samesite"] ?? "Lax"
    ]);
}

// Destroy the session on the server
session_destroy();

// Redirect to login
header("Location: /auth/login.php");
exit;
