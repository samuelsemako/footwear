<?php
// src/delete-handler.php

header('Content-Type: application/json');

require_once 'auth.php';
require_once '../config/database.php';

// 1. Authenticate administrative session
if (!is_admin_logged_in()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

// 2. Consume request input (supporting both application/json and post fields)
$input = json_decode(file_get_contents('php://input'), true);
$id = isset($input['id']) ? intval($input['id']) : (isset($_POST['id']) ? intval($_POST['id']) : 0);
$csrf_token = isset($input['csrf_token']) ? $input['csrf_token'] : (isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '');

// 3. Verify target ID is valid
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid or missing target ID.']);
    exit;
}

// 4. Verify CSRF security token
if (!verify_csrf_token($csrf_token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'CSRF security verification failed. Please reload page.']);
    exit;
}

try {
    // 5. Query target shoe record to retrieve file paths
    $stmt = $pdo->prepare("SELECT side_view_img, top_view_img, sole_view_img FROM shoes WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $id]);
    $shoe = $stmt->fetch();
    
    if (!$shoe) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Shoe design not found in database.']);
        exit;
    }
    
    // 6. Delete physical image assets from storage directory
    $images = [$shoe['side_view_img'], $shoe['top_view_img'], $shoe['sole_view_img']];
    $base_dir = __DIR__ . '/../';
    
    foreach ($images as $img_path) {
        if (!empty($img_path)) {
            $full_path = $base_dir . $img_path;
            if (file_exists($full_path) && is_file($full_path)) {
                // Remove file from disk
                if (!unlink($full_path)) {
                    error_log("Failed to unlink file asset: " . $full_path);
                }
            }
        }
    }
    
    // 7. Delete row record from MySQL database
    $delete_stmt = $pdo->prepare("DELETE FROM shoes WHERE id = :id");
    $delete_stmt->execute(['id' => $id]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Design asset and database entry successfully dropped.'
    ]);
    exit;
    
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error executing drop operation.']);
    exit;
}
