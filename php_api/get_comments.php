<?php
// File: php_api/get_comments.php
require_once '../php_includes/config.php';

header('Content-Type: application/json');

// Determine if we are fetching for a recipe or a community post
$recipe_id = filter_input(INPUT_GET, 'recipe_id', FILTER_VALIDATE_INT);
$post_id = filter_input(INPUT_GET, 'post_id', FILTER_VALIDATE_INT);

if (!$recipe_id && !$post_id) {
    json_response(false, "A valid recipe_id or post_id is required.", [], 400);
}

// Prepare the query based on the type of ID provided
if ($recipe_id) {
    $table_name = 'recipe_comments';
    $id_column = 'recipe_id';
    $id_value = $recipe_id;
    // Recipe comments can have ratings
    $sql = "SELECT c.*, u.first_name, u.last_name, u.avatar_url 
            FROM `{$table_name}` c 
            JOIN `users` u ON c.user_id = u.id 
            WHERE c.`{$id_column}` = :id AND c.is_approved = TRUE 
            ORDER BY c.created_at ASC";
} else {
    $table_name = 'community_post_comments';
    $id_column = 'post_id';
    $id_value = $post_id;
    // Community post comments do not have ratings in this schema
    $sql = "SELECT c.*, u.first_name, u.last_name, u.avatar_url 
            FROM `{$table_name}` c 
            JOIN `users` u ON c.user_id = u.id 
            WHERE c.`{$id_column}` = :id AND c.is_approved = TRUE 
            ORDER BY c.created_at ASC";
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id_value, PDO::PARAM_INT);
    $stmt->execute();
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Process comments to create full avatar URLs
    if ($comments) {
        foreach ($comments as &$comment) { // Use reference to modify
            if ($comment['avatar_url'] && strpos($comment['avatar_url'], 'http') !== 0) {
                $comment['avatar_url'] = BASE_URL . ltrim($comment['avatar_url'], '/');
            } elseif (!$comment['avatar_url']) {
                $comment['avatar_url'] = BASE_URL . 'assets/images/avatars/default_avatar.jpg';
            }
        }
    }

    json_response(true, "Comments fetched successfully.", ['comments' => $comments]);

} catch (PDOException $e) {
    error_log("API get_comments Error: " . $e->getMessage());
    json_response(false, "Database error while fetching comments.", [], 500);
}
?>