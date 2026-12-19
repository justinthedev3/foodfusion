<?php
function escape_html(?string $string): string {
    if ($string === null) return '';
    return htmlspecialchars($string, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $url): void {
    if (!headers_sent()) {
        header("Location: " . $url);
    }
    exit;
}

function is_logged_in(): bool {
    return isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true && isset($_SESSION["user_id"]);
}

function json_response(bool $success, string $message, array $data = [], int $status_code = 200): void {
    if (!headers_sent()) {
        http_response_code($status_code);
        header('Content-Type: application/json; charset=utf-8');
    }
    echo json_encode(array_merge(['success' => $success, 'message' => $message], $data));
    exit;
}

function slugify(string $text): string {
    $text = strip_tags($text);
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    if (function_exists('iconv')) {
        $trans = @iconv('utf-8', 'us-ascii//TRANSLIT', $text);
        if ($trans !== false) $text = $trans;
    }
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'post-' . bin2hex(random_bytes(4)) : $text;
}

function make_slug_unique(PDO $pdo, string $table_name, string $slug_column_name, string $base_slug, ?int $current_id = null): string {
    $slug = $base_slug;
    $counter = 1;
    $sql = "SELECT 1 FROM `{$table_name}` WHERE `{$slug_column_name}` = :slug";
    if ($current_id !== null) {
        $sql .= " AND `id` != :current_id";
    }
    $sql .= " LIMIT 1";

    while (true) {
        $stmt = $pdo->prepare($sql);
        $params = [':slug' => $slug];
        if ($current_id !== null) {
            $params[':current_id'] = $current_id;
        }
        $stmt->execute($params);
        if ($stmt->fetchColumn() === false) {
            return $slug;
        }
        $slug = $base_slug . '-' . $counter;
        $counter++;
    }
}

function handle_file_upload(array $file_input, string $upload_subdir, array $allowed_mime_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'], int $max_file_size = 5 * 1024 * 1024): array {
    $result = ['success' => false, 'message' => '', 'filepath_url' => null, 'filename' => null];

    if (!isset($file_input['error']) || is_array($file_input['error'])) {
        $result['message'] = 'Invalid parameters for file upload.';
        return $result;
    }

    switch ($file_input['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            $result['success'] = true;
            $result['message'] = 'No file uploaded.';
            return $result;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            $result['message'] = 'File exceeds maximum upload size.';
            return $result;
        default:
            $result['message'] = 'Upload error code: ' . $file_input['error'];
            return $result;
    }

    if ($file_input['size'] <= 0 || $file_input['size'] > $max_file_size) {
        $result['message'] = 'Invalid file size. Max allowed is ' . round($max_file_size / 1024 / 1024, 1) . 'MB.';
        return $result;
    }

    if (empty($file_input['tmp_name']) || !is_uploaded_file($file_input['tmp_name'])) {
        $result['message'] = 'Invalid temporary uploaded file.';
        return $result;
    }

    $detected_mime = null;
    $image_info = @getimagesize($file_input['tmp_name']);
    if ($image_info !== false && !empty($image_info['mime'])) {
        $detected_mime = strtolower($image_info['mime']);
    } elseif (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detected_mime = strtolower((string)$finfo->file($file_input['tmp_name']));
    } elseif (function_exists('mime_content_type')) {
        $detected_mime = strtolower((string)mime_content_type($file_input['tmp_name']));
    }

    $mime_aliases = [
        'image/jpg'   => 'image/jpeg',
        'image/pjpeg' => 'image/jpeg',
        'image/x-png' => 'image/png',
    ];
    if ($detected_mime && isset($mime_aliases[$detected_mime])) {
        $detected_mime = $mime_aliases[$detected_mime];
    }

    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $file_extension = strtolower(pathinfo($file_input['name'], PATHINFO_EXTENSION));

    if (!$detected_mime || !in_array($detected_mime, $allowed_mime_types, true) || !in_array($file_extension, $allowed_extensions, true)) {
        $result['message'] = 'Invalid file type. Allowed types: JPG, PNG, GIF, WEBP.';
        return $result;
    }

    $uploads_path = defined('UPLOADS_PATH') ? UPLOADS_PATH : (PROJECT_ROOT_PATH . '/assets/uploads/');
    $uploads_url = defined('UPLOADS_URL') ? UPLOADS_URL : (BASE_URL . 'assets/uploads/');

    $subdir_clean = trim($upload_subdir, "/\\");
    $destination_dir = rtrim($uploads_path, "/\\") . DIRECTORY_SEPARATOR . $subdir_clean;

    if (!is_dir($destination_dir) && !mkdir($destination_dir, 0755, true)) {
        $result['message'] = 'Failed to create upload directory.';
        return $result;
    }

    $safe_filename = bin2hex(random_bytes(12)) . '.' . $file_extension;
    $destination_path = $destination_dir . DIRECTORY_SEPARATOR . $safe_filename;

    if (move_uploaded_file($file_input['tmp_name'], $destination_path)) {
        $result['success'] = true;
        $result['message'] = 'File uploaded successfully.';
        $result['filepath_url'] = 'assets/uploads/' . $subdir_clean . '/' . $safe_filename;
        $result['full_url'] = rtrim($uploads_url, '/') . '/' . $subdir_clean . '/' . $safe_filename;
        $result['filename'] = $safe_filename;
    } else {
        $result['message'] = 'Failed to save uploaded file.';
    }

    return $result;
}
function resolve_image_url(?string $path, string $fallback = 'assets/images/placeholder_recipe.jpg'): string {
    $root = defined('PROJECT_ROOT_PATH') ? PROJECT_ROOT_PATH : dirname(__DIR__);
    $base = defined('BASE_URL') ? BASE_URL : '/';
    $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    $findOnDisk = function (string $relPath) use ($root, $base, $extensions): ?string {
        $clean = ltrim($relPath, '/');
        if (file_exists($root . '/' . $clean)) {
            return $base . $clean;
        }
        $filename = basename($clean);
        $nameNoExt = pathinfo($filename, PATHINFO_FILENAME);
        $dirs = array_unique([
            trim(dirname($clean), '.'),
            'assets/images',
            'assets/images/avatars',
            'images',
            'assets/uploads/avatars',
            'assets/uploads/user_avatars'
        ]);
        foreach ($dirs as $dir) {
            $fullDir = $root . ($dir ? '/' . $dir : '');
            if (!is_dir($fullDir)) continue;
            foreach (scandir($fullDir) as $file) {
                if ($file === '.' || $file === '..') continue;
                if (strcasecmp($file, $filename) === 0) {
                    return $base . ($dir ? $dir . '/' : '') . $file;
                }
                $fileNoExt = pathinfo($file, PATHINFO_FILENAME);
                $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (strcasecmp($fileNoExt, $nameNoExt) === 0 && in_array($fileExt, $extensions, true)) {
                    return $base . ($dir ? $dir . '/' : '') . $file;
                }
            }
        }
        return null;
    };

    if (!empty($path)) {
        if (preg_match('#^https?://localhost/[^/]+/(.*)$#i', $path, $m)) {
            $path = $m[1];
        } elseif (preg_match('#^https?://#i', $path)) {
            return $path;
        }
        $found = $findOnDisk($path);
        if ($found !== null) return $found;
    }

    $foundFallback = $findOnDisk($fallback);
    return $foundFallback ?? ($base . ltrim($fallback, '/'));
}