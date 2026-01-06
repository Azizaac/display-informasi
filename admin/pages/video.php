<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions.php';

$video_list = [];
$sql = "SELECT * FROM videos ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $video_list[] = $row;
    }
}
$conn->close();
?>
<div class="content-header">
    <h1>🎥 Video</h1>
    <button class="btn-add" onclick="openModal()">➕ Tambah Video</button>
</div>

<div id="alertContainer"></div>

<div class="table-section">
    <div class="table-wrapper">
        <?php if (empty($video_list)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h3>Belum ada video</h3>
                <p>Klik tombol "Tambah Video" untuk menambah video</p>
            </div>
        <?php else: ?>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Thumbnail</th>
                        <th>Judul</th>
                        <th>URL Video</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($video_list as $video): 
                        $thumb_url = getFileUrl($video['thumbnail_url']);
                    ?>
                        <tr>
                            <td><?php echo $video['id']; ?></td>
                            <td>
                                <?php if ($thumb_url): ?>
                                    <img src="<?php echo htmlspecialchars($thumb_url); ?>" 
                                         alt="Thumbnail" 
                                         style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;"
                                         onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'80\' height=\'50\'%3E%3Crect fill=\'%23333\' width=\'80\' height=\'50\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\' font-size=\'12\'%3ENo Image%3C/text%3E%3C/svg%3E';">
                                <?php else: ?>
                                    <div style="width: 80px; height: 50px; background: #2a2a2a; border-radius: 4px; display: flex; align-items: center; justify-content: center;">🎥</div>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($video['title'] ?: '-'); ?></td>
                            <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?php echo htmlspecialchars($video['video_url']); ?>
                            </td>
                            <td><span class="status-badge <?php echo $video['is_active'] ? 'active' : 'inactive'; ?>"><?php echo $video['is_active'] ? '✓ Aktif' : '✗ Nonaktif'; ?></span></td>
                            <td class="action-buttons">
                                <button class="btn-action btn-edit" onclick="editVideo(<?php echo $video['id']; ?>)">✏️ Edit</button>
                                <button class="btn-action btn-delete" onclick="deleteVideo(<?php echo $video['id']; ?>)">🗑️ Hapus</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- Modal -->
<div id="modal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">➕ Tambah Video</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="videoForm" onsubmit="saveVideo(event)" enctype="multipart/form-data">
            <div class="modal-body">
                <div id="formAlert"></div>
                <input type="hidden" id="videoId" name="id">
                
                <div class="form-group">
                    <label for="videoFile">📤 Upload Video (Opsional)</label>
                    <input type="file" id="videoFile" name="video_file" accept="video/*">
                    <small>Upload file atau isi URL YouTube di bawah (pilih salah satu)</small>
                </div>

                <div class="form-group">
                    <label for="videoUrl">🎥 URL Video (YouTube) (Opsional)</label>
                    <input type="text" id="videoUrl" name="video_url" placeholder="https://youtube.com/watch?v=... atau uploads/videos/file.mp4">
                    <small>Isi URL YouTube jika tidak menggunakan upload file</small>
                </div>

                <div class="form-group">
                    <label for="title">📝 Judul</label>
                    <input type="text" id="title" name="title" placeholder="Judul video (opsional)">
                </div>

                <div class="form-group">
                    <label for="description">📄 Deskripsi</label>
                    <textarea id="description" name="description" rows="3" placeholder="Deskripsi video (opsional)"></textarea>
                </div>

                <div class="form-group">
                    <label for="thumbnail">🖼️ URL Thumbnail</label>
                    <input type="url" id="thumbnail" name="thumbnail_url" placeholder="https://example.com/thumbnail.jpg">
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox" id="isActive" name="is_active" checked>
                        <span>Aktif</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn btn-primary">💾 Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="../assets/js/admin.js"></script>
<script>
// Base path for API calls
const BASE_PATH = '<?php echo getBasePath(); ?>';
console.log('Base path:', BASE_PATH);

// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('Video page loaded');
});

const modal = document.getElementById('modal');
const form = document.getElementById('videoForm');
const modalTitle = document.getElementById('modalTitle');
let editingId = null;

// Verify elements exist
if (!modal) console.error('Modal element not found!');
if (!form) console.error('Form element not found!');
if (!modalTitle) console.error('Modal title element not found!');

