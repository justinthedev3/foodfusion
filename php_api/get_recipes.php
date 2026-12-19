<?php
require_once '../php_includes/config.php';

header('Content-Type: application/json');

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 9; 
if ($page < 1) $page = 1;
if ($limit < 1) $limit = 9;
$offset = ($page - 1) * $limit;

$filters = [];
$params = [];

if (!empty($_GET['search'])) {
    $filters[] = "(r.title LIKE :search OR r.description LIKE :search OR r.ingredients_text LIKE :search)";
    $params[':search'] = '%' . trim($_GET['search']) . '%';
}

if (!empty($_GET['cuisineType']) && is_numeric($_GET['cuisineType'])) {
    $filters[] = "r.cuisine_id = :cuisine_id";
    $params[':cuisine_id'] = (int)$_GET['cuisineType'];
}

if (!empty($_GET['difficulty']) && is_numeric($_GET['difficulty'])) {
    $filters[] = "r.difficulty_id = :difficulty_id";
    $params[':difficulty_id'] = (int)$_GET['difficulty'];
}

if (!empty($_GET['dietaryPref']) && is_numeric($_GET['dietaryPref'])) {

}

if (!empty($_GET['maxPrepTime']) && is_numeric($_GET['maxPrepTime'])) {
    $filters[] = "(r.prep_time_minutes + IFNULL(r.cook_time_minutes, 0)) <= :max_total_time";
    $params[':max_total_time'] = (int)$_GET['maxPrepTime'];
}

$sort_by_column = 'r.created_at';
$sort_direction = 'DESC';
$allowed_sort_columns = [
    'newest' => 'r.created_at DESC',
    'popular' => 'r.rating_count DESC, r.average_rating DESC', 
    'rating' => 'r.average_rating DESC, r.rating_count DESC',
    'title_asc' => 'r.title ASC',
    'title_desc' => 'r.title DESC'
];
if (!empty($_GET['sort_by']) && isset($allowed_sort_columns[$_GET['sort_by']])) {

    list($sort_col, $sort_dir) = explode(' ', $allowed_sort_columns[$_GET['sort_by']]);
    $sort_by_column = $sort_col; 
    $sort_direction = strtoupper($sort_dir) === 'ASC' ? 'ASC' : 'DESC';
}

$where_clause = "";
if (!empty($filters)) {
    $where_clause = "WHERE " . implode(" AND ", $filters);
}

try {

    $sql_count = "SELECT COUNT(r.id) FROM recipes r {$where_clause}";
    $stmt_count = $pdo->prepare($sql_count);
    $stmt_count->execute($params); 
    $total_recipes = (int)$stmt_count->fetchColumn();
    $total_pages = ceil($total_recipes / $limit);

    $sql_recipes = "SELECT r.id, r.title, r.slug, r.description, r.image_url, r.prep_time_minutes, r.cook_time_minutes, 
                           r.average_rating, r.rating_count,
                           c.name as cuisine_name, d.name as difficulty_name
                    FROM recipes r
                    LEFT JOIN cuisines c ON r.cuisine_id = c.id
                    LEFT JOIN difficulties d ON r.difficulty_id = d.id
                    {$where_clause}
                    AND r.is_published = TRUE
                    ORDER BY {$sort_by_column} {$sort_direction}
                    LIMIT :limit OFFSET :offset";

    $stmt_recipes = $pdo->prepare($sql_recipes);

    foreach ($params as $key => $val) {
        $stmt_recipes->bindValue($key, $val); 
    }
    $stmt_recipes->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt_recipes->bindParam(':offset', $offset, PDO::PARAM_INT);

    $stmt_recipes->execute();
    $recipes = $stmt_recipes->fetchAll(PDO::FETCH_ASSOC);

    json_response(true, "Recipes fetched successfully.", [
        'recipes' => $recipes,
        'total_recipes' => $total_recipes,
        'total_pages' => $total_pages,
        'current_page' => $page,
        'limit' => $limit,
        'offset' => $offset
    ]);

} catch (PDOException $e) {
    error_log("API get_recipes Error: " . $e->getMessage());
    json_response(false, "Database error fetching recipes.", [], 500);
}
?>