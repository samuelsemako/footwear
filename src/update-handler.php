<?php
// src/update-handler.php

header('Content-Type: application/json');

require_once 'auth.php';
require_once '../config/database.php';

// 1. Authenticate administrative session
if (!is_admin_logged_in()) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized access. Please log in.']);
    exit;
}

// 2. Validate POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// 3. Verify CSRF security token
$csrf_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
if (!verify_csrf_token($csrf_token)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Security check failed. Please refresh.']);
    exit;
}

$shoe_id = isset($_POST['shoe_id']) ? intval($_POST['shoe_id']) : 0;
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0.0;
$type = isset($_POST['type']) ? trim($_POST['type']) : 'Loafers';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$status = isset($_POST['status']) && $_POST['status'] === 'draft' ? 'draft' : 'published';

if ($shoe_id <= 0 || empty($name) || $price <= 0 || empty($description) || empty($type)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill out all details (Name, Price, Type, and Description).']);
    exit;
}

try {
    // Check if the shoe exists and fetch current files
    $stmt = $pdo->prepare("SELECT * FROM shoes WHERE id = :id LIMIT 1");
    $stmt->execute(['id' => $shoe_id]);
    $existing_shoe = $stmt->fetch();
    
    if (!$existing_shoe) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'The selected shoe listing was not found.']);
        exit;
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error.']);
    exit;
}

// 5. Generate unique URL slug (only if name changes)
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'shoe' : $text;
}

$slug = $existing_shoe['slug'];
if (strtolower($existing_shoe['name']) !== strtolower($name)) {
    $slug = slugify($name);
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM shoes WHERE slug = :slug AND id != :id");
        $stmt->execute(['slug' => $slug, 'id' => $shoe_id]);
        if ($stmt->fetchColumn() > 0) {
            $slug .= '-' . substr(uniqid(), -4);
        }
    } catch (PDOException $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database error when generating slug.']);
        exit;
    }
}

// 6. Ensure target upload directory exists
$upload_dir = __DIR__ . '/../public/uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// 7. Validate and process image uploads
$allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
$allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
$uploaded_paths = [
    'side_view_img' => $existing_shoe['side_view_img'],
    'top_view_img'  => $existing_shoe['top_view_img'],
    'sole_view_img' => $existing_shoe['sole_view_img']
];
$new_files_saved = [];

$fields_to_check = ['side_view_img', 'top_view_img', 'sole_view_img'];

foreach ($fields_to_check as $field) {
    if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES[$field];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($ext, $allowed_extensions) || !in_array($mime, $allowed_mimes)) {
            // Clean up any newly uploaded files in this session on fail
            foreach ($new_files_saved as $saved_file) {
                if (file_exists($upload_dir . $saved_file)) {
                    unlink($upload_dir . $saved_file);
                }
            }
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Invalid image type for " . str_replace('_', ' ', $field) . ". Use JPG, PNG, or WEBP."]);
            exit;
        }
        
        $suffix = str_replace('_view_img', '', $field);
        $filename = time() . '_' . substr(md5(uniqid()), 0, 6) . '_' . $suffix . '.' . $ext;
        
        if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
            $uploaded_paths[$field] = 'public/uploads/' . $filename;
            $new_files_saved[] = $filename;
            
            // Delete old file if it existed
            if (!empty($existing_shoe[$field])) {
                $old_file_path = __DIR__ . '/../' . $existing_shoe[$field];
                if (file_exists($old_file_path)) {
                    @unlink($old_file_path);
                }
            }
        } else {
            // Clean up newly uploaded files on fail
            foreach ($new_files_saved as $saved_file) {
                if (file_exists($upload_dir . $saved_file)) {
                    unlink($upload_dir . $saved_file);
                }
            }
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => "Failed to save " . str_replace('_', ' ', $field)]);
            exit;
        }
    }
}

// 8. Record the design into MySQL database
try {
    $sql = "UPDATE shoes 
            SET name = :name, slug = :slug, price = :price, description = :description, 
                side_view_img = :side_view_img, top_view_img = :top_view_img, sole_view_img = :sole_view_img, 
                status = :status, type = :type 
            WHERE id = :id";
            
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'name'          => $name,
        'slug'          => $slug,
        'price'         => $price,
        'description'   => $description,
        'side_view_img' => $uploaded_paths['side_view_img'],
        'top_view_img'  => $uploaded_paths['top_view_img'],
        'sole_view_img' => $uploaded_paths['sole_view_img'],
        'status'        => $status,
        'type'          => $type,
        'id'            => $shoe_id
    ]);
    
    echo json_encode([
        'success' => true,
        'message' => 'Design successfully updated in the showroom catalog.',
        'shoe'    => [
            'id'            => $shoe_id,
            'name'          => $name,
            'slug'          => $slug,
            'price'         => $price,
            'side_view_img' => $uploaded_paths['side_view_img'],
            'status'        => $status,
            'type'          => $type
        ]
    ]);
    exit;
    
} catch (PDOException $e) {
    error_log($e->getMessage());
    
    // Clean up newly uploaded files if DB update fails
    foreach ($new_files_saved as $filename) {
        $full_path = $upload_dir . $filename;
        if (file_exists($full_path)) {
            @unlink($full_path);
        }
    }
    
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error when saving product.']);
    exit;
}