function openModal(id = null) {
    editingId = id;
    if (id) {
        modalTitle.textContent = '✏️ Edit Video';
        loadVideo(id);
    } else {
        modalTitle.textContent = '➕ Tambah Video';
        form.reset();
        document.getElementById('videoId').value = '';
        // Set checkbox to checked by default for new data
        const isActiveCheckbox = document.getElementById('isActive');
        if (isActiveCheckbox) {
            isActiveCheckbox.checked = true;
            const isActiveLabel = isActiveCheckbox.closest('label[style*="display: flex"]');
            if (isActiveLabel) {
                isActiveLabel.classList.add('checked');
            }
        }
    }
    document.getElementById('formAlert').innerHTML = '';
    modal.style.display = 'block';
}

function closeModal() {
    modal.style.display = 'none';
    form.reset();
    editingId = null;
}

function loadVideo(id) {
    console.log('Loading video with id:', id);
    fetch(`${BASE_PATH}/video_api.php?action=read_one&id=${id}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error('Network response was not ok: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Loaded data:', data);
            if (data.success && data.data) {
                const video = data.data;
                document.getElementById('videoId').value = video.id || '';
                document.getElementById('videoUrl').value = video.video_url || '';
                document.getElementById('title').value = video.title || '';
                document.getElementById('description').value = video.description || '';
                document.getElementById('thumbnail').value = video.thumbnail_url || '';
                const isActiveCheckbox = document.getElementById('isActive');
                isActiveCheckbox.checked = video.is_active == 1;
                const isActiveLabel = isActiveCheckbox.closest('label[style*="display: flex"]');
                if (isActiveLabel) {
                    if (isActiveCheckbox.checked) {
                        isActiveLabel.classList.add('checked');
                    } else {
                        isActiveLabel.classList.remove('checked');
                    }
                }
            } else {
                showAlert('formAlert', data.message || 'Gagal memuat data', 'error');
            }
        })
        .catch(error => {
            console.error('Error loading video:', error);
            showAlert('formAlert', 'Error: ' + (error.message || 'Terjadi kesalahan saat memuat data'), 'error');
        });
}

function editVideo(id) {
    openModal(id);
}

function saveVideo(event) {
    event.preventDefault();
    const formData = new FormData(form);
    
    const videoId = document.getElementById('videoId').value;
    const videoFile = document.getElementById('videoFile').files[0];
    const videoUrl = document.getElementById('videoUrl').value.trim();
    
    // Validasi hanya untuk data baru, atau jika edit tapi tidak ada file/URL baru
    if (!videoId && !videoFile && !videoUrl) {
        showAlert('formAlert', 'Harap upload video atau masukkan URL YouTube', 'error');
        return;
    }
    
    // Jika edit, pastikan ada file baru atau URL, atau biarkan kosong (akan menggunakan data yang ada)

    formData.append('title', document.getElementById('title').value);
    formData.append('description', document.getElementById('description').value);
    const thumbnailUrl = document.getElementById('thumbnail').value;
    if (thumbnailUrl) {
        formData.append('thumbnail_url', thumbnailUrl);
    }
    formData.append('is_active', document.getElementById('isActive').checked ? 1 : 0);
    
    const id = document.getElementById('videoId').value;
    if (id) {
        formData.append('id', id);
        formData.append('action', 'update');
        // Jika edit dan tidak ada file/URL baru, kirim URL yang ada
        if (!videoFile && !videoUrl) {
            // URL sudah ada di form, tidak perlu append lagi
            // API akan menggunakan old_url jika tidak ada file/URL baru
        } else if (videoUrl) {
            formData.append('video_url', videoUrl);
        }
    } else if (videoUrl) {
        // Untuk data baru, append URL jika ada
        formData.append('video_url', videoUrl);
    }

    fetch(`${BASE_PATH}/video_api.php`, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            showAlert('alertContainer', result.message, 'success');
            closeModal();
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('formAlert', result.message || 'Gagal menyimpan data', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('formAlert', 'Error: ' + (error.message || 'Terjadi kesalahan saat menyimpan data'), 'error');
    });
}

function deleteVideo(id) {
    if (!confirm('⚠️ Apakah Anda yakin ingin menghapus video ini?')) return;
    fetch(`${BASE_PATH}/video_api.php`, {
        method: 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(result => {
        if (result.success) {
            showAlert('alertContainer', result.message, 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert('alertContainer', result.message || 'Gagal menghapus data', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('alertContainer', 'Error: ' + (error.message || 'Terjadi kesalahan saat menghapus data'), 'error');
    });
}
</script>
