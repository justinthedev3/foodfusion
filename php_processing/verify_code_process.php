<?php
require_once '../php_includes/config.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$email = trim($_POST['email'] ?? '');
$verification_code = trim($_POST['verificationCode'] ?? '');

if (empty($email) || empty($verification_code)) {
    json_response(false, "Email and verification code are required.", [], 400);
}
if (strlen($verification_code) !== 6) { 
    json_response(false, "Verification code must be 6 characters long.", [], 400);
}

try {
    $stmt_pending = $pdo->prepare("SELECT * FROM pending_verifications WHERE email = :email AND verification_code = :code");
    $stmt_pending->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt_pending->bindParam(':code', $verification_code, PDO::PARAM_STR);
    $stmt_pending->execute();
    $pending_user = $stmt_pending->fetch();

    if (!$pending_user) {
        json_response(false, "Invalid verification code or email.", [], 400);
    }

    if (strtotime($pending_user['code_expires_at']) < time()) {

        $stmt_delete = $pdo->prepare("DELETE FROM pending_verifications WHERE email = :email");
        $stmt_delete->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt_delete->execute();
        json_response(false, "Verification code has expired. Please register again to receive a new code.", [], 400);
    }

    $default_avatar = 'assets/images/avatars/default_avatar.jpg'; 

    $sql_insert_user = "INSERT INTO users (first_name, last_name, email, password_hash, avatar_url, is_verified, profile_customized_once) 
                        VALUES (:first_name, :last_name, :email, :password_hash, :avatar_url, TRUE, FALSE)";
    $stmt_insert_user = $pdo->prepare($sql_insert_user);
    $stmt_insert_user->bindParam(":first_name", $pending_user['first_name'], PDO::PARAM_STR);
    $stmt_insert_user->bindParam(":last_name", $pending_user['last_name'], PDO::PARAM_STR);
    $stmt_insert_user->bindParam(":email", $pending_user['email'], PDO::PARAM_STR);
    $stmt_insert_user->bindParam(":password_hash", $pending_user['password_hash'], PDO::PARAM_STR);
    $stmt_insert_user->bindParam(":avatar_url", $default_avatar, PDO::PARAM_STR);

    if ($stmt_insert_user->execute()) {
        $user_id = $pdo->lastInsertId();

        $stmt_delete_pending = $pdo->prepare("DELETE FROM pending_verifications WHERE email = :email");
        $stmt_delete_pending->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt_delete_pending->execute();

        $_SESSION["loggedin"] = true;
        $_SESSION["user_id"] = (int)$user_id;
        $_SESSION["user_email"] = $pending_user['email'];
        $_SESSION["user_first_name"] = $pending_user['first_name'];
        $_SESSION["user_last_name"] = $pending_user['last_name'];
        $_SESSION["user_avatar_url"] = $default_avatar;
        $_SESSION["is_admin"] = false; 
        $_SESSION["profile_customized_once"] = false; 

        $avatar_for_js = $default_avatar;
         if ($avatar_for_js && strpos($avatar_for_js, 'http') !== 0) {
            $avatar_for_js = BASE_URL . ltrim($avatar_for_js, '/');
        }
        $loggedInUserInfo = [
            'id' => (int)$user_id,
            'firstName' => $pending_user['first_name'],
            'avatarUrl' => $avatar_for_js,
            'profile_customized_once' => false
        ];

        json_response(true, "Email verified successfully! Your account is created. You are now logged in.", [
            'redirect_url' => BASE_URL . 'customize_profile.php',
            'loggedInUserInfo' => $loggedInUserInfo
        ]);
    } else {
        error_log("User Creation DB Error after verification: " . implode(";", $stmt_insert_user->errorInfo()));
        json_response(false, "An error occurred creating your account after verification. Please try again.", [], 500);
    }

} catch (PDOException $e) {
    error_log("PDOException in verify_code_process: " . $e->getMessage());
    json_response(false, "A database error occurred during verification.", [], 500);
}
?>