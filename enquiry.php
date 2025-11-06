<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$enquiryFile = 'enquiries.json';

// Initialize storage if it doesn't exist
if (!file_exists($enquiryFile)) {
    file_put_contents($enquiryFile, json_encode([]));
}

// Read data
$enquiries = json_decode(file_get_contents($enquiryFile), true);

// GET: Fetch all enquiries
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode($enquiries);
    exit;
}

// POST: Add new enquiry
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);

    // Basic validation
    if (
        empty($input['name']) || empty($input['email']) ||
        empty($input['phone']) || empty($input['location']) || empty($input['description'])
    ) {
        http_response_code(400);
        echo json_encode(['error' => 'All fields are required']);
        exit;
    }

    $input['id'] = time(); // simple unique ID using timestamp
    $enquiries[] = $input;

    file_put_contents($enquiryFile, json_encode($enquiries, JSON_PRETTY_PRINT));
    echo json_encode(['success' => true, 'message' => 'Enquiry added']);
    exit;
}

// DELETE: Delete enquiry by ID
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $input = json_decode(file_get_contents("php://input"), true);
    $id = $input['id'] ?? null;

    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'ID required']);
        exit;
    }

    $enquiries = array_filter($enquiries, fn($enq) => $enq['id'] != $id);
    file_put_contents($enquiryFile, json_encode(array_values($enquiries), JSON_PRETTY_PRINT));

    echo json_encode(['success' => true, 'message' => 'Enquiry deleted']);
    exit;
}

// Unsupported method
http_response_code(405);
echo json_encode(['error' => 'Method not allowed']);
exit;
?>
