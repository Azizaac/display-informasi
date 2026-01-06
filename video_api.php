<?php
header('Content-Type: application/json');
require_once 'config.php';

// Upload directory
$upload_dir = __DIR__ . '/uploads/videos/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Function to handle video file upload
function handleVideoUpload($file, $upload_dir, $old_url = null) {
    // If old_url is a local file, delete it
    if ($old_url && strpos($old_url, 'uploads/videos/') !== false) {
        $old_path = __DIR__ . '/' . $old_url;
        if (file_exists($old_path)) {
            @unlink($old_path);
        }
    }
    
    // If no file uploaded, return old URL or empty
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return $old_url ? $old_url : '';
    }
    
    // Validate file type
    $allowed_types = ['video/mp4', 'video/webm', 'video/ogg', 'video/quicktime'];
    $file_type = $file['type'];
    if (!in_array($file_type, $allowed_types)) {
        throw new Exception('Tipe file tidak didukung. Hanya MP4, WEBM, OGG, dan MOV yang diizinkan.');
    }
    
    // Validate file size (max 100MB)
    $max_size = 100 * 1024 * 1024; // 100MB
    if ($file['size'] > $max_size) {
        throw new Exception('Ukuran file terlalu besar. Maksimal 100MB.');
    }
    
    // Generate unique filename
    $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $file_name = 'video_' . time() . '_' . uniqid() . '.' . $file_ext;
    $file_path = $upload_dir . $file_name;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        return 'uploads/videos/' . $file_name;
    } else {
        throw new Exception('Gagal mengupload file.');
    }
}

// Function to extract YouTube ID from URL
function getYouTubeId($url) {
    $youtube_id = '';
    $pattern = '/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com|youtu\.be)\/(?:watch\?v=|embed\/|v\/|)([\w-]{11})(?:\S+)?/';
    if (preg_match($pattern, $url, $matches)) {
        $youtube_id = $matches[1];
    }
    return $youtube_id;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Get action from GET parameter or POST parameter (for method override)
$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : '');

// Handle method override via POST action
if ($method === 'POST' && $action) {
    if ($action === 'update') {
        $method = 'PUT';
    } elseif ($action === 'delete') {
        $method = 'DELETE';
    }
}

try {
    switch ($method) {
        case 'GET':
            if ($action === 'read' || $action === '') {
                // Read all videos (only active ones for public display)
                $activeOnly = isset($_GET['active_only']) && $_GET['active_only'] == '1';
                
                if ($activeOnly) {
                    $sql = "SELECT * FROM videos WHERE is_active = 1 ORDER BY id DESC";
                } else {
                    $sql = "SELECT * FROM videos ORDER BY id DESC";
                }
                
                $result = $conn->query($sql);
                
                $data = [];
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $data[] = $row;
                    }
                }
                
                echo json_encode([
                    'success' => true,
                    'data' => $data
                ]);
            } elseif ($action === 'read_one') {
                // Read one video by ID
                $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                $stmt = $conn->prepare("SELECT * FROM videos WHERE id = ?");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows > 0) {
                    $row = $result->fetch_assoc();
                    echo json_encode([
                        'success' => true,
                        'data' => $row
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Data tidak ditemukan'
                    ]);
                }
                $stmt->close();
            }
            break;
            
        case 'POST':
            // Create new video or update (via action override)
            $is_update = false;
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            if (isset($_POST['action']) && $_POST['action'] === 'update' && $id > 0) {
                $is_update = true;
            }
            
            // Check if form-data (file upload) or JSON/URL
            $video_url = '';
            $old_url = null;
            
            // If update, get old URL first
            if ($is_update && $id > 0) {
                $stmt_old = $conn->prepare("SELECT video_url FROM videos WHERE id = ?");
                $stmt_old->bind_param("i", $id);
                $stmt_old->execute();
                $result_old = $stmt_old->get_result();
                $old_data = $result_old->fetch_assoc();
                $old_url = $old_data ? $old_data['video_url'] : null;
                $stmt_old->close();
                $video_url = $old_url; // Default: keep old URL
            }
            
            // Priority 1: Check for file upload
            if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
                try {
                    $video_url = handleVideoUpload($_FILES['video_file'], $upload_dir, $old_url);
                    if (empty($video_url)) {
                        throw new Exception('Gagal mengupload video');
                    }
                } catch (Exception $e) {
                    echo json_encode([
                        'success' => false,
                        'message' => $e->getMessage()
                    ]);
                    break;
                }
            } else {
                // Priority 2: Check for URL in POST (form-data) or JSON
                if (isset($_POST['video_url']) && !empty($_POST['video_url'])) {
                    $video_url = $_POST['video_url'];
                } else {
                    $input = json_decode(file_get_contents('php://input'), true);
                    if ($input && isset($input['video_url']) && !empty($input['video_url'])) {
                        $video_url = $input['video_url'];
                    }
                }
            }
            
            // For create, video_url is required
            if (!$is_update && empty($video_url)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Harap upload video atau masukkan URL video'
                ]);
                break;
            }
            
            // Get other fields
            $title = isset($_POST['title']) ? $_POST['title'] : '';
            $description = isset($_POST['description']) ? $_POST['description'] : '';
            
            // Auto-generate thumbnail for YouTube videos
            $thumbnail_url = '';
            if (isset($_POST['thumbnail_url']) && !empty($_POST['thumbnail_url'])) {
                $thumbnail_url = $_POST['thumbnail_url'];
            } else {
                // Try to get YouTube thumbnail
                $youtube_id = getYouTubeId($video_url);
                if ($youtube_id) {
                    $thumbnail_url = "https://img.youtube.com/vi/{$youtube_id}/hqdefault.jpg";
                }
            }
            
            $is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;
            
            if ($is_update && $id > 0) {
                // Update existing
                $stmt = $conn->prepare("UPDATE videos SET video_url = ?, title = ?, description = ?, thumbnail_url = ?, is_active = ? WHERE id = ?");
                $stmt->bind_param("ssssii", $video_url, $title, $description, $thumbnail_url, $is_active, $id);
                
                if ($stmt->execute()) {
                    if ($stmt->affected_rows > 0) {
                        echo json_encode([
                            'success' => true,
                            'message' => 'Video berhasil diupdate'
                        ]);
                    } else {
                        echo json_encode([
                            'success' => false,
                            'message' => 'Data tidak ditemukan atau tidak ada perubahan'
                        ]);
                    }
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Gagal mengupdate video: ' . $stmt->error
                    ]);
                }
                $stmt->close();
            } else {
                // Create new
                $stmt = $conn->prepare("INSERT INTO videos (video_url, title, description, thumbnail_url, is_active) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssi", $video_url, $title, $description, $thumbnail_url, $is_active);
                
                if ($stmt->execute()) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Video berhasil ditambahkan',
                        'id' => $conn->insert_id
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Gagal menambahkan video: ' . $stmt->error
                    ]);
                }
                $stmt->close();
            }
            break;
            
        case 'PUT':
            // Update video
            // Get ID first
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            if (!$id) {
                $input = json_decode(file_get_contents('php://input'), true);
                if (!$input && isset($_POST)) {
                    $input = $_POST;
                    unset($input['action']);
                }
                $id = isset($input['id']) ? intval($input['id']) : 0;
            }
            
            if ($id <= 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID tidak valid'
                ]);
                break;
            }
            
            // Get old video URL
            $stmt_old = $conn->prepare("SELECT video_url FROM videos WHERE id = ?");
            $stmt_old->bind_param("i", $id);
            $stmt_old->execute();
            $result_old = $stmt_old->get_result();
            $old_data = $result_old->fetch_assoc();
            $old_url = $old_data ? $old_data['video_url'] : null;
            $stmt_old->close();
            
            // Handle file upload or URL
            $video_url = $old_url; // Default: keep old URL
            
            // Priority 1: Check for file upload
            if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] === UPLOAD_ERR_OK) {
                // Handle file upload
                try {
                    $video_url = handleVideoUpload($_FILES['video_file'], $upload_dir, $old_url);
                    if (empty($video_url)) {
                        throw new Exception('Gagal mengupload video');
                    }
                } catch (Exception $e) {
                    echo json_encode([
                        'success' => false,
                        'message' => $e->getMessage()
                    ]);
                    break;
                }
            } else {
                // Priority 2: Check for URL in POST or JSON
                if (isset($_POST['video_url']) && !empty($_POST['video_url'])) {
                    $video_url = $_POST['video_url'];
                } else {
                    $input = json_decode(file_get_contents('php://input'), true);
                    if ($input && isset($input['video_url']) && !empty($input['video_url'])) {
                        $video_url = $input['video_url'];
                    }
                }
            }
            
            // Get other fields
            $title = isset($_POST['title']) ? $_POST['title'] : (isset($input['title']) ? $input['title'] : '');
            $description = isset($_POST['description']) ? $_POST['description'] : (isset($input['description']) ? $input['description'] : '');
            
            // Auto-generate thumbnail for YouTube videos if not provided
            $thumbnail_url = '';
            if (isset($_POST['thumbnail_url']) && !empty($_POST['thumbnail_url'])) {
                $thumbnail_url = $_POST['thumbnail_url'];
            } elseif (isset($input['thumbnail_url']) && !empty($input['thumbnail_url'])) {
                $thumbnail_url = $input['thumbnail_url'];
            } else {
                // Try to get YouTube thumbnail
                $youtube_id = getYouTubeId($video_url);
                if ($youtube_id) {
                    $thumbnail_url = "https://img.youtube.com/vi/{$youtube_id}/hqdefault.jpg";
                }
            }
            
            $is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : (isset($input['is_active']) ? intval($input['is_active']) : 1);
            
            $stmt = $conn->prepare("UPDATE videos SET video_url = ?, title = ?, description = ?, thumbnail_url = ?, is_active = ? WHERE id = ?");
            $stmt->bind_param("ssssii", $video_url, $title, $description, $thumbnail_url, $is_active, $id);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Video berhasil diupdate'
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Data tidak ditemukan atau tidak ada perubahan'
                    ]);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal mengupdate video: ' . $stmt->error
                ]);
            }
            $stmt->close();
            break;
            
        case 'DELETE':
            // Delete video
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input && isset($_POST)) {
                $input = $_POST;
            }
            $id = isset($input['id']) ? intval($input['id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
            
            if ($id <= 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID tidak valid'
                ]);
                break;
            }
            
            // Get video URL before deleting
            $stmt_get = $conn->prepare("SELECT video_url FROM videos WHERE id = ?");
            $stmt_get->bind_param("i", $id);
            $stmt_get->execute();
            $result_get = $stmt_get->get_result();
            if ($result_get->num_rows > 0) {
                $row = $result_get->fetch_assoc();
                $video_url = $row['video_url'];
                
                // Delete file if it's a local file
                if ($video_url && strpos($video_url, 'uploads/videos/') !== false) {
                    $file_path = __DIR__ . '/' . $video_url;
                    if (file_exists($file_path)) {
                        @unlink($file_path);
                    }
                }
            }
            $stmt_get->close();
            
            $stmt = $conn->prepare("DELETE FROM videos WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Video berhasil dihapus'
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Data tidak ditemukan'
                    ]);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal menghapus video: ' . $stmt->error
                ]);
            }
            $stmt->close();
            break;
            
        default:
            echo json_encode([
                'success' => false,
                'message' => 'Method tidak didukung'
            ]);
            break;
    }
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}

$conn->close();
?>
