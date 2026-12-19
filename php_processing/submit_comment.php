<?php
// File: php_processing/submit_comment.php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(false, "You must be logged in to post a comment.", [], 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$user_id = $_SESSION['user_id'];
$recipe_id = filter_input(INPUT_POST, 'recipe_id', FILTER_VALIDATE_INT);
$post_id = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
$comment_text = trim($_POST['commentText'] ?? '');
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);

if (!$recipe_id && !$post_id) {
    json_response(false, "A valid recipe_id or post_id is required.", [], 400);
}
if (empty($comment_text)) {
    json_response(false, "Comment text cannot be empty.", [], 400);
}
if ($recipe_id && $rating === false) {
    // Rating is required for recipe comments but not for community posts in this schema
    // Set to null if not provided or invalid
    $rating = null;
}

try {
    $pdo->beginTransaction(); // Start a transaction

    if ($recipe_id) {
        $sql = "INSERT INTO recipe_comments (recipe_id, user_id, rating, comment_text, is_approved) 
                VALUES (:item_id, :user_id, :rating, :comment_text, TRUE)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
    } else {
        $sql = "INSERT INTO community_post_comments (post_id, user_id, comment_text, is_approved) 
                VALUES (:item_id, :user_id, :comment_text, TRUE)";
        $stmt = $pdo->prepare($sql);
    }

    $id_value = $recipe_id ?: $post_id;
    $stmt->bindParam(':item_id', $id_value, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':comment_text', $comment_text, PDO::PARAM_STR);
    $stmt->execute();
    $new_comment_id = $pdo->lastInsertId();

    // If it was a recipe comment with a rating, update the recipe's average rating and count
    if ($recipe_id && $rating) {
        $update_sql = "UPDATE recipes SET 
                        rating_count = (SELECT COUNT(*) FROM recipe_comments WHERE recipe_id = :recipe_id AND is_approved = TRUE),
                        average_rating = (SELECT AVG(rating) FROM recipe_comments WHERE recipe_id = :recipe_id AND rating IS NOT NULL AND is_approved = TRUE)
                       WHERE id = :recipe_id";
        $update_stmt = $pdo->prepare($update_sql);
        $update_stmt->bindParam(':recipe_id', $recipe_id, PDO::PARAM_INT);
        $update_stmt->execute();
    }
    
    // If it was a community post comment, you could increment a comment_count field if you add one

    $pdo->commit(); // Commit all changes

    json_response(true, "Your comment has been posted successfully!");

} catch (PDOException $e) {
    $pdo->rollBack(); // Roll back changes on error
    error_log("Submit Comment Error: " . $e->getMessage());
    json_response(false, "A database error occurred while posting your comment.", [], 500);
}
?>