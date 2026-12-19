<?php
require_once '../php_includes/config.php';

// --- Security Check: Ensure POST request ---
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

// --- Input Gathering & Validation ---
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    json_response(false, "Email and password are required.", [], 400);
}

// --- Define Lockout Parameters ---
$max_login_attempts = 3;
$lockout_duration_minutes = 3;

try {
    // --- Fetch User Data ---
    $stmt_user = $pdo->prepare("SELECT id, first_name, last_name, email, password_hash, avatar_url, is_admin, failed_login_attempts, lockout_until, profile_customized_once FROM users WHERE email = :email");
    $stmt_user->bindParam(":email", $email, PDO::PARAM_STR);
    $stmt_user->execute();

    if ($stmt_user->rowCount() === 1) {
        $user = $stmt_user->fetch(PDO::FETCH_ASSOC);

        // --- Check 1: Is the account currently locked? ---
        if ($user['lockout_until'] && strtotime($user['lockout_until']) > time()) {
            $remaining_lockout_time = ceil((strtotime($user['lockout_until']) - time()) / 60);
            json_response(false, "Account locked due to too many failed attempts. Please try again in " . $remaining_lockout_time . " minute(s).", [], 429); // 429 Too Many Requests
        }

        // --- Check 2: Verify the password ---
        if (password_verify($password, $user['password_hash'])) {
            // SUCCESSFUL LOGIN
            
            // Regenerate session ID for security
            if (session_status() == PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }

            // Set all necessary session variables
            $_SESSION["loggedin"] = true;
            $_SESSION["user_id"] = (int)$user["id"];
            $_SESSION["user_email"] = $user["email"];
            $_SESSION["user_first_name"] = $user["first_name"];
            $_SESSION["user_last_name"] = $user["last_name"];
            $_SESSION["user_avatar_url"] = $user["avatar_url"] ?? 'assets/images/avatars/default_avatar.jpg';
            $_SESSION["is_admin"] = (bool)$user["is_admin"];
            $_SESSION["profile_customized_once"] = (bool)$user["profile_customized_once"];

            // Reset failed login attempts in the database
            $stmt_update_success = $pdo->prepare("UPDATE users SET failed_login_attempts = 0, lockout_until = NULL, last_login = NOW() WHERE id = :id");
            $stmt_update_success->bindParam(":id", $user["id"], PDO::PARAM_INT);
            $stmt_update_success->execute();

            // Determine where to redirect the user
            $redirect_url = BASE_URL . 'profile.php'; // Default redirect
            if (isset($_SESSION['redirect_after_login'])) {
                $redirect_url = $_SESSION['redirect_after_login'];
                unset($_SESSION['redirect_after_login']);
            } else if ($_SESSION["profile_customized_once"] === false) {
                $redirect_url = BASE_URL . 'customize_profile.php';
            }

            // Prepare user info to send back to JS for immediate UI update
            $avatar_for_js = $_SESSION["user_avatar_url"];
            if ($avatar_for_js && strpos($avatar_for_js, 'http') !== 0) {
                $avatar_for_js = BASE_URL . ltrim($avatar_for_js, '/');
            }
            $loggedInUserInfo = [
                'id' => (int)$user["id"],
                'firstName' => $user["first_name"],
                'avatarUrl' => $avatar_for_js,
                'profile_customized_once' => (bool)$user["profile_customized_once"]
            ];

            json_response(true, "Login successful! Redirecting...", [
                'redirect_url' => $redirect_url,
                'loggedInUserInfo' => $loggedInUserInfo
            ]);

        } else {
            // FAILED LOGIN (Incorrect Password)
            $current_attempts = (int)$user['failed_login_attempts'] + 1;
            
            if ($current_attempts >= $max_login_attempts) {
                // Lock the account
                $lockout_timestamp = date('Y-m-d H:i:s', time() + ($lockout_duration_minutes * 60));
                $stmt_lock = $pdo->prepare("UPDATE users SET failed_login_attempts = :attempts, lockout_until = :lockout_until WHERE id = :id");
                $stmt_lock->execute([':attempts' => $current_attempts, ':lockout_until' => $lockout_timestamp, ':id' => $user["id"]]);
                json_response(false, "Incorrect password. Your account has been locked for {$lockout_duration_minutes} minutes.", [], 401);
            } else {
                // Increment failed attempts
                $stmt_fail = $pdo->prepare("UPDATE users SET failed_login_attempts = :attempts WHERE id = :id");
                $stmt_fail->execute([':attempts' => $current_attempts, ':id' => $user["id"]]);
                $attempts_left = $max_login_attempts - $current_attempts;
                json_response(false, "Incorrect password. You have {$attempts_left} attempt(s) remaining.", [], 401);
            }
        }
    } else {
        // FAILED LOGIN (Email not found)
        // Use a generic message to prevent email enumeration
        json_response(false, "Incorrect email or password.", [], 401);
    }

} catch (PDOException $e) {
    error_log("PDOException in login_process: " . $e->getMessage());
    json_response(false, "A database error occurred. Please try again later.", [], 500);
}
?>