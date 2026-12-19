<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(false, "Unauthorized", [], 401);
}

header('Content-Type: application/json');
$user_id = $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, username, email, avatar_url, bio, location, website_url, profile_customized_once FROM users WHERE id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user_profile = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user_profile) {
        // Ensure avatar URL is absolute
        if ($user_profile['avatar_url'] && strpos($user_profile['avatar_url'], 'http') !== 0) {
            $user_profile['avatar_url'] = BASE_URL . ltrim($user_profile['avatar_url'], '/');
        } elseif (!$user_profile['avatar_url']) {
            $user_profile['avatar_url'] = BASE_URL . 'assets/images/avatars/default_avatar.jpg';
        }
        json_response(true, "Profile data fetched.", ['profile' => $user_profile]);
    } else {
        json_response(false, "User profile not found.", [], 404);
    }

} catch (PDOException $e) {
    error_log("API get_user_profile Error: " . $e->getMessage());
    json_response(false, "Database error fetching profile.", [], 500);
}
?>