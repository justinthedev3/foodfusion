<?php
require_once '../php_includes/config.php';

// Security Check 1: Ensure user is logged in
if (!is_logged_in()) {
    json_response(false, "You must be logged in to post a comment.", [], 401);
}

// Security Check 2: Ensure the request is a POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

// Get and validate the input data
$post_id = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
$comment_text = trim($_POST['comment_text'] ?? '');
$user_id = $_SESSION['user_id'];

// Validation Checks
if (!$post_id) {
    json_response(false, "Invalid post data was submitted.", [], 400);
}
if (empty($comment_text)) {
    json_response(false, "Comment text cannot be empty.", [], 400);
}

try {
    // Wrap in a transaction to ensure both INSERT and UPDATE succeed or fail together
    $pdo->beginTransaction();

    // Step 1: Insert the new comment into the `community_post_comments` table
    $sql_insert = "INSERT INTO community_post_comments (post_id, user_id, comment_text) VALUES (:post_id, :user_id, :comment_text)";
    $stmt_insert = $pdo->prepare($sql_insert);
    $stmt_insert->bindParam(':post_id', $post_id, PDO::PARAM_INT);
    $stmt_insert->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt_insert->bindParam(':comment_text', $comment_text, PDO::PARAM_STR);
    $stmt_insert->execute();

    // Step 2: Get the new total count of approved comments for this post
    $sql_count = "SELECT COUNT(id) FROM community_post_comments WHERE post_id = :post_id AND is_approved = TRUE";
    $stmt_count = $pdo->prepare($sql_count);
    $stmt_count->bindParam(':post_id', $post_id, PDO::PARAM_INT);
    $stmt_count->execute();
    $new_comment_count = (int)$stmt_count->fetchColumn();

    // Step 3: Update the `comment_count` in the `community_posts` table
    // This uses the new `comment_count` column we added.
    $sql_update = "UPDATE community_posts SET comment_count = :comment_count WHERE id = :post_id";
    $stmt_update = $pdo->prepare($sql_update);
    $stmt_update->bindParam(':comment_count', $new_comment_count, PDO::PARAM_INT);
    $stmt_update->bindParam(':post_id', $post_id, PDO::PARAM_INT);
    $stmt_update->execute();
    
    // If we get here, all queries were successful, so we commit the transaction
    $pdo->commit();

    json_response(true, "Your comment has been posted successfully!");

} catch (PDOException $e) {
    // If any part of the transaction failed, roll it back
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    
    // Log the detailed error for you to see
    error_log("Submit community comment Error for user_id {$user_id} on post_id {$post_id}: " . $e->getMessage());
    
    // Send a generic error to the user
    json_response(false, "A database error occurred while posting your comment.", [], 500);
}
?>