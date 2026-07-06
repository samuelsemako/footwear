<?php
// src/order-handler.php

header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);
$shoe_id = isset($input['shoe_id']) ? intval($input['shoe_id']) : 0;
$name = isset($input['customer_name']) ? trim($input['customer_name']) : '';
$whatsapp = isset($input['customer_whatsapp']) ? trim($input['customer_whatsapp']) : '';

if ($shoe_id <= 0 || empty($name) || empty($whatsapp)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please provide both your name and WhatsApp number.']);
    exit;
}

try {
    // 1. Verify that the shoe exists
    $stmt = $pdo->prepare("SELECT id, name, price FROM shoes WHERE id = :id AND status = 'published' LIMIT 1");
    $stmt->execute(['id' => $shoe_id]);
    $shoe = $stmt->fetch();
    
    if (!$shoe) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'The selected shoe style is no longer available.']);
        exit;
    }
    
    // 2. Insert order details into the orders database table
    $insert = $pdo->prepare("INSERT INTO orders (shoe_id, customer_name, customer_whatsapp) VALUES (:shoe_id, :name, :whatsapp)");
    $insert->execute([
        'shoe_id' => $shoe_id,
        'name'    => $name,
        'whatsapp' => $whatsapp
    ]);
    
    $order_id = $pdo->lastInsertId();
    
    // 3. Dispatch Background WhatsApp Notification
    // This executes silently in the background without redirecting the customer.
    $whatsapp_sent = dispatchWhatsAppNotification($order_id, $name, $whatsapp, $shoe);
    
    echo json_encode([
        'success' => true,
        'message' => 'Your order has been placed successfully. We will message you on WhatsApp soon!',
        'order_id' => $order_id
    ]);
    exit;
    
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error. Please try again.']);
    exit;
}

/**
 * Sends a background API request to notify the owner on WhatsApp.
 * Uses a modular curl structure that can be easily activated with credentials.
 */
function dispatchWhatsAppNotification($order_id, $customer_name, $customer_whatsapp, $shoe) {
    $owner_phone = "2348107244380"; // Your WhatsApp number
    $formatted_price = number_format($shoe['price'], 2);
    
    // Message Template
    $message = "🔔 New Order #{$order_id}\n\n"
             . "Shoe: {$shoe['name']}\n"
             . "Price: ₦{$formatted_price}\n\n"
             . "Customer Name: {$customer_name}\n"
             . "Customer WhatsApp: {$customer_whatsapp}";

    // --- INTEGRATION METHOD 1: Twilio WhatsApp API (Background) ---
    // If you decide to use Twilio, fill in these credentials:
    $twilio_sid = "";     // e.g. "ACXXXXXXXXXXXXXXXXXXXX"
    $twilio_token = "";   // e.g. "your_auth_token"
    $twilio_number = "";  // e.g. "whatsapp:+14155238886" (Twilio sandbox or verified sender)
    
    if (!empty($twilio_sid) && !empty($twilio_token)) {
        $url = "https://api.twilio.com/2010-04-01/Accounts/{$twilio_sid}/Messages.json";
        $data = [
            'From' => $twilio_number,
            'To'   => "whatsapp:+{$owner_phone}",
            'Body' => $message
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_USERPWD, "{$twilio_sid}:{$twilio_token}");
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        curl_close($ch);
        
        if ($response) {
            return true;
        }
    }
    
    // --- INTEGRATION METHOD 2: Official Meta Cloud API (Background) ---
    // If you decide to use official Facebook developer API, fill in these:
    $meta_access_token = ""; // e.g. "EAAG..."
    $phone_number_id = "";   // e.g. "1039..."
    
    if (!empty($meta_access_token) && !empty($phone_number_id)) {
        $url = "https://graph.facebook.com/v17.0/{$phone_number_id}/messages";
        $data = [
            'messaging_product' => 'whatsapp',
            'to'                => $owner_phone,
            'type'              => 'text',
            'text'              => [
                'body' => $message
            ]
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$meta_access_token}",
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $response = curl_exec($ch);
        curl_close($ch);
        
        if ($response) {
            return true;
        }
    }
    
    // If no credentials are set, log to PHP error logs for tracking/simulation
    error_log("WhatsApp Background Notification Queue:\n{$message}");
    return false;
}
