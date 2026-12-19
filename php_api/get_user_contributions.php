<?php
require_once '../php_includes/config.php';

// Security Check & Headers
if (!is_logged_in()) {
    json_response(false, "Unauthorized", [], 401);
}
header('Content-Type: application/json; charset=utf-8');
$user_id = $_SESSION['user_id'];

try {
    // The query we know works
    $sql = "SELECT 
                p.id, p.post_type, p.title, p.content, p.image_url, 
                p.created_at, p.like_count, p.is_approved,
                u.first_name, u.last_name, u.avatar_url
            FROM 
                community_posts AS p
            JOIN 
                users AS u ON p.user_id = u.id
            WHERE 
                p.user_id = :user_id
            ORDER BY 
                p.created_at DESC";
            
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $contributions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // --- Hardened Data Processing Loop ---
    $processed_contributions = [];
    if ($contributions) {
        // Use a variable for BASE_URL to ensure scope
        $base_url_for_images = BASE_URL;
        
        foreach ($contributions as $post) {
            $processed_post = $post; // Work on a copy

            // Safely process avatar_url
            $avatar = $post['avatar_url'] ?? null;
            if ($avatar && strpos($avatar, 'http') !== 0) {
                $processed_post['avatar_url'] = $base_url_for_images . ltrim($avatar, '/');
            } elseif (!$avatar) {
                $processed_post['avatar_url'] = $base_url_for_images . 'assets/images/avatars/default_avatar.jpg';
            }

            // Safely process image_url
            $image = $post['image_url'] ?? null;
            if ($image && strpos($image, 'http') !== 0) {
                $processed_post['image_url'] = $base_url_for_images . ltrim($image, '/');
            } else {
                 $processed_post['image_url'] = $image; // Keep it as is (null or already a full URL)
            }

            // Safely create a short content snippet
            $content_snippet = !empty($post['content']) ? strip_tags($post['content']) : '';
            if (mb_strlen($content_snippet) > 120) { // Use mb_strlen for multi-byte characters
                $content_snippet = mb_substr($content_snippet, 0, 120) . '...';
            }
            $processed_post['content_snippet'] = $content_snippet;
            
            $processed_contributions[] = $processed_post;
        }
    }

    // Send the final, successful JSON response with the processed data
    json_response(true, "User contributions fetched successfully.", ['contributions' => $processed_contributions]);

} catch (Throwable $e) { // Catch any type of error (PDO or otherwise)
    error_log("CRITICAL API get_user_contributions Error for user_id {$user_id}: " . $e->getMessage());
    json_response(false, "A server error occurred while fetching your contributions.", [], 500);
}
?>