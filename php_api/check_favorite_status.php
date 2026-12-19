<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(true, "User not logged in.", ['favorited' => false]);
}

header('Content-Type: application/json');

$recipe_id = filter_input(INPUT_GET, 'recipe_id', FILTER_VALIDATE_INT);
$user_id = $_SESSION['user_id'];

if (!$recipe_id) {
    json_response(false, "Invalid recipe ID.", [], 400);
}

try {
    $sql_check = "SELECT 1 FROM user_favorites WHERE user_id = :user_id AND recipe_id = :recipe_id LIMIT 1";
    $stmt_check = $pdo->prepare($sql_check);
    $stmt_check->execute([':user_id' => $user_id, ':recipe_id' => $recipe_id]);
    
    $is_favorited = $stmt_check->fetchColumn() !== false;

    json_response(true, "Status fetched.", ['favorited' => $is_favorited]);

} catch (PDOException $e) {
    error_log("Check favorite status Error for user_id {$user_id} on recipe_id {$recipe_id}: " . $e->getMessage());
    json_response(false, "Could not check favorite status.", [], 500);
}
?>