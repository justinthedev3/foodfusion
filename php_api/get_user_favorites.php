<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(false, "Unauthorized", [], 401);
}

header('Content-Type: application/json');
$user_id = $_SESSION['user_id'];

try {
    // This query JOINS user_favorites with the recipes table to get details of each favorited recipe
    $sql = "SELECT 
                r.id, r.title, r.slug, r.description, r.image_url,
                c.name as cuisine_name,
                d.name as difficulty_name,
                r.average_rating,
                r.rating_count
            FROM user_favorites uf
            JOIN recipes r ON uf.recipe_id = r.id
            LEFT JOIN cuisines c ON r.cuisine_id = c.id
            LEFT JOIN difficulties d ON r.difficulty_id = d.id
            WHERE uf.user_id = :user_id
            ORDER BY uf.added_at DESC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $favorite_recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Process URLs and snippets
    if ($favorite_recipes) {
        foreach ($favorite_recipes as &$recipe) {
            if ($recipe['image_url'] && strpos($recipe['image_url'], 'http') !== 0) {
                $recipe['image_url'] = BASE_URL . ltrim($recipe['image_url'], '/');
            } elseif (!$recipe['image_url']) {
                $recipe['image_url'] = BASE_URL . 'assets/images/placeholder_recipe.jpg';
            }
        }
    }

    json_response(true, "User favorites fetched successfully.", ['recipes' => $favorite_recipes]);

} catch (PDOException $e) {
    error_log("API get_user_favorites Error: " . $e->getMessage());
    json_response(false, "Database error while fetching favorites.", [], 500);
}
?>