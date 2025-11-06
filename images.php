<?php
// Enable CORS
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

// Helper: parse input for PUT & DELETE
function getParsedInput() {
    return json_decode(file_get_contents('php://input'), true);
}

switch ($_SERVER['REQUEST_METHOD']) {
    // 🟢 READ: List all images
    case 'GET':
        $files = [];
        $dir = scandir($uploadDir);
        foreach ($dir as $file) {
            if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'])) {
                if ($file !== '.' && $file !== '..') {
                    $files[] = $file;
                }
            }
        }
        echo json_encode($files);
        break;

    // 🟡 CREATE or UPDATE
    case 'POST':
        if (!isset($_FILES['image'])) {
            http_response_code(400);
            echo json_encode(['error' => 'No image uploaded']);
            exit;
        }

        $file = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png'];
        if (!in_array($file['type'], $allowedTypes)) {
            http_response_code(400);
            echo json_encode(['error' => 'Only JPG and PNG allowed']);
            exit;
        }

        // ✅ UPDATE if 'old' field is set
        if (!empty($_POST['old'])) {
            $oldFilename = basename($_POST['old']);
            $target = $uploadDir . $oldFilename;

            if (file_exists($target)) {
                unlink($target); // Delete old image
            }

            if (move_uploaded_file($file['tmp_name'], $target)) {
                echo json_encode(['success' => true, 'filename' => $oldFilename, 'action' => 'updated']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Update failed']);
            }
        } else {
            // 🟡 CREATE new image
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = time() . '-' . uniqid() . '.' . $ext;
            $target = $uploadDir . $filename;

            if (move_uploaded_file($file['tmp_name'], $target)) {
                echo json_encode(['success' => true, 'filename' => $filename, 'action' => 'created']);
            } else {
                http_response_code(500);
                echo json_encode(['error' => 'Upload failed']);
            }
        }
        break;

    // 🔴 DELETE
    case 'DELETE':
        $input = getParsedInput();
        $filename = basename($input['filename'] ?? '');
        $filepath = $uploadDir . $filename;

        if (file_exists($filepath)) {
            unlink($filepath);
            echo json_encode(['success' => true]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'File not found']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}
?>
