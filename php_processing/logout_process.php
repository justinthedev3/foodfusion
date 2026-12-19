<?php
// Include config to access session and functions
require_once '../php_includes/config.php';

// Unset all of the session variables.
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie.
// This is a robust way to ensure the session is gone.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session.
session_destroy();

// Always send a JSON response, because this script is only called by our AJAX function.
// The redirect will be handled by the JavaScript that receives this response.
json_response(true, "Logout successful. Redirecting...", [
    'redirect_url' => BASE_URL . 'index.php'
]);
?>