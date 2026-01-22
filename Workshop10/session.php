<?php
// Configure secure session cookie parameters
session_set_cookie_params([
    'lifetime' => 0,              // Session ends when browser closes
    'path' => '/',
    'domain' => '',               // Default: current domain
    'secure' => isset($_SERVER['HTTPS']), // Only send over HTTPS
    'httponly' => true,           // Prevent JavaScript access
    'samesite' => 'Lax'           // Helps mitigate CSRF
]);

session_start();
?>
