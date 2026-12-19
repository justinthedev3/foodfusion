<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(true, "User not logged in.", ['liked' => false]);
}

header('Content-Type: application/json');

$post_id = filter_input(INPUT_GET, 'post_id', FILTER_VALIDATE_INT);
$user_id = $_SESSION['user_id'];

if (!$post_id) {
    json_response(false, "Invalid post ID.", [], 400);
}

try {
    $sql_check = "SELECT 1 FROM community_post_likes WHERE user_id = :user_id AND post_id = :post_id LIMIT 1";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([':user_id' => $user_id, ':post_id' => $post_id]);
    
    $is_liked = $stmt_check->fetchColumn() !== false;

    json_response(true, "Status fetched.", ['liked' => $is_liked]);

} catch (PDOException $e) {
    error_log("Check like status Error on post_id {$post_id}: " . $e->getMessage());
    json_response(false, "Could not check like status.", [], 500);
}
?>