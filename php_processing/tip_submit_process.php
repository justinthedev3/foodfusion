<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(false, "You must be logged in to share a tip.", [], 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$user_id = (int)$_SESSION['user_id'];
$title = trim($_POST['tipTitle'] ?? '');
$content = trim($_POST['tipContent'] ?? '');
$category = trim($_POST['tipCategory'] ?? '');
$post_type = ($category === 'culinary_experience') ? 'experience' : 'tip';

if (empty($title) || empty($content)) {
    json_response(false, "Please provide both a title and your tip explanation.", [], 400);
}

$image_url = null;
if (isset($_FILES['tipImage']) && $_FILES['tipImage']['error'] !== UPLOAD_ERR_NO_FILE) {
    if (!function_exists('handle_file_upload')) {
        json_response(false, "Upload helper function is missing in functions.php.", [], 500);
    }
    $upload = handle_file_upload($_FILES['tipImage'], 'community_images');
    if (!$upload['success']) {
        json_response(false, "Image upload failed: " . $upload['message'], [], 400);
    }
    $image_url = $upload['filepath_url'];
}

try {
    $base_slug = function_exists('slugify') ? slugify($title) : strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
    $slug = function_exists('make_slug_unique')
        ? make_slug_unique($pdo, 'community_posts', 'slug', $base_slug)
        : ($base_slug . '-' . bin2hex(random_bytes(3)));

    $stmt = $pdo->prepare("
        INSERT INTO community_posts (user_id, post_type, title, slug, content, image_url, category, is_approved)
        VALUES (:user_id, :post_type, :title, :slug, :content, :image_url, :category, TRUE)
    ");
    $stmt->execute([
        ':user_id' => $user_id,
        ':post_type' => $post_type,
        ':title' => $title,
        ':slug' => $slug,
        ':content' => $content,
        ':image_url' => $image_url,
        ':category' => !empty($category) ? $category : 'kitchen_hack'
    ]);

    $new_post_id = (int)$pdo->lastInsertId();

    json_response(true, "Your tip has been shared successfully!", [
        'new_post_id' => $new_post_id,
        'redirect_url' => 'community_post_single.php?id=' . $new_post_id
    ]);

} catch (Throwable $e) {
    error_log("Tip submit error: " . $e->getMessage());
    json_response(false, "A database error occurred while saving your tip.", [], 500);
}