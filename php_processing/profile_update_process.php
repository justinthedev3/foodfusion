<?php
require_once '../php_includes/config.php'; 

if (!is_logged_in()) {
    json_response(false, "You must be logged in to update your profile.", [], 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$user_id = $_SESSION['user_id'];
$current_user_email = $_SESSION['user_email']; 

$username = trim($_POST['username'] ?? '');
$bio = trim($_POST['bio'] ?? '');
$location = trim($_POST['location'] ?? '');
$website_url = trim($_POST['website_url'] ?? '');
$is_initial_customization = isset($_POST['is_initial_customization']) && $_POST['is_initial_customization'] === 'true';

$first_name = trim($_POST['firstName'] ?? $_SESSION['user_first_name']); 
$last_name = trim($_POST['lastName'] ?? $_SESSION['user_last_name']);   

$current_password = $_POST['currentPassword'] ?? '';
$new_password = $_POST['newPassword'] ?? '';
$confirm_password = $_POST['confirmPassword'] ?? '';

$errors = [];
$update_fields = [];
$params = [':user_id' => $user_id];

if (!empty($username)) {
    if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
        $errors[] = "Username can only contain letters, numbers, and underscores (3-30 characters).";
    } else {

        $stmt_usr = $pdo->prepare("SELECT id FROM users WHERE username = :username AND id != :user_id");
        $stmt_usr->execute([':username' => $username, ':user_id' => $user_id]);
        if ($stmt_usr->fetch()) {
            $errors[] = "Username already taken. Please choose another.";
        } else {
            $update_fields[] = "username = :username";
            $params[':username'] = $username;
        }
    }
} elseif (isset($_POST['username']) && empty($username)) { 
    $update_fields[] = "username = NULL";
}

if (isset($_POST['firstName']) && empty($first_name)) $errors[] = "First name cannot be empty."; else if (isset($_POST['firstName'])) { $update_fields[] = "first_name = :first_name"; $params[':first_name'] = $first_name; }
if (isset($_POST['lastName']) && empty($last_name)) $errors[] = "Last name cannot be empty."; else if (isset($_POST['lastName'])) { $update_fields[] = "last_name = :last_name"; $params[':last_name'] = $last_name; }

if (isset($_POST['bio'])) { $update_fields[] = "bio = :bio"; $params[':bio'] = $bio; }
if (isset($_POST['location'])) { $update_fields[] = "location = :location"; $params[':location'] = $location; }

if (isset($_POST['website_url'])) {
    if (!empty($website_url) && !filter_var($website_url, FILTER_VALIDATE_URL)) {
        $errors[] = "Invalid website URL format.";
    } else {
        $update_fields[] = "website_url = :website_url";
        $params[':website_url'] = !empty($website_url) ? $website_url : null;
    }
}

if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == UPLOAD_ERR_OK) {
    $upload_result = handle_file_upload($_FILES['avatar'], 'avatars/', ['image/jpeg', 'image/png', 'image/gif'], 1 * 1024 * 1024); 
    if ($upload_result['success']) {
        $update_fields[] = "avatar_url = :avatar_url";
        $params[':avatar_url'] = $upload_result['filepath_url']; 
        $_SESSION['user_avatar_url'] = $upload_result['filepath_url']; 
    } else {
        $errors[] = "Avatar upload failed: " . $upload_result['message'];
    }
}

if (!empty($new_password)) {
    if (empty($current_password)) {
        $errors[] = "Current password is required to change your password.";
    }
    if (strlen($new_password) < 8) {
        $errors[] = "New password must be at least 8 characters long.";
    }
    if ($new_password !== $confirm_password) {
        $errors[] = "New passwords do not match.";
    }

    if (empty($errors)) { 
        $stmt_pass = $pdo->prepare("SELECT password_hash FROM users WHERE id = :user_id");
        $stmt_pass->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt_pass->execute();
        $user_data = $stmt_pass->fetch();

        if ($user_data && password_verify($current_password, $user_data['password_hash'])) {
            $new_password_hash = password_hash($new_password, PASSWORD_ARGON2ID);
            $update_fields[] = "password_hash = :password_hash";
            $params[':password_hash'] = $new_password_hash;
        } else {
            $errors[] = "Incorrect current password.";
        }
    }
}

if (!empty($errors)) {
    json_response(false, implode(" ", $errors), ['errors' => $errors], 400);
}

if (empty($update_fields) && !(isset($_FILES['avatar']) && $_FILES['avatar']['error'] == UPLOAD_ERR_OK) && empty($new_password) && !$is_initial_customization) {
    json_response(true, "No changes detected to update.", ['redirect_url' => BASE_URL . 'profile.php']); 
}

if ($is_initial_customization) {
    $update_fields[] = "profile_customized_once = TRUE";
    $_SESSION["profile_customized_once"] = true; 
}

try {
    if (!empty($update_fields)) {
        $sql_update = "UPDATE users SET " . implode(", ", $update_fields) . " WHERE id = :user_id";
        $stmt_update = $pdo->prepare($sql_update);
        $stmt_update->execute($params);
    }

    if(isset($params[':first_name'])) $_SESSION['user_first_name'] = $params[':first_name'];
    if(isset($params[':last_name'])) $_SESSION['user_last_name'] = $params[':last_name'];

    $redirect_url = $is_initial_customization ? (BASE_URL . 'profile.php') : (BASE_URL . 'profile.php#personal-info');
    json_response(true, "Profile updated successfully!", ['redirect_url' => $redirect_url]);

} catch (PDOException $e) {
    error_log("PDOException in profile_update_process: " . $e->getMessage());
    json_response(false, "A database error occurred while updating your profile.", [], 500);
}
?>