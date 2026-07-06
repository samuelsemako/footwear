<?php
// src/upload-handler.php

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

$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0.0;
$type = isset($_POST['type']) ? trim($_POST['type']) : 'Loafers';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$status = isset($_POST['status']) && $_POST['status'] === 'draft' ? 'draft' : 'published';

if (empty($name) || $price <= 0 || empty($description) || empty($type)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please fill out all details (Name, Price, Type, and Description).']);
    exit;
}

// 5. Generate unique URL slug
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'shoe' : $text;
}

$slug = slugify($name);
try {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM shoes WHERE slug = :slug");
    $stmt->execute(['slug' => $slug]);
    if ($stmt->fetchColumn() > 0) {
        $slug .= '-' . substr(uniqid(), -4);
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error when generating slug.']);
    exit;
}

// 6. Ensure target upload directory exists
$upload_dir = __DIR__ . '/../public/uploads/';
if (!is_dir($upload_dir)) {
    if (!mkdir($upload_dir, 0755, true)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to initialize the storage directory.']);
        exit;
    }
}

// 7. Validate and process image uploads
$allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
$allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
$uploaded_paths = [
    'side_view_img' => null,
    'top_view_img'  => null,
    'sole_view_img' => null
];

// Side View Image (COMPULSORY)
if (!isset($_FILES['side_view_img']) || $_FILES['side_view_img']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'The Side Profile image is required.']);
    exit;
}

// Optional Image Fields
$optional_fields = ['top_view_img', 'sole_view_img'];

// Process Compulsory Side Image
$file = $_FILES['side_view_img'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

if (!in_array($ext, $allowed_extensions) || !in_array($mime, $allowed_mimes)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid side image type. Use JPG, PNG, or WEBP only.']);
    exit;
}

$filename = time() . '_' . substr(md5(uniqid()), 0, 6) . '_side.' . $ext;
if (move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
    $uploaded_paths['side_view_img'] = 'public/uploads/' . $filename;
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to save Side View image.']);
    exit;
}

// Process Optional Images
foreach ($optional_fields as $field) {
    if (isset($_FILES[$field]) && $_FILES[$field]['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES[$field];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        
        if (!in_array($ext, $allowed_extensions) || !in_array($mime, $allowed_mimes)) {
            // Cleanup side image on fail
            if (file_exists($upload_dir . $filename)) {
                unlink($upload_dir . $filename);
            }
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => "Invalid image type for " . str_replace('_', ' ', $field) . ". Use JPG, PNG, or WEBP."]);
            exit;
        }
        
        $suffix = str_replace('_view_img', '', $field);
        $opt_filename = time() . '_' . substr(md5(uniqid()), 0, 6) . '_' . $suffix . '.' . $ext;
        
        if (move_uploaded_file($file['tmp_name'], $upload_dir . $opt_filename)) {
            $uploaded_paths[$field] = 'public/uploads/' . $opt_filename;
        } else {
            // Cleanup side image on fail
            if (file_exists($upload_dir . $filename)) {
                unlink($upload_dir . $filename);
            }
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => "Failed to save " . str_replace('_', ' ', $field)]);
            exit;
        }
    }
}

// 8. Record the design into MySQL database
try {
    $sql = "INSERT INTO shoes (name, slug, price, description, side_view_img, top_view_img, sole_view_img, status, type) 
            VALUES (:name, :slug, :price, :description, :side_view_img, :top_view_img, :sole_view_img, :status, :type)";
            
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
        'type'          => $type
    ]);
    
    $insert_id = $pdo->lastInsertId();
    
    echo json_encode([
        'success' => true,
        'message' => 'Design successfully published to the showroom catalog.',
        'shoe'    => [
            'id'            => $insert_id,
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
    
    // Clean up uploaded physical files if DB insert fails
    foreach ($uploaded_paths as $path) {
        if ($path) {
            $full_path = __DIR__ . '/../' . $path;
            if (file_exists($full_path)) {
                unlink($full_path);
            }
        }
    }
    
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error. Transaction aborted, uploaded files removed.']);
    exit;
}
