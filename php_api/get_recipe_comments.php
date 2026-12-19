<?php
// No whitespace or characters before this line
require_once '../php_includes/config.php';

// Set the content type header to JSON for all responses
header('Content-Type: application/json');

// Get the recipe_id from the URL and validate it
$recipe_id = filter_input(INPUT_GET, 'recipe_id', FILTER_VALIDATE_INT);

if (!$recipe_id) {
    // Use the json_response function from functions.php to send an error and exit
    json_response(false, "A valid Recipe ID is required.", [], 400);
}

try {
    // The SQL query to fetch comments and join with users to get author details
    $sql = "SELECT 
                rc.id, 
                rc.rating, 
                rc.comment_text, 
                rc.created_at,
                u.first_name, 
                u.last_name, 
                u.avatar_url
            FROM 
                recipe_comments rc
            JOIN 
                users u ON rc.user_id = u.id
            WHERE 
                rc.recipe_id = :recipe_id AND rc.is_approved = TRUE
            ORDER BY 
                rc.created_at DESC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':recipe_id', $recipe_id, PDO::PARAM_INT);
    $stmt->execute();
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Loop through the results to create absolute URLs for avatars
    if ($comments) {
        foreach ($comments as &$comment) { // Use a reference '&' to modify the array directly
            if ($comment['avatar_url'] && strpos($comment['avatar_url'], 'http') !== 0) {
                // Prepend BASE_URL if the path is relative
                $comment['avatar_url'] = BASE_URL . ltrim($comment['avatar_url'], '/');
            } elseif (!$comment['avatar_url']) {
                // Provide a default avatar if none is set
                $comment['avatar_url'] = BASE_URL . 'assets/images/avatars/default_avatar.jpg';
            }
        }
        unset($comment); // Unset the reference after the loop
    }

    // Use the json_response function to send a successful response
    json_response(true, "Comments fetched successfully.", ['comments' => $comments]);

} catch (PDOException $e) {
    // If there's a database error, log it and send a generic error response
    error_log("API Error in get_recipe_comments.php: " . $e->getMessage());
    json_response(false, "A database error occurred while fetching comments.", [], 500);
}
?>