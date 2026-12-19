<?php
require_once '../php_includes/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); 

try {
    $stmt = $pdo->prepare("
        SELECT 
            r.id, 
            r.title, 
            r.slug, 
            r.description, 
            r.image_url, 
            r.prep_time_minutes, 
            r.cook_time_minutes,
            c.name as cuisine_name, 
            d.name as difficulty_name,
            r.average_rating, 
            r.rating_count
        FROM recipes r
        LEFT JOIN cuisines c ON r.cuisine_id = c.id
        LEFT JOIN difficulties d ON r.difficulty_id = d.id
        WHERE r.is_featured = TRUE AND r.is_published = TRUE
        ORDER BY r.created_at DESC
        LIMIT 3
    ");
    $stmt->execute();
    $featured_recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $processed_recipes = [];
    if ($featured_recipes) {
        foreach ($featured_recipes as $recipe) {
            $description_snippet = strip_tags($recipe['description'] ?? '');
            if (strlen($description_snippet) > 100) {
                $description_snippet = substr($description_snippet, 0, strpos(wordwrap($description_snippet, 100), "\n")) . '...';
            } else {
                 $description_snippet = $description_snippet ?: 'Discover this delicious recipe.';
            }

            $total_time = (int)($recipe['prep_time_minutes'] ?? 0) + (int)($recipe['cook_time_minutes'] ?? 0);
            $image_path = $recipe['image_url'];
            if ($image_path && strpos($image_path, 'http') !== 0 && strpos($image_path, 'assets/images/') !== 0) {

                if (file_exists(PROJECT_ROOT_PATH . '/' . ltrim($image_path, '/'))) {
                    $image_path = BASE_URL . ltrim($image_path, '/');
                } elseif (file_exists(PROJECT_ROOT_PATH . '/assets/images/' . basename($image_path))) {
                    $image_path = BASE_URL . 'assets/images/' . basename($image_path);
                } else {
                    $image_path = BASE_URL . 'assets/images/placeholder_recipe.jpg'; 
                }
            } elseif (!$image_path) {
                 $image_path = BASE_URL . 'assets/images/placeholder_recipe.jpg'; 
            }

            $processed_recipes[] = [
                'id' => $recipe['id'],
                'title' => escape_html($recipe['title']),
                'slug' => escape_html($recipe['slug']),
                'image_url' => $image_path,
                'description_snippet' => escape_html($description_snippet),
                'cuisine_name' => escape_html($recipe['cuisine_name']),
                'total_time_minutes' => $total_time,
                'difficulty_name' => escape_html($recipe['difficulty_name']),
                'average_rating' => $recipe['average_rating'] ? number_format((float)$recipe['average_rating'], 1) : null,
                'rating_count' => (int)$recipe['rating_count']
            ];
        }
        json_response(true, "Featured recipes fetched successfully.", ['recipes' => $processed_recipes]);
    } else {
        json_response(false, "No featured recipes found.", ['recipes' => []]);
    }

} catch (PDOException $e) {
    error_log("API Error - get_featured.php: " . $e->getMessage());
    json_response(false, "A database error occurred while fetching featured recipes.", [], 500);
} catch (Exception $e) {
    error_log("General Error - get_featured.php: " . $e->getMessage());
    json_response(false, "An unexpected error occurred.", [], 500);
}
?>