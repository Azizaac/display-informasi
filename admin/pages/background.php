<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions.php';

$background_list = [];
$sql = "SELECT * FROM background_images ORDER BY id DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $background_list[] = $row;
    }
}
$conn->close();
?>
<div class="content-header">
    <h1>🖼️ Background Foto</h1>
    <button class="btn-add" onclick="openModal()">➕ Tambah Background</button>
</div>

<div id="alertContainer"></div>

<div class="table-section">
    <div class="table-wrapper">
        <?php if (empty($background_list)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h3>Belum ada background</h3>
                <p>Klik tombol "Tambah Background" untuk menambah background baru</p>
            </div>
        <?php else: ?>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Posisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($background_list as $bg): 
                        $img_url = getFileUrl($bg['image_url']);
                    ?>
                        <tr>
                            <td><?php echo $bg['id']; ?></td>
                            <td>
                                <img src="<?php echo htmlspecialchars($img_url); ?>" 
                                     alt="Background" 
                                     style="width: 150px; height: 80px; object-fit: cover; border-radius: 4px;"
                                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'150\' height=\'80\'%3E%3Crect fill=\'%23333\' width=\'150\' height=\'80\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\' font-size=\'12\'%3ENo Image%3C/text%3E%3C/svg%3E';">
                            </td>
                            <td><?php echo htmlspecialchars($bg['position']); ?></td>
                            <td><span class="status-badge <?php echo $bg['is_active'] ? 'active' : 'inactive'; ?>"><?php echo $bg['is_active'] ? '✓ Aktif' : '✗ Nonaktif'; ?></span></td>
                            <td class="action-buttons">
                                <button class="btn-action btn-edit" onclick="editBackground(<?php echo $bg['id']; ?>)">✏️ Edit</button>
                                <button class="btn-action btn-delete" onclick="deleteBackground(<?php echo $bg['id']; ?>)">🗑️ Hapus</button>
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
            <h3 id="modalTitle">➕ Tambah Background</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="backgroundForm" onsubmit="saveBackground(event)" enctype="multipart/form-data">
            <div class="modal-body">
                <div id="formAlert"></div>
                <input type="hidden" id="backgroundId" name="id">
                
                <div class="form-group">
                    <label for="backgroundImageFile">📤 Upload Gambar (Opsional)</label>
                    <input type="file" id="backgroundImageFile" name="image_file" accept="image/*" onchange="previewImage(this)">
                    <small>Upload file atau isi URL di bawah (pilih salah satu)</small>
                </div>

                <div class="form-group">
                    <label for="backgroundImageUrl">🖼️ URL Gambar (Opsional)</label>
                    <input type="text" id="backgroundImageUrl" name="image_url" placeholder="https://example.com/image.jpg atau uploads/backgrounds/file.jpg">
                    <small>Isi URL jika tidak menggunakan upload file</small>
                </div>

                <div class="form-group" id="previewContainer" style="display: none;">
                    <label>Preview:</label>
                    <img id="preview" src="" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 8px; margin-top: 10px;">
                </div>

                <div class="form-group">
                    <label for="position">📍 Posisi</label>
                    <select id="position" name="position">
                        <option value="center">Center</option>
                        <option value="top">Top</option>
                        <option value="bottom">Bottom</option>
                        <option value="left">Left</option>
                        <option value="right">Right</option>
                    </select>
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
    console.log('Background page loaded');
});

const modal = document.getElementById('modal');
const form = document.getElementById('backgroundForm');
const modalTitle = document.getElementById('modalTitle');
let editingId = null;

// Verify elements exist
if (!modal) console.error('Modal element not found!');
if (!form) console.error('Form element not found!');
if (!modalTitle) console.error('Modal title element not found!');

function previewImage(input) {
    const preview = document.getElementById('preview');
    const container = document.getElementById('previewContainer');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            container.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        container.style.display = 'none';
    }
}

function openModal(id = null) {
    editingId = id;
    if (id) {
        modalTitle.textContent = '✏️ Edit Background';
        loadBackground(id);
    } else {
        modalTitle.textContent = '➕ Tambah Background';
        form.reset();
        document.getElementById('backgroundId').value = '';
        document.getElementById('previewContainer').style.display = 'none';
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
        document.getElementById('previewContainer').style.display = 'none';
        // Reset checkbox styling
        const isActiveCheckbox = document.getElementById('isActive');
        const isActiveLabel = isActiveCheckbox?.closest('label[style*="display: flex"]');
        if (isActiveLabel) {
            isActiveLabel.classList.remove('checked');
            if (isActiveCheckbox.checked) {
                isActiveLabel.classList.add('checked');
            }
        }
    }

function loadBackground(id) {
    console.log('Loading background with id:', id);
    fetch(`${BASE_PATH}/background_api.php?action=read_one&id=${id}`)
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
                const bg = data.data;
                document.getElementById('backgroundId').value = bg.id || '';
                document.getElementById('backgroundImageUrl').value = bg.image_url || '';
                document.getElementById('position').value = bg.position || 'center';
                const isActiveCheckbox = document.getElementById('isActive');
                isActiveCheckbox.checked = bg.is_active == 1;
                const isActiveLabel = isActiveCheckbox.closest('label[style*="display: flex"]');
                if (isActiveLabel) {
                    if (isActiveCheckbox.checked) {
                        isActiveLabel.classList.add('checked');
                    } else {
                        isActiveLabel.classList.remove('checked');
                    }
                }
                
                const preview = document.getElementById('preview');
                const container = document.getElementById('previewContainer');
                if (bg.image_url) {
                    let imgUrl = bg.image_url;
                    if (!imgUrl.startsWith('http')) {
                        imgUrl = BASE_PATH + '/' + imgUrl.replace(/^\//, '');
                    }
                    preview.src = imgUrl;
                    container.style.display = 'block';
                } else {
                    container.style.display = 'none';
                }
            } else {
                showAlert('formAlert', data.message || 'Gagal memuat data', 'error');
            }
        })
        .catch(error => {
            console.error('Error loading background:', error);
            showAlert('formAlert', 'Error: ' + (error.message || 'Terjadi kesalahan saat memuat data'), 'error');
        });
}

function editBackground(id) {
    openModal(id);
}

function saveBackground(event) {
    event.preventDefault();
    const formData = new FormData(form);
    
    const imageFile = document.getElementById('backgroundImageFile').files[0];
    const imageUrl = document.getElementById('backgroundImageUrl').value;
    
    if (!imageFile && !imageUrl) {
        showAlert('formAlert', 'Harap upload gambar atau masukkan URL gambar', 'error');
        return;
    }

    formData.append('position', document.getElementById('position').value);
    formData.append('is_active', document.getElementById('isActive').checked ? 1 : 0);
    
    const id = document.getElementById('backgroundId').value;
    if (id) {
        formData.append('id', id);
        formData.append('action', 'update');
    }

    fetch(`${BASE_PATH}/background_api.php`, {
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

function deleteBackground(id) {
    if (!confirm('⚠️ Apakah Anda yakin ingin menghapus background ini?')) return;
    fetch(`${BASE_PATH}/background_api.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id, action: 'delete' })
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

function ltrim(str, char) {
    return str.replace(new RegExp('^' + char + '+', 'g'), '');
}
</script>
