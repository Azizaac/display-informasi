<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions.php';

$jadwal_list = [];
$sql = "SELECT * FROM jadwal ORDER BY tanggal ASC, waktu_mulai ASC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $jadwal_list[] = $row;
    }
}
// Don't close connection here - it will be closed in included files if needed
?>
<div class="content-header">
    <h1>📅 Jadwal Kegiatan</h1>
    <button class="btn-add" onclick="openModal()">➕ Tambah Jadwal</button>
</div>

<div id="alertContainer"></div>

<div class="table-section">
    <div class="table-wrapper">
        <?php if (empty($jadwal_list)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h3>Belum ada jadwal</h3>
                <p>Klik tombol "Tambah Jadwal" untuk menambah jadwal kegiatan baru</p>
            </div>
        <?php else: ?>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Agenda</th>
                        <th>PIC</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($jadwal_list as $jadwal): 
                        $tanggal = date('d/m/Y', strtotime($jadwal['tanggal']));
                        $waktu_mulai = date('H.i', strtotime($jadwal['waktu_mulai']));
                        $waktu_selesai = date('H.i', strtotime($jadwal['waktu_selesai']));
                    ?>
                        <tr>
                            <td><?php echo $jadwal['id']; ?></td>
                            <td><?php echo htmlspecialchars($tanggal); ?></td>
                            <td><?php echo htmlspecialchars($waktu_mulai . ' - ' . $waktu_selesai); ?></td>
                            <td><?php echo htmlspecialchars($jadwal['agenda']); ?></td>
                            <td><?php echo htmlspecialchars($jadwal['pic'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($jadwal['lokasi']); ?></td>
                            <td class="action-buttons">
                                <button class="btn-action btn-edit" onclick="editJadwal(<?php echo $jadwal['id']; ?>)">✏️ Edit</button>
                                <button class="btn-action btn-delete" onclick="deleteJadwal(<?php echo $jadwal['id']; ?>)">🗑️ Hapus</button>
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
            <h3 id="modalTitle">➕ Tambah Jadwal</h3>
            <span class="close" onclick="closeModal()">&times;</span>
        </div>
        <form id="jadwalForm" onsubmit="saveJadwal(event)">
            <div class="modal-body">
                <div id="formAlert"></div>
                <input type="hidden" id="jadwalId" name="id">
                
                <div class="form-group">
                    <label for="tanggal">📅 Tanggal *</label>
                    <input type="date" id="tanggal" name="tanggal" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="waktu_mulai">⏰ Waktu Mulai *</label>
                        <input type="time" id="waktu_mulai" name="waktu_mulai" required>
                    </div>
                    <div class="form-group">
                        <label for="waktu_selesai">⏱️ Waktu Selesai *</label>
                        <input type="time" id="waktu_selesai" name="waktu_selesai" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="agenda">📝 Agenda *</label>
                    <input type="text" id="agenda" name="agenda" placeholder="Masukkan agenda kegiatan" required>
                </div>

                <div class="form-group">
                    <label for="lokasi">📍 Lokasi *</label>
                    <input type="text" id="lokasi" name="lokasi" placeholder="Masukkan lokasi kegiatan" required>
                </div>

                <div class="form-group">
                    <label for="pic">👤 PIC</label>
                    <input type="text" id="pic" name="pic" placeholder="Penanggung jawab (PIC)">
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
    console.log('Jadwal page loaded');
});

const modal = document.getElementById('modal');
const form = document.getElementById('jadwalForm');
const modalTitle = document.getElementById('modalTitle');
let editingId = null;

// Verify elements exist
if (!modal) {
    console.error('Modal element not found!');
}
if (!form) {
    console.error('Form element not found!');
}
if (!modalTitle) {
    console.error('Modal title element not found!');
}

function openModal(id = null) {
    editingId = id;
    if (id) {
        modalTitle.textContent = '✏️ Edit Jadwal';
        loadJadwal(id);
    } else {
        modalTitle.textContent = '➕ Tambah Jadwal';
        form.reset();
        document.getElementById('jadwalId').value = '';
    }
    document.getElementById('formAlert').innerHTML = '';
    modal.style.display = 'block';
}

function closeModal() {
    modal.style.display = 'none';
    form.reset();
    editingId = null;
}

function loadJadwal(id) {
    console.log('Loading jadwal with id:', id);
    fetch(`${BASE_PATH}/crud.php?action=read_one&id=${id}`)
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
                const jadwal = data.data;
                document.getElementById('jadwalId').value = jadwal.id || '';
                document.getElementById('tanggal').value = jadwal.tanggal || '';
                document.getElementById('waktu_mulai').value = jadwal.waktu_mulai || '';
                document.getElementById('waktu_selesai').value = jadwal.waktu_selesai || '';
                document.getElementById('agenda').value = jadwal.agenda || '';
                document.getElementById('lokasi').value = jadwal.lokasi || '';
                // populate pic if present
                if (document.getElementById('pic')) {
                    document.getElementById('pic').value = jadwal.pic || '';
                }
            } else {
                showAlert('formAlert', data.message || 'Gagal memuat data', 'error');
            }
        })
        .catch(error => {
            console.error('Error loading jadwal:', error);
            showAlert('formAlert', 'Error: ' + (error.message || 'Terjadi kesalahan saat memuat data'), 'error');
        });
}

function editJadwal(id) {
    openModal(id);
}

function saveJadwal(event) {
    event.preventDefault();
    const formData = new FormData(form);
    const data = {
        id: formData.get('id'),
        tanggal: formData.get('tanggal'),
        waktu_mulai: formData.get('waktu_mulai'),
        waktu_selesai: formData.get('waktu_selesai'),
        agenda: formData.get('agenda'),
        lokasi: formData.get('lokasi'),
        pic: formData.get('pic')
    };

    // Use method override for PUT
    if (data.id) {
        data.action = 'update';
    }
    
    fetch(`${BASE_PATH}/crud.php`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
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
            showAlert('formAlert', result.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('formAlert', 'Error: ' + (error.message || 'Terjadi kesalahan saat menyimpan data'), 'error');
    });
}

function deleteJadwal(id) {
    if (!confirm('⚠️ Apakah Anda yakin ingin menghapus data ini?')) return;
    fetch(`${BASE_PATH}/crud.php`, {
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
</script>
