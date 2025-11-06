<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

// Handle preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$dataFile = 'videos.json';

// Initialize file if it doesn't exist
if (!file_exists($dataFile)) {
    file_put_contents($dataFile, json_encode([]));
}

// GET - Retrieve all videos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $videos = json_decode(file_get_contents($dataFile), true);
    if (!is_array($videos)) {
        $videos = [];
    }
    echo json_encode($videos);
    exit();
}

// POST - Add new video
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['url']) || empty($input['url'])) {
        echo json_encode(['success' => false, 'message' => 'URL is required']);
        exit();
    }
    
    $videos = json_decode(file_get_contents($dataFile), true);
    if (!is_array($videos)) {
        $videos = [];
    }
    
    // Generate new ID
    $newId = 1;
    if (!empty($videos)) {
        $ids = array_column($videos, 'id');
        $newId = max($ids) + 1;
    }
    
    $newVideo = [
        'id' => $newId,
        'url' => $input['url'],
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    $videos[] = $newVideo;
    
    if (file_put_contents($dataFile, json_encode($videos, JSON_PRETTY_PRINT))) {
        echo json_encode(['success' => true, 'message' => 'Video added successfully', 'video' => $newVideo]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to save video']);
    }
    exit();
}

// PUT - Update existing video
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['id']) || !isset($input['url'])) {
        echo json_encode(['success' => false, 'message' => 'ID and URL are required']);
        exit();
    }
    
    $videos = json_decode(file_get_contents($dataFile), true);
    if (!is_array($videos)) {
        $videos = [];
    }
    
    $updated = false;
    foreach ($videos as &$video) {
        if ($video['id'] == $input['id']) {
            $video['url'] = $input['url'];
            $video['updated_at'] = date('Y-m-d H:i:s');
            $updated = true;
            break;
        }
    }
    
    if ($updated) {
        if (file_put_contents($dataFile, json_encode($videos, JSON_PRETTY_PRINT))) {
            echo json_encode(['success' => true, 'message' => 'Video updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update video']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Video not found']);
    }
    exit();
}

// DELETE - Remove video
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['id'])) {
        echo json_encode(['success' => false, 'message' => 'ID is required']);
        exit();
    }
    
    $videos = json_decode(file_get_contents($dataFile), true);
    if (!is_array($videos)) {
        $videos = [];
    }
    
    $filteredVideos = array_filter($videos, function($video) use ($input) {
        return $video['id'] != $input['id'];
    });
    
    if (count($filteredVideos) < count($videos)) {
        if (file_put_contents($dataFile, json_encode(array_values($filteredVideos), JSON_PRETTY_PRINT))) {
            echo json_encode(['success' => true, 'message' => 'Video deleted successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete video']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Video not found']);
    }
    exit();
}

// Invalid request method
echo json_encode(['success' => false, 'message' => 'Invalid request method']);
?>

