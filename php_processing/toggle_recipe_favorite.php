<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(false, "You must be logged in to save favorites.", [], 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$recipe_id = filter_input(INPUT_POST, 'recipe_id', FILTER_VALIDATE_INT);
$user_id = $_SESSION['user_id'];

if (!$recipe_id || !$user_id) {
    json_response(false, "Invalid recipe or user data.", [], 400);
}

try {
    // Check if the recipe actually exists
    $stmt_recipe_exists = $pdo->prepare("SELECT id FROM recipes WHERE id = :recipe_id");
    $stmt_recipe_exists->execute([':recipe_id' => $recipe_id]);
    if ($stmt_recipe_exists->fetch() === false) {
        json_response(false, "The recipe you are trying to save does not exist.", [], 404);
    }

    // Check if the user has already favorited this recipe
    $sql_check = "SELECT user_id FROM user_favorites WHERE user_id = :user_id AND recipe_id = :recipe_id";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([':user_id' => $user_id, ':recipe_id' => $recipe_id]);
    
    $is_already_favorited = $stmt_check->fetch();

    if ($is_already_favorited) {
        // UN-FAVORITE: Delete the record
        $sql_toggle = "DELETE FROM user_favorites WHERE user_id = :user_id AND recipe_id = :recipe_id";
        $favorited_status = false;
    } else {
        // FAVORITE: Insert a record
        $sql_toggle = "INSERT INTO user_favorites (user_id, recipe_id) VALUES (:user_id, :recipe_id)";
        $favorited_status = true;
    }

    $stmt_toggle = $pdo->prepare($sql_toggle);
    $stmt_toggle->execute([':user_id' => $user_id, ':recipe_id' => $recipe_id]);

    json_response(true, "Action successful.", [
        'favorited' => $favorited_status
    ]);

} catch (PDOException $e) {
    error_log("Toggle Favorite Error for user_id {$user_id} on recipe_id {$recipe_id}: " . $e->getMessage());
    json_response(false, "A database error occurred.", [], 500);
}
?>