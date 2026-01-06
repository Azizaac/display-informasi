<?php
header('Content-Type: application/json');
require_once 'config.php';

// Upload directory
$upload_dir = __DIR__ . '/uploads/images/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// Function to handle file upload
function handleImageUpload($file, $upload_dir, $old_url = null) {
    // If old_url is a local file, delete it
    if ($old_url && strpos($old_url, 'uploads/images/') !== false) {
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
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $file['type'];
    if (!in_array($file_type, $allowed_types)) {
        throw new Exception('Tipe file tidak didukung. Hanya JPG, PNG, GIF, dan WEBP yang diizinkan.');
    }
    
    // Validate file size (max 5MB)
    $max_size = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $max_size) {
        throw new Exception('Ukuran file terlalu besar. Maksimal 5MB.');
    }
    
    // Generate unique filename
    $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $file_name = 'carousel_' . time() . '_' . uniqid() . '.' . $file_ext;
    $file_path = $upload_dir . $file_name;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $file_path)) {
        return 'uploads/images/' . $file_name;
    } else {
        throw new Exception('Gagal mengupload file.');
    }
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
                // Read all carousel images (only active ones for public display)
                $activeOnly = isset($_GET['active_only']) && $_GET['active_only'] == '1';
                
                if ($activeOnly) {
                    $sql = "SELECT * FROM carousel_images WHERE is_active = 1 ORDER BY order_index ASC, id ASC";
                } else {
                    $sql = "SELECT * FROM carousel_images ORDER BY order_index ASC, id ASC";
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
                // Read one carousel image by ID
                $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                $stmt = $conn->prepare("SELECT * FROM carousel_images WHERE id = ?");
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
            // Create new carousel image or update (via action override)
            $is_update = false;
            $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
            if (isset($_POST['action']) && $_POST['action'] === 'update' && $id > 0) {
                $is_update = true;
            }
            
            // Check if form-data (file upload) or JSON/URL
            $image_url = '';
            $old_url = null;
            
            // If update, get old URL first
            if ($is_update && $id > 0) {
                $stmt_old = $conn->prepare("SELECT image_url FROM carousel_images WHERE id = ?");
                $stmt_old->bind_param("i", $id);
                $stmt_old->execute();
                $result_old = $stmt_old->get_result();
                $old_data = $result_old->fetch_assoc();
                $old_url = $old_data ? $old_data['image_url'] : null;
                $stmt_old->close();
                $image_url = $old_url; // Default: keep old URL
            }
            
            // Priority 1: Check for file upload
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                try {
                    $image_url = handleImageUpload($_FILES['image_file'], $upload_dir, $old_url);
                    if (empty($image_url)) {
                        throw new Exception('Gagal mengupload gambar');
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
                if (isset($_POST['image_url']) && !empty($_POST['image_url'])) {
                    $image_url = $_POST['image_url'];
                } else {
                    $input = json_decode(file_get_contents('php://input'), true);
                    if ($input && isset($input['image_url']) && !empty($input['image_url'])) {
                        $image_url = $input['image_url'];
                    }
                }
            }
            
            // For create, image_url is required
            if (!$is_update && empty($image_url)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Harap upload gambar atau masukkan URL gambar'
                ]);
                break;
            }
            
            // Get other fields
            $caption = isset($_POST['caption']) ? $_POST['caption'] : '';
            $order_index = isset($_POST['order_index']) ? intval($_POST['order_index']) : 0;
            $is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 1;
            
            if ($is_update && $id > 0) {
                // Update existing
                $stmt = $conn->prepare("UPDATE carousel_images SET image_url = ?, caption = ?, order_index = ?, is_active = ? WHERE id = ?");
                $stmt->bind_param("ssiii", $image_url, $caption, $order_index, $is_active, $id);
                
                if ($stmt->execute()) {
                    if ($stmt->affected_rows > 0) {
                        echo json_encode([
                            'success' => true,
                            'message' => 'Gambar berhasil diupdate'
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
                        'message' => 'Gagal mengupdate gambar: ' . $stmt->error
                    ]);
                }
                $stmt->close();
            } else {
                // Create new
                $stmt = $conn->prepare("INSERT INTO carousel_images (image_url, caption, order_index, is_active) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssii", $image_url, $caption, $order_index, $is_active);
                
                if ($stmt->execute()) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Gambar berhasil ditambahkan',
                        'id' => $conn->insert_id
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Gagal menambahkan gambar: ' . $stmt->error
                    ]);
                }
                $stmt->close();
            }
            break;
            
        case 'PUT':
            // Update carousel image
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
            
            // Get old image URL
            $stmt_old = $conn->prepare("SELECT image_url FROM carousel_images WHERE id = ?");
            $stmt_old->bind_param("i", $id);
            $stmt_old->execute();
            $result_old = $stmt_old->get_result();
            $old_data = $result_old->fetch_assoc();
            $old_url = $old_data ? $old_data['image_url'] : null;
            $stmt_old->close();
            
            // Handle file upload or URL
            $image_url = $old_url; // Default: keep old URL
            
            // Priority 1: Check for file upload
            if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] === UPLOAD_ERR_OK) {
                // Handle file upload
                try {
                    $image_url = handleImageUpload($_FILES['image_file'], $upload_dir, $old_url);
                    if (empty($image_url)) {
                        throw new Exception('Gagal mengupload gambar');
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
                if (isset($_POST['image_url']) && !empty($_POST['image_url'])) {
                    $image_url = $_POST['image_url'];
                } else {
                    $input = json_decode(file_get_contents('php://input'), true);
                    if ($input && isset($input['image_url']) && !empty($input['image_url'])) {
                        $image_url = $input['image_url'];
                    }
                }
            }
            
            // Get other fields
            $caption = isset($_POST['caption']) ? $_POST['caption'] : (isset($input['caption']) ? $input['caption'] : '');
            $order_index = isset($_POST['order_index']) ? intval($_POST['order_index']) : (isset($input['order_index']) ? intval($input['order_index']) : 0);
            $is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : (isset($input['is_active']) ? intval($input['is_active']) : 1);
            
            $stmt = $conn->prepare("UPDATE carousel_images SET image_url = ?, caption = ?, order_index = ?, is_active = ? WHERE id = ?");
            $stmt->bind_param("ssiii", $image_url, $caption, $order_index, $is_active, $id);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Gambar berhasil diupdate'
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
                    'message' => 'Gagal mengupdate gambar: ' . $stmt->error
                ]);
            }
            $stmt->close();
            break;
            
        case 'DELETE':
            // Delete carousel image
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
            
            // Get image URL before deleting
            $stmt_get = $conn->prepare("SELECT image_url FROM carousel_images WHERE id = ?");
            $stmt_get->bind_param("i", $id);
            $stmt_get->execute();
            $result_get = $stmt_get->get_result();
            if ($result_get->num_rows > 0) {
                $row = $result_get->fetch_assoc();
                $image_url = $row['image_url'];
                
                // Delete file if it's a local file
                if ($image_url && strpos($image_url, 'uploads/images/') !== false) {
                    $file_path = __DIR__ . '/' . $image_url;
                    if (file_exists($file_path)) {
                        @unlink($file_path);
                    }
                }
            }
            $stmt_get->close();
            
            $stmt = $conn->prepare("DELETE FROM carousel_images WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Gambar berhasil dihapus'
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
                    'message' => 'Gagal menghapus gambar: ' . $stmt->error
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
