<?php
// src/shoes-fetcher.php

header('Content-Type: application/json');
require_once '../config/database.php';

$offset = isset($_GET['offset']) ? intval($_GET['offset']) : 0;
$limit = isset($_GET['limit']) ? intval($_GET['limit']) : 10;
$type = isset($_GET['type']) ? trim($_GET['type']) : 'all';

if ($offset < 0 || $limit <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid pagination parameters.']);
    exit;
}

try {
    // 1. Build Query depending on type filter
    if ($type === 'all') {
        $sql = "SELECT id, name, slug, price, side_view_img, type 
                FROM shoes 
                WHERE status = 'published' 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    } else {
        $sql = "SELECT id, name, slug, price, side_view_img, type 
                FROM shoes 
                WHERE status = 'published' AND type = :type 
                ORDER BY created_at DESC 
                LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':type', $type, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    }
    
    $stmt->execute();
    $shoes = $stmt->fetchAll();
    
    // 2. Determine if there is more data
    if ($type === 'all') {
        $countSql = "SELECT COUNT(*) FROM shoes WHERE status = 'published'";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute();
    } else {
        $countSql = "SELECT COUNT(*) FROM shoes WHERE status = 'published' AND type = :type";
        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute(['type' => $type]);
    }
    $totalCount = $countStmt->fetchColumn();
    $has_more = ($offset + count($shoes)) < $totalCount;
    
    echo json_encode([
        'success' => true,
        'shoes' => $shoes,
        'has_more' => $has_more
    ]);
    exit;
    
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error occurred.']);
    exit;
}
