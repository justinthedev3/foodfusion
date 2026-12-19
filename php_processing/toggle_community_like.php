<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(false, "You must be logged in to like a post.", [], 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$post_id = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
$user_id = $_SESSION['user_id'] ?? null;

if (!$post_id || !$user_id) {
    json_response(false, "Invalid post or user data.", [], 400);
}

try {
    // Check if the post actually exists before doing anything else
    $stmt_post_exists = $pdo->prepare("SELECT id FROM community_posts WHERE id = :post_id");
    $stmt_post_exists->execute([':post_id' => $post_id]);
    if ($stmt_post_exists->fetch() === false) {
        json_response(false, "The post you are trying to like does not exist.", [], 404);
    }

    $pdo->beginTransaction();

    // Check if the user has already liked this post
    $sql_check = "SELECT user_id FROM community_post_likes WHERE user_id = :user_id AND post_id = :post_id";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([':user_id' => $user_id, ':post_id' => $post_id]);
    
    $is_already_liked = $stmt_check->fetch();

    if ($is_already_liked) {
        // UNLIKE: Delete the record
        $sql_toggle = "DELETE FROM community_post_likes WHERE user_id = :user_id AND post_id = :post_id";
        $liked_status = false;
    } else {
        // LIKE: Insert a record
        $sql_toggle = "INSERT INTO community_post_likes (user_id, post_id) VALUES (:user_id, :post_id)";
        $liked_status = true;
    }

    $stmt_toggle = $pdo->prepare($sql_toggle);
    $stmt_toggle->execute([':user_id' => $user_id, ':post_id' => $post_id]);

    // First, calculate the new like count
    $stmt_get_count = $pdo->prepare("SELECT COUNT(*) FROM community_post_likes WHERE post_id = :post_id");
    $stmt_get_count->execute([':post_id' => $post_id]);
    $new_like_count = (int)$stmt_get_count->fetchColumn();

    // Now, perform a simple, direct UPDATE on the community_posts table
    $sql_update_count = "UPDATE community_posts SET like_count = :like_count WHERE id = :post_id";
    $stmt_update_count = $pdo->prepare($sql_update_count);
    $stmt_update_count->execute([
        ':like_count' => $new_like_count,
        ':post_id' => $post_id
    ]);

    $pdo->commit();

    json_response(true, "Action successful.", [
        'liked' => $liked_status,
        'newLikeCount' => $new_like_count
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    // This is the block that is being triggered
    error_log("Toggle Like Error on post_id {$post_id} by user_id {$user_id}: " . $e->getMessage());
    json_response(false, "A database error occurred.", [], 500);
}
?>