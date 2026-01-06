<?php
header('Content-Type: application/json');
require_once 'config.php';

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle method override via POST action
// Get action from POST first (for method override)
$action = '';
if ($method === 'POST') {
    $post_input = json_decode(file_get_contents('php://input'), true);
    if (!$post_input && isset($_POST)) {
        $post_input = $_POST;
    }
    if (isset($post_input['action'])) {
        $action = $post_input['action'];
        if ($action === 'update') {
            $method = 'PUT';
        } elseif ($action === 'delete') {
            $method = 'DELETE';
        }
    }
}

// Get action from GET parameter if not set from POST
if (empty($action)) {
    $action = isset($_GET['action']) ? $_GET['action'] : '';
}

try {
    switch ($method) {
        case 'GET':
            if ($action === 'read' || $action === '') {
                // Read all jadwal
                $sql = "SELECT * FROM jadwal ORDER BY tanggal ASC, waktu_mulai ASC";
                $result = $conn->query($sql);
                
                $data = [];
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $data[] = $row;
                    }
                }
                
                echo json_encode([
                    'success' => true,
                    'data' => $data
                ]);
            } elseif ($action === 'read_one') {
                // Read one jadwal by ID
                $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                $stmt = $conn->prepare("SELECT * FROM jadwal WHERE id = ?");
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
            // Create new jadwal (update and delete are handled via method override)
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input && isset($_POST)) {
                $input = $_POST;
            }
            
            // If action is set to delete or update, it should have been handled by method override
            // This should not happen, but just in case return error
            if (isset($input['action']) && $input['action'] === 'delete') {
                echo json_encode([
                    'success' => false,
                    'message' => 'Delete request should use DELETE method'
                ]);
                break;
            }
            
            // Check if this is an update request (should not happen, but just in case)
            if (isset($input['action']) && $input['action'] === 'update') {
                // Handle as update
                if (!isset($input['id']) || !isset($input['tanggal']) || 
                    !isset($input['waktu_mulai']) || !isset($input['waktu_selesai']) || 
                    !isset($input['agenda']) || !isset($input['lokasi'])) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Data tidak lengkap'
                    ]);
                    break;
                }
                
                $id = intval($input['id']);
                $tanggal = $input['tanggal'];
                $waktu_mulai = $input['waktu_mulai'];
                $waktu_selesai = $input['waktu_selesai'];
                $agenda = $input['agenda'];
                $lokasi = $input['lokasi'];
                $pic = isset($input['pic']) ? $input['pic'] : null;

                $stmt = $conn->prepare("UPDATE jadwal SET tanggal = ?, waktu_mulai = ?, waktu_selesai = ?, agenda = ?, lokasi = ?, pic = ? WHERE id = ?");
                $stmt->bind_param("ssssssi", $tanggal, $waktu_mulai, $waktu_selesai, $agenda, $lokasi, $pic, $id);
                
                if ($stmt->execute()) {
                    if ($stmt->affected_rows > 0) {
                        echo json_encode([
                            'success' => true,
                            'message' => 'Data berhasil diupdate'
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
                        'message' => 'Gagal mengupdate data: ' . $stmt->error
                    ]);
                }
                $stmt->close();
            } else {
                // Handle as create
                if (!isset($input['tanggal']) || !isset($input['waktu_mulai']) || 
                    !isset($input['waktu_selesai']) || !isset($input['agenda']) || 
                    !isset($input['lokasi'])) {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Data tidak lengkap'
                    ]);
                    break;
                }
                
                $tanggal = $input['tanggal'];
                $waktu_mulai = $input['waktu_mulai'];
                $waktu_selesai = $input['waktu_selesai'];
                $agenda = $input['agenda'];
                $lokasi = $input['lokasi'];
                $pic = isset($input['pic']) ? $input['pic'] : null;

                $stmt = $conn->prepare("INSERT INTO jadwal (tanggal, waktu_mulai, waktu_selesai, agenda, lokasi, pic) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->bind_param("ssssss", $tanggal, $waktu_mulai, $waktu_selesai, $agenda, $lokasi, $pic);
                
                if ($stmt->execute()) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Data berhasil ditambahkan',
                        'id' => $conn->insert_id
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Gagal menambahkan data: ' . $stmt->error
                    ]);
                }
                $stmt->close();
            }
            break;
            
        case 'PUT':
            // Update jadwal
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input && isset($_POST)) {
                $input = $_POST;
                unset($input['action']);
            }
            
            if (!isset($input['id']) || !isset($input['tanggal']) || 
                !isset($input['waktu_mulai']) || !isset($input['waktu_selesai']) || 
                !isset($input['agenda']) || !isset($input['lokasi'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Data tidak lengkap'
                ]);
                break;
            }
            
            $id = intval($input['id']);
            $tanggal = $input['tanggal'];
            $waktu_mulai = $input['waktu_mulai'];
            $waktu_selesai = $input['waktu_selesai'];
            $agenda = $input['agenda'];
            $lokasi = $input['lokasi'];
            $pic = isset($input['pic']) ? $input['pic'] : null;

            $stmt = $conn->prepare("UPDATE jadwal SET tanggal = ?, waktu_mulai = ?, waktu_selesai = ?, agenda = ?, lokasi = ?, pic = ? WHERE id = ?");
            $stmt->bind_param("ssssssi", $tanggal, $waktu_mulai, $waktu_selesai, $agenda, $lokasi, $pic, $id);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Data berhasil diupdate'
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
                    'message' => 'Gagal mengupdate data: ' . $stmt->error
                ]);
            }
            $stmt->close();
            break;
            
        case 'DELETE':
            // Delete jadwal
            $input = json_decode(file_get_contents('php://input'), true);
            if (!$input && isset($_POST)) {
                $input = $_POST;
            }
            // Remove action from input if exists
            if (isset($input['action'])) {
                unset($input['action']);
            }
            $id = isset($input['id']) ? intval($input['id']) : (isset($_GET['id']) ? intval($_GET['id']) : 0);
            
            if ($id <= 0) {
                echo json_encode([
                    'success' => false,
                    'message' => 'ID tidak valid'
                ]);
                break;
            }
            
            $stmt = $conn->prepare("DELETE FROM jadwal WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            if ($stmt->execute()) {
                if ($stmt->affected_rows > 0) {
                    echo json_encode([
                        'success' => true,
                        'message' => 'Data berhasil dihapus'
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
                    'message' => 'Gagal menghapus data: ' . $stmt->error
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
