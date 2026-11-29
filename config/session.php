<?php

// Detect whether the current request uses HTTPS.
$isSecure = (
    isset($_SERVER["HTTPS"]) &&
    $_SERVER["HTTPS"] !== "off"
);

// Configure session security.
ini_set("session.use_strict_mode", "1");
ini_set("session.use_only_cookies", "1");

session_set_cookie_params([
    "lifetime" => 0,
    "path" => "/",
    "domain" => "",
    "secure" => $isSecure,
    "httponly" => true,
    "samesite" => "Lax"
]);

// Start the session only if it isn't already active.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
