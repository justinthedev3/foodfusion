<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(false, "You must be logged in to post a comment.", [], 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$recipe_id = filter_input(INPUT_POST, 'recipe_id', FILTER_VALIDATE_INT);
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 5]]);
$comment_text = trim($_POST['comment_text'] ?? '');
$user_id = $_SESSION['user_id'];

if (!$recipe_id) {
    json_response(false, "Invalid recipe data was submitted.", [], 400);
}
if (empty($comment_text)) {
    json_response(false, "Comment text cannot be empty.", [], 400);
}

$final_rating = ($rating === false) ? null : $rating;

try {
    $pdo->beginTransaction();

    // Step 1: Insert the new comment
    $sql_insert = "INSERT INTO recipe_comments (recipe_id, user_id, rating, comment_text) VALUES (:recipe_id, :user_id, :rating, :comment_text)";
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->bindParam(':recipe_id', $recipe_id, PDO::PARAM_INT);
    $stmt_insert->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt_insert->bindParam(':rating', $final_rating, $final_rating === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
    $stmt_insert->bindParam(':comment_text', $comment_text, PDO::PARAM_STR);
    $stmt_insert->execute();

    // Step 2: Calculate the new average rating and total rating count
    // This query is now separate and simpler.
    $sql_stats = "SELECT 
                    AVG(rating) as avg_rating, 
                    COUNT(id) as total_ratings 
                  FROM recipe_comments 
                  WHERE recipe_id = :recipe_id AND is_approved = TRUE";
    $stmt_stats = $pdo->prepare($sql_stats);
    $stmt_stats->bindParam(':recipe_id', $recipe_id, PDO::PARAM_INT);
    $stmt_stats->execute();
    $stats = $stmt_stats->fetch(PDO::FETCH_ASSOC);

    // If fetch returns false (no comments), default to 0
    $new_avg_rating = $stats['avg_rating'] ?? 0.00;
    $new_rating_count = $stats['total_ratings'] ?? 0;

    // Step 3: Update the recipes table with the new calculated values
    // This is a much simpler and more reliable UPDATE statement.
    $sql_update = "UPDATE recipes 
                   SET average_rating = :avg_rating, rating_count = :rating_count 
                   WHERE id = :recipe_id";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindParam(':avg_rating', $new_avg_rating); // PDO can handle decimal
    $stmt_update->bindParam(':rating_count', $new_rating_count, PDO::PARAM_INT);
    $stmt_update->bindParam(':recipe_id', $recipe_id, PDO::PARAM_INT);
    $stmt_update->execute();
    
    // If we get here, all queries were successful
    $pdo->commit();

    json_response(true, "Your review has been posted successfully!");

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    error_log("Submit recipe comment Error for user_id {$user_id} on recipe_id {$recipe_id}: " . $e->getMessage());
    json_response(false, "A database error occurred while posting your comment.", [], 500);
}
?>