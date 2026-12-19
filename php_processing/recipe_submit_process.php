<?php
require_once '../php_includes/config.php';

if (!is_logged_in()) {
    json_response(false, "You must be logged in to submit a recipe.", [], 401);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    json_response(false, "Invalid request method.", [], 405);
}

$user_id = (int)$_SESSION['user_id'];
$title = trim($_POST['recipeTitle'] ?? '');
$description = trim($_POST['recipeDescription'] ?? '');
$ingredients = trim($_POST['recipeIngredients'] ?? '');
$instructions = trim($_POST['recipeInstructions'] ?? '');
$notes = trim($_POST['recipeNotes'] ?? '');
$prep_time = filter_input(INPUT_POST, 'prepTime', FILTER_VALIDATE_INT);
$cook_time = filter_input(INPUT_POST, 'cookTime', FILTER_VALIDATE_INT);
$servings = trim($_POST['servings'] ?? '');
$cuisine_input = trim($_POST['cuisineType'] ?? '');
$difficulty_input = trim($_POST['difficulty'] ?? '');

if (empty($title) || empty($description) || empty($ingredients) || empty($instructions)) {
    json_response(false, "Please fill in all required recipe fields.", [], 400);
}

$image_url = null;
if (isset($_FILES['recipeImage']) && $_FILES['recipeImage']['error'] !== UPLOAD_ERR_NO_FILE) {
    $upload = handle_file_upload($_FILES['recipeImage'], 'recipe_images');
    if (!$upload['success']) {
        json_response(false, "Image upload failed: " . $upload['message'], [], 400);
    }
    $image_url = $upload['filepath_url'];
}

try {
    $pdo->beginTransaction();

    $post_slug = make_slug_unique($pdo, 'community_posts', 'slug', slugify($title));
    $content_parts = [
        $description,
        "Ingredients:\n" . $ingredients,
        "Instructions:\n" . $instructions
    ];
    if (!empty($notes)) {
        $content_parts[] = "Chef's Notes:\n" . $notes;
    }
    $full_content = implode("\n\n", $content_parts);

    $stmt_post = $pdo->prepare("
        INSERT INTO community_posts (user_id, post_type, title, slug, content, image_url, category, is_approved)
        VALUES (:user_id, 'recipe', :title, :slug, :content, :image_url, :category, TRUE)
    ");
    $stmt_post->execute([
        ':user_id' => $user_id,
        ':title' => $title,
        ':slug' => $post_slug,
        ':content' => $full_content,
        ':image_url' => $image_url,
        ':category' => !empty($cuisine_input) ? ucfirst($cuisine_input) : 'Community Recipe'
    ]);
    $new_post_id = $pdo->lastInsertId();

    $cuisine_id = null;
    if (!empty($cuisine_input)) {
        if (is_numeric($cuisine_input)) {
            $cuisine_id = (int)$cuisine_input;
        } else {
            $stmt_c = $pdo->prepare("SELECT id FROM cuisines WHERE slug = :val OR LOWER(name) = LOWER(:val) LIMIT 1");
            $stmt_c->execute([':val' => $cuisine_input]);
            $found_c = $stmt_c->fetchColumn();
            if ($found_c) $cuisine_id = (int)$found_c;
        }
    }

    $difficulty_id = null;
    if (!empty($difficulty_input)) {
        if (is_numeric($difficulty_input)) {
            $difficulty_id = (int)$difficulty_input;
        } else {
            $stmt_d = $pdo->prepare("SELECT id FROM difficulties WHERE LOWER(name) = LOWER(:val) LIMIT 1");
            $stmt_d->execute([':val' => $difficulty_input]);
            $found_d = $stmt_d->fetchColumn();
            if ($found_d) $difficulty_id = (int)$found_d;
        }
    }

    $recipe_slug = make_slug_unique($pdo, 'recipes', 'slug', slugify($title));
    $stmt_recipe = $pdo->prepare("
        INSERT INTO recipes (user_id, title, slug, description, ingredients_text, instructions_text, prep_time_minutes, cook_time_minutes, servings, image_url, cuisine_id, difficulty_id, is_featured, is_published, notes)
        VALUES (:user_id, :title, :slug, :description, :ingredients_text, :instructions_text, :prep_time, :cook_time, :servings, :image_url, :cuisine_id, :difficulty_id, FALSE, TRUE, :notes)
    ");
    $stmt_recipe->execute([
        ':user_id' => $user_id,
        ':title' => $title,
        ':slug' => $recipe_slug,
        ':description' => $description,
        ':ingredients_text' => $ingredients,
        ':instructions_text' => $instructions,
        ':prep_time' => $prep_time ?: null,
        ':cook_time' => $cook_time ?: null,
        ':servings' => !empty($servings) ? $servings : null,
        ':image_url' => $image_url,
        ':cuisine_id' => $cuisine_id,
        ':difficulty_id' => $difficulty_id,
        ':notes' => !empty($notes) ? $notes : null
    ]);

    $pdo->commit();

    json_response(true, "Recipe submitted successfully!", [
        'new_post_id' => (int)$new_post_id,
        'redirect_url' => 'profile.php#my-contributions'
    ]);

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Recipe submit error: " . $e->getMessage());
    json_response(false, "A database error occurred while saving your recipe.", [], 500);
}