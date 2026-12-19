<?php
require_once '../php_includes/config.php'; 

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$first_name = trim($_POST['firstName'] ?? '');
$last_name = trim($_POST['lastName'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];
if (empty($first_name)) $errors[] = "First name is required.";
if (empty($last_name)) $errors[] = "Last name is required.";
if (empty($email)) {
    $errors[] = "Email is required.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email format.";
}
if (empty($password)) {
    $errors[] = "Password is required.";
} elseif (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters long.";
}

if (!empty($errors)) {
    json_response(false, implode(" ", $errors), ['errors' => $errors], 400);
}

try {
    $stmt_check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
    $stmt_check->bindParam(":email", $email, PDO::PARAM_STR);
    $stmt_check->execute();

    if ($stmt_check->rowCount() > 0) {
        json_response(false, "This email address is already registered.", [], 409);
    }

    $password_hash = password_hash($password, PASSWORD_ARGON2ID);
    $default_avatar = 'assets/images/avatars/default_avatar.png'; 

    $sql_insert = "INSERT INTO users (first_name, last_name, email, password_hash, avatar_url) 
                   VALUES (:first_name, :last_name, :email, :password_hash, :avatar_url)";
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->bindParam(":first_name", $first_name, PDO::PARAM_STR);
    $stmt_insert->bindParam(":last_name", $last_name, PDO::PARAM_STR);
    $stmt_insert->bindParam(":email", $email, PDO::PARAM_STR);
    $stmt_insert->bindParam(":password_hash", $password_hash, PDO::PARAM_STR);
    $stmt_insert->bindParam(":avatar_url", $default_avatar, PDO::PARAM_STR);

    if ($stmt_insert->execute()) {
        $user_id = $pdo->lastInsertId();
        $default_avatar = 'assets/images/avatars/default_avatar.png'; 

        $_SESSION["loggedin"] = true;
        $_SESSION["user_id"] = (int)$user_id;
        $_SESSION["user_email"] = $email;
        $_SESSION["user_first_name"] = $first_name;
        $_SESSION["user_last_name"] = $last_name;
        $_SESSION["user_avatar_url"] = $default_avatar; 
        $_SESSION["is_admin"] = false;
        $_SESSION["profile_customized_once"] = false;

        $loggedInUserInfo = [
            'id' => (int)$user_id,
            'firstName' => $first_name,
            'avatarUrl' => BASE_URL . ltrim($default_avatar, '/'), 
            'profile_customized_once' => false
        ];

        json_response(true, "Registration successful! You are now logged in.", [
            'redirect_url' => BASE_URL . 'customize_profile.php',
            'loggedInUserInfo' => $loggedInUserInfo 
        ]);
    }  else {
        error_log("Registration DB Error: " . implode(";", $stmt_insert->errorInfo()));
        json_response(false, "An error occurred during registration. Please try again later.", [], 500);
    }

} catch (PDOException $e) {
    error_log("PDOException in register_process: " . $e->getMessage());
    json_response(false, "A database error occurred. Please try again later.", [], 500);
}
?>