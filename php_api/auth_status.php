<?php

require_once '../php_includes/config.php'; 

header('Content-Type: application/json');

$response = [
    'loggedIn' => false,
    'userInfo' => null
];

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true && isset($_SESSION["user_id"])) {
    $response['loggedIn'] = true;
    $avatar = $_SESSION["user_avatar_url"] ?? 'assets/images/avatars/default_avatar.jpg';

    if ($avatar && strpos($avatar, 'http') !== 0) {
        $avatar = BASE_URL . ltrim($avatar, '/');
    }

    $response['userInfo'] = [
        'id' => (int)$_SESSION["user_id"],
        'firstName' => $_SESSION["user_first_name"] ?? 'User',

        'email' => $_SESSION["user_email"] ?? '', 
        'avatarUrl' => $avatar,
        'isAdmin' => (bool)($_SESSION["is_admin"] ?? false),
        'profile_customized_once' => (bool)($_SESSION["profile_customized_once"] ?? false) 
    ];
}

echo json_encode($response);
exit;
?>