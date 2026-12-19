<?php
// No whitespace before this line.
header('Content-Type: application/json'); // Set header immediately

try {
    // Include config which connects to DB. This can throw an error.
    require_once '../php_includes/config.php';

    // All logic is now inside the try block.
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT, ['options' => ['default' => 1, 'min_range' => 1]]);
    $limit = 5;
    $offset = ($page - 1) * $limit;
    
    // The SQL query with correct aliases.
    // Ensure all these columns exist in your tables.
    $sql_posts = "SELECT 
                    p.id, p.post_type, p.title, p.content, p.image_url, p.created_at, p.like_count,
                    u.first_name, u.last_name, u.avatar_url
                FROM 
                    community_posts AS p
                JOIN 
                    users AS u ON p.user_id = u.id
                WHERE 
                    p.is_approved = TRUE
                ORDER BY 
                    p.created_at DESC
                LIMIT 
                    :limit OFFSET :offset";
            
    $stmt_posts = $pdo->prepare($sql_posts);
    $stmt_posts->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt_posts->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt_posts->execute();
    $posts = $stmt_posts->fetchAll(PDO::FETCH_ASSOC);

    // Dummy count for now to simplify and eliminate one query
    $total_pages = (count($posts) < $limit) ? $page : $page + 1;

    if ($posts) {
        foreach ($posts as &$post) {
            // Process URLs and snippets safely
            $post['avatar_url'] = ($post['avatar_url'] && strpos($post['avatar_url'], 'http') !== 0) ? BASE_URL . ltrim($post['avatar_url'], '/') : ($post['avatar_url'] ?? BASE_URL . 'assets/images/avatars/default_avatar.jpg');
            $post['image_url'] = ($post['image_url'] && strpos($post['image_url'], 'http') !== 0) ? BASE_URL . ltrim($post['image_url'], '/') : null;
            $post['content_snippet'] = substr(strip_tags($post['content']), 0, 150) . '...';
        }
    }
    
    // Use the function from functions.php to send the final response
    json_response(true, "Posts fetched successfully.", [
        'posts' => $posts ?? [],
        'pagination' => [
            'currentPage' => $page,
            'totalPages' => $total_pages
        ]
    ]);

} catch (Throwable $e) {
    // This CATCH-ALL block will catch ANY error: PDOException, syntax error, etc.
    // It will log the error and send a clean JSON response.
    error_log("CRITICAL ERROR in get_community_posts.php: " . $e->getMessage() . " in " . $e->getFile() . " on line " . $e->getLine());
    
    // Check if headers were already sent before trying to set new ones
    if (!headers_sent()) {
        http_response_code(500);
    }
    
    // We construct the JSON manually here because json_response() has an exit().
    echo json_encode([
        'success' => false,
        'message' => 'A server error occurred. Please check the logs.',
        // For your eyes only during debugging, you can add this line:
        // 'debug_error' => $e->getMessage() 
    ]);
    exit;
}
?>