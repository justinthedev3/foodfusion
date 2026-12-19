<?php

require_once '../php_includes/config.php';

header('Content-Type: application/json');

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : null;
$event_type_filter = isset($_GET['eventType']) ? trim($_GET['eventType']) : null;
$event_month_filter = isset($_GET['eventMonth']) ? trim($_GET['eventMonth']) : null;

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$events_per_page = isset($_GET['events_per_page']) ? (int)$_GET['events_per_page'] : 10;
if ($page < 1) $page = 1;
if ($events_per_page < 1) $events_per_page = 10;
$offset = ($page - 1) * $events_per_page;

$sql = "SELECT id, title, slug, description, event_date_start, event_date_end, 
               location_type, location_details, image_url, price, registration_url, organizer_name
        FROM events
        WHERE is_published = TRUE";
$sql .= " AND (event_date_end IS NULL AND event_date_start >= CURDATE() OR event_date_end >= CURDATE())";

$params = [];

if ($event_type_filter) {
    $sql .= " AND title LIKE :event_type_search";
    $params[':event_type_search'] = '%' . $event_type_filter . '%';
}

if ($event_month_filter && preg_match('/^\d{4}-\d{2}$/', $event_month_filter)) {
    $sql .= " AND DATE_FORMAT(event_date_start, '%Y-%m') = :event_month";
    $params[':event_month'] = $event_month_filter;
}

$sql .= " ORDER BY event_date_start ASC";

$total_events = 0;
$total_pages = 1;

if ($limit === null) {
    $sql_count_base = "SELECT COUNT(id) FROM events WHERE is_published = TRUE AND (event_date_end IS NULL AND event_date_start >= CURDATE() OR event_date_end >= CURDATE())";
    $count_filters_sql = "";
    $count_params = [];

    if ($event_type_filter) {
        $count_filters_sql .= " AND title LIKE :event_type_search";
        $count_params[':event_type_search'] = '%' . $event_type_filter . '%';
    }
    if ($event_month_filter) {
        $count_filters_sql .= " AND DATE_FORMAT(event_date_start, '%Y-%m') = :event_month";
        $count_params[':event_month'] = $event_month_filter;
    }

    $stmt_count = $pdo->prepare($sql_count_base . $count_filters_sql);
    $stmt_count->execute($count_params);
    $total_events = (int)$stmt_count->fetchColumn();
    $total_pages = ceil($total_events / $events_per_page);
}

if ($limit !== null) {
    $sql .= " LIMIT :limit";
    $params[':limit'] = $limit;
} else {
    $sql .= " LIMIT :events_per_page OFFSET :offset";
}

try {
    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    if ($limit === null) {
        $stmt->bindValue(':events_per_page', $events_per_page, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    }

    $stmt->execute();
    $events_raw = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $events_processed = [];

    foreach ($events_raw as $event_item) {
        if (!empty($event_item['event_date_start'])) {
            // Convert MySQL datetime string to Unix timestamp
            $timestamp = strtotime($event_item['event_date_start']);
            if ($timestamp !== false) {
                // Format as YYYY-MM-DDTHH:MM:SS (UTC/GMT)
                $event_item['event_date_start_js'] = gmdate('Y-m-d\TH:i:s', $timestamp);
            } else {
                $event_item['event_date_start_js'] = null;
                error_log("Could not parse date string to timestamp for event ID " . ($event_item['id'] ?? 'N/A') . ": " . $event_item['event_date_start']);
            }
        } else {
            $event_item['event_date_start_js'] = null;
        }

        if (isset($event_item['event_date_end']) && !empty($event_item['event_date_end'])) {
            $timestamp_end = strtotime($event_item['event_date_end']);
            if ($timestamp_end !== false) {
                $event_item['event_date_end_js'] = gmdate('Y-m-d\TH:i:s', $timestamp_end);
            } else {
                $event_item['event_date_end_js'] = null;
            }
        } else {
             $event_item['event_date_end_js'] = null;
        }
        
        if (stripos($event_item['title'], 'Workshop') !== false) {
            $event_item['type_display'] = 'Workshop';
        } elseif (stripos($event_item['title'], 'Masterclass') !== false) {
            $event_item['type_display'] = 'Masterclass';
        } elseif (stripos($event_item['title'], 'Cook-Along') !== false) {
            $event_item['type_display'] = 'Cook-Along';
        } else {
            $event_item['type_display'] = 'Special Event';
        }
        $events_processed[] = $event_item;
    }

    $response_data = ['events' => $events_processed];

    if ($limit === null) {
        $response_data['total_events'] = $total_events;
        $response_data['total_pages'] = $total_pages;
        $response_data['current_page'] = $page;
        $response_data['events_per_page'] = $events_per_page;
    }

    json_response(true, "Events fetched successfully.", $response_data);

} catch (PDOException $e) {
    error_log("API get_events Error: " . $e->getMessage() . " SQL: " . $sql . " Params: " . print_r($params, true));
    json_response(false, "Database error fetching events.", [], 500);
}
?>