<?php
require_once 'config.php';

// Fetch all jadwal
$jadwal_list = [];
$sql = "SELECT * FROM jadwal ORDER BY tanggal ASC, waktu_mulai ASC";
$result = $conn->query($sql);

if ($result === false) {
    $jadwal_list = [];
} else {
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $jadwal_list[] = $row;
        }
    }
}
$total_jadwal = count($jadwal_list);

// Fetch all carousel images
$carousel_list = [];
$sql_carousel = "SELECT * FROM carousel_images ORDER BY order_index ASC, id ASC";
$result_carousel = $conn->query($sql_carousel);

if ($result_carousel === false) {
    $carousel_list = [];
} else {
    if ($result_carousel->num_rows > 0) {
        while($row = $result_carousel->fetch_assoc()) {
            $carousel_list[] = $row;
        }
    }
}
$total_carousel = count($carousel_list);

// Fetch all videos
$video_list = [];
$sql_video = "SELECT * FROM videos ORDER BY id DESC";
$result_video = $conn->query($sql_video);

if ($result_video === false) {
    $video_list = [];
} else {
    if ($result_video->num_rows > 0) {
        while($row = $result_video->fetch_assoc()) {
            $video_list[] = $row;
        }
    }
}
$total_video = count($video_list);
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Solo Technopark</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #1a1a1a;
            color: #ffffff;
            padding: 15px;
            min-height: 100vh;
        }

        .wrapper {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Admin Header */
        .admin-header {
            background-color: #193F7A;
            padding: 20px 30px;
            border-radius: 12px;
            margin-block-end: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 8px 24px rgba(25, 63, 122, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .admin-header .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-header .header-icon {
            font-size: 32px;
            background: rgba(255, 255, 255, 0.2);
            inline-size: 50px;
            block-size: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .admin-header h1 {
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
        }

        .admin-header .header-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .btn-link {
            background-color: #D9A91A;
            color: #1a1a1a;
            text-decoration: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(217, 169, 26, 0.3);
            border: none;
            cursor: pointer;
        }

        .btn-link:hover {
            background-color: #D9A91A;
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(217, 169, 26, 0.5);
        }

        .btn-link:active {
            transform: translateY(0);
        }

        /* Stats Card */
        .stats-card {
            background-color: #D9A91A;
            color: #1a1a1a;
            padding: 15px 20px;
            border-radius: 12px;
            margin-block-end: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(217, 169, 26, 0.3);
        }
        
        .stats-card .stats-content h3 {
            color: #1a1a1a;
        }
        
        .stats-card .stats-content p {
            color: #1a1a1a;
            opacity: 0.9;
        }

        .stats-card .stats-icon {
            font-size: 32px;
            background-color: #D9A91A;
            inline-size: 60px;
            block-size: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a1a1a;
        }

        .stats-card .stats-content h3 {
            font-size: 32px;
            font-weight: 700;
            margin: 0;
            line-height: 1;
        }

        .stats-card .stats-content p {
            font-size: 14px;
            opacity: 0.8;
            margin-block-start: 5px;
        }

        /* Container */
        .container {
            background-color: #252525;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        /* Table Section */
        .table-section {
            background-color: #2a2a2a;
            border-radius: 12px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            min-height: 400px;
        }

        .table-header {
            background-color: #193F7A;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-block-end: 2px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .table-header h2 {
            font-size: 22px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-add {
            background-color: #D9A91A;
            color: #1a1a1a;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(217, 169, 26, 0.3);
        }

        .btn-add:hover {
            background-color: #D9A91A;
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(217, 169, 26, 0.5);
        }

        .btn-add:active {
            transform: translateY(0);
        }

        .table-wrapper {
            padding: 20px;
            max-height: 500px;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .table-wrapper::-webkit-scrollbar {
            inline-size: 10px;
        }

        .table-wrapper::-webkit-scrollbar-track {
            background: rgba(30, 30, 30, 0.5);
            border-radius: 5px;
        }

        .table-wrapper::-webkit-scrollbar-thumb {
            background-color: #193F7A;
            border-radius: 5px;
        }

        .table-wrapper::-webkit-scrollbar-thumb:hover {
            background-color: #193F7A;
            opacity: 0.8;
        }

        .schedule-table {
            inline-size: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .schedule-table thead {
            position: sticky;
            inset-block-start: 0;
            z-index: 10;
        }

        .schedule-table th {
            padding: 16px 15px;
            text-align: start;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background-color: #193F7A;
            color: #ffffff;
            border-block-end: 2px solid rgba(255, 255, 255, 0.2);
            white-space: nowrap;
        }

        .schedule-table th:first-child {
            border-start-start-radius: 8px;
        }

        .schedule-table th:last-child {
            border-start-end-radius: 8px;
            text-align: center;
        }

        .schedule-table th.action-col {
            inline-size: 180px;
            text-align: center;
        }

        .schedule-table tbody tr {
            border-block-end: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.2s ease;
            background: rgba(255, 255, 255, 0.02);
        }

        .schedule-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.1);
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .schedule-table tbody tr:nth-child(even) {
            background: rgba(255, 255, 255, 0.04);
        }

        .schedule-table tbody tr:nth-child(even):hover {
            background: rgba(255, 255, 255, 0.12);
        }

        .schedule-table td {
            padding: 18px 15px;
            font-size: 15px;
            vertical-align: middle;
        }

        .schedule-table td:first-child {
            font-weight: 600;
            color: #D9A91A;
        }

        .schedule-table td.action-buttons {
            text-align: center;
        }

        .btn-action {
            border: none;
            color: #ffffff;
            cursor: pointer;
            padding: 8px 16px;
            margin: 0 4px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-edit {
            background-color: #193F7A;
            box-shadow: 0 2px 8px rgba(25, 63, 122, 0.3);
        }

        .btn-edit:hover {
            background-color: #193F7A;
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 63, 122, 0.4);
        }

        .btn-delete {
            background-color: #193F7A;
            box-shadow: 0 2px 8px rgba(25, 63, 122, 0.3);
        }

        .btn-delete:hover {
            background-color: #193F7A;
            opacity: 0.8;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(25, 63, 122, 0.4);
        }

        .btn-action:active {
            transform: translateY(0);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: rgba(255, 255, 255, 0.5);
        }

        .empty-state-icon {
            font-size: 64px;
            margin-block-end: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 24px;
            margin-block-end: 10px;
            color: rgba(255, 255, 255, 0.7);
        }

        .empty-state p {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.5);
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            inset-inline-start: 0;
            inset-block-start: 0;
            inline-size: 100%;
            block-size: 100%;
            background-color: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background-color: #2a2a2a;
            margin: 3% auto;
            padding: 0;
            border-radius: 15px;
            inline-size: 90%;
            max-inline-size: 550px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: modalFadeIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            background-color: #193F7A;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-block-end: 2px solid rgba(255, 255, 255, 0.1);
        }

        .modal-header h3 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .close {
            color: #ffffff;
            font-size: 32px;
            font-weight: 300;
            cursor: pointer;
            line-height: 1;
            transition: all 0.2s ease;
            inline-size: 32px;
            block-size: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .close:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: rotate(90deg);
        }

        .modal-body {
            padding: 35px;
        }

        .form-group {
            margin-block-end: 24px;
        }

        .form-group label {
            display: block;
            margin-block-end: 10px;
            font-weight: 600;
            color: #ffffff;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            inline-size: 100%;
            padding: 14px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            background: rgba(30, 30, 30, 0.8);
            color: #ffffff;
            font-size: 15px;
            transition: all 0.3s ease;
            font-family: inherit;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #193F7A;
            background: rgba(30, 30, 30, 1);
            box-shadow: 0 0 0 4px rgba(25, 63, 122, 0.2);
        }

        .form-group input[type="file"] {
            inline-size: 100%;
            padding: 12px;
            border: 2px dashed rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            background: rgba(30, 30, 30, 0.6);
            color: #ffffff;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .form-group input[type="file"]:hover {
            border-color: #D9A91A;
            background: rgba(30, 30, 30, 0.8);
        }

        .form-group input[type="file"]::file-selector-button {
            padding: 8px 16px;
            margin-inline-end: 12px;
            border: none;
            border-radius: 6px;
            background-color: #193F7A;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form-group input[type="file"]::file-selector-button:hover {
            background-color: #D9A91A;
        }

        .form-group small {
            display: block;
            margin-block-start: 6px;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .modal-footer {
            padding: 20px 30px;
            border-block-start: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            background: rgba(30, 30, 30, 0.5);
        }

        .btn {
            padding: 12px 28px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .btn-primary {
            background-color: #193F7A;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(25, 63, 122, 0.3);
        }

        .btn-primary:hover {
            background-color: #193F7A;
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 63, 122, 0.4);
        }

        .btn-secondary {
            background-color: #193F7A;
            color: #ffffff;
            opacity: 0.7;
        }

        .btn-secondary:hover {
            background-color: #193F7A;
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .alert {
            padding: 16px 20px;
            border-radius: 10px;
            margin-block-end: 20px;
            display: none;
            border-inline-start: 4px solid;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-success {
            background: rgba(40, 167, 69, 0.2);
            border-color: #28a745;
            color: #ffffff;
        }

        .alert-error {
            background: rgba(220, 53, 69, 0.2);
            border-color: #dc3545;
            color: #ffffff;
        }

        /* Responsive Design */
        @media (max-inline-size: 768px) {
            body {
                padding: 10px;
            }

            .admin-header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
                padding: 20px;
            }

            .admin-header .header-left {
                inline-size: 100%;
            }

            .admin-header .header-actions {
                inline-size: 100%;
            }

            .admin-header .btn-link {
                inline-size: 100%;
                justify-content: center;
            }

            .stats-card {
                flex-direction: column;
                text-align: center;
            }

            .container {
                padding: 20px;
            }

            .table-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .table-header h2 {
                font-size: 20px;
            }

            .btn-add {
                inline-size: 100%;
                justify-content: center;
            }

            .table-wrapper {
                padding: 15px;
                overflow-x: auto;
            }

            .schedule-table {
                font-size: 13px;
                min-inline-size: 700px;
            }

            .schedule-table th,
            .schedule-table td {
                padding: 12px 10px;
            }

            .btn-action {
                padding: 6px 12px;
                font-size: 12px;
            }

            .modal-content {
                inline-size: 95%;
                margin: 5% auto;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="admin-header">
            <div class="header-left">
                <div class="header-icon">⚙️</div>
                <h1>Admin Panel</h1>
            </div>
            <div class="header-actions">
                <a href="index.php" class="btn-link">👁️ Lihat Display</a>
            </div>
        </div>

        <div class="stats-card">
            <div class="stats-icon">📅</div>
            <div class="stats-content">
                <h3><?php echo $total_jadwal; ?></h3>
                <p>Total Jadwal Kegiatan</p>
            </div>
        </div>

        <div class="container">
            <div class="table-section">
                <div class="table-header">
                    <h2>📋 Kelola Jadwal Kegiatan</h2>
                    <button class="btn-add" onclick="openModal()">➕ Tambah Data</button>
                </div>
                <div class="table-wrapper">
                    <div id="alertContainer"></div>
                    <?php if (empty($jadwal_list)): ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <h3>Belum ada jadwal</h3>
                            <p>Klik tombol "Tambah Data" untuk menambah jadwal kegiatan baru</p>
                        </div>
                    <?php else: ?>
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Agenda</th>
                                    <th>Lokasi</th>
                                    <th class="action-col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="tableBody">
                                <?php foreach ($jadwal_list as $jadwal): 
                                    $tanggal = date('d/m/Y', strtotime($jadwal['tanggal']));
                                    $waktu_mulai = date('H.i', strtotime($jadwal['waktu_mulai']));
                                    $waktu_selesai = date('H.i', strtotime($jadwal['waktu_selesai']));
                                ?>
                                    <tr data-id="<?php echo $jadwal['id']; ?>">
                                        <td><?php echo $jadwal['id']; ?></td>
                                        <td><?php echo htmlspecialchars($tanggal); ?></td>
                                        <td><?php echo htmlspecialchars($waktu_mulai . ' - ' . $waktu_selesai); ?></td>
                                        <td><?php echo htmlspecialchars($jadwal['agenda']); ?></td>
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

            <!-- Carousel Management Section -->
            <div class="table-section">
                <div class="table-header">
                    <h2>🖼️ Kelola Carousel</h2>
                    <button class="btn-add" onclick="openCarouselModal()">➕ Tambah Gambar</button>
                </div>
                <div class="table-wrapper">
                    <div id="carouselAlertContainer"></div>
                    <?php if (empty($carousel_list)): ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <h3>Belum ada gambar carousel</h3>
                            <p>Klik tombol "Tambah Gambar" untuk menambah gambar carousel</p>
                        </div>
                    <?php else: ?>
                        <table class="schedule-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Gambar</th>
                                    <th>Caption</th>
                                    <th>Urutan</th>
                                    <th>Status</th>
                                    <th class="action-col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="carouselTableBody">
                                <?php foreach ($carousel_list as $carousel): ?>
                                    <tr data-id="<?php echo $carousel['id']; ?>">
                                        <td><?php echo $carousel['id']; ?></td>
                                        <td>
                                            <?php 
                                            $img_url = $carousel['image_url'];
                                            if (!empty($img_url) && !preg_match('/^https?:\/\//', $img_url)) {
                                                $img_url = '/' . ltrim($img_url, '/');
                                            }
                                            ?>
                                            <img src="<?php echo htmlspecialchars($img_url); ?>" 
                                                 alt="Carousel" 
                                                 style="inline-size: 80px; block-size: 50px; object-fit: cover; border-radius: 4px;"
                                                 onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'80\' height=\'50\'%3E%3Crect fill=\'%23333\' width=\'80\' height=\'50\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\' font-size=\'12\'%3ENo Image%3C/text%3E%3C/svg%3E';">
                                        </td>
                                        <td><?php echo htmlspecialchars($carousel['caption'] ?: '-'); ?></td>
                                        <td><?php echo $carousel['order_index']; ?></td>
                                        <td><?php echo $carousel['is_active'] ? '✅ Aktif' : '❌ Nonaktif'; ?></td>
                                        <td class="action-buttons">
                                            <button class="btn-action btn-edit" onclick="editCarousel(<?php echo $carousel['id']; ?>)">✏️ Edit</button>
                                            <button class="btn-action btn-delete" onclick="deleteCarousel(<?php echo $carousel['id']; ?>)">🗑️ Hapus</button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Video Management Section -->
            <div class="table-section">
                <div class="table-header">
                    <h2>🎥 Kelola Video</h2>
                    <button class="btn-add" onclick="openVideoModal()">➕ Tambah Video</button>
                </div>
                <div class="table-wrapper">
                    <div id="videoAlertContainer"></div>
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
                                    <th class="action-col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="videoTableBody">
                                <?php foreach ($video_list as $video): ?>
                                    <tr data-id="<?php echo $video['id']; ?>">
                                        <td><?php echo $video['id']; ?></td>
                                        <td>
                                            <?php if ($video['thumbnail_url']): 
                                                $thumb_url = $video['thumbnail_url'];
                                                if (!empty($thumb_url) && !preg_match('/^https?:\/\//', $thumb_url)) {
                                                    $thumb_url = '/' . ltrim($thumb_url, '/');
                                                }
                                            ?>
                                                <img src="<?php echo htmlspecialchars($thumb_url); ?>" 
                                                     alt="Thumbnail" 
                                                     style="inline-size: 80px; block-size: 50px; object-fit: cover; border-radius: 4px;"
                                                     onerror="this.src='data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'80\' height=\'50\'%3E%3Crect fill=\'%23333\' width=\'80\' height=\'50\'/%3E%3Ctext x=\'50%25\' y=\'50%25\' text-anchor=\'middle\' dy=\'.3em\' fill=\'%23999\' font-size=\'12\'%3ENo Image%3C/text%3E%3C/svg%3E';">
                                            <?php else: ?>
                                                <div style="inline-size: 80px; block-size: 50px; background: #2a2a2a; border-radius: 4px; display: flex; align-items: center; justify-content: center;">🎥</div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($video['title'] ?: '-'); ?></td>
                                        <td style="max-inline-size: 200px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                            <?php echo htmlspecialchars($video['video_url']); ?>
                                        </td>
                                        <td><?php echo $video['is_active'] ? '✅ Aktif' : '❌ Nonaktif'; ?></td>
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
        </div>
    </div>

    <!-- Modal Jadwal -->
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
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">💾 Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // CRUD Functions
        const modal = document.getElementById('modal');
        const form = document.getElementById('jadwalForm');
        const modalTitle = document.getElementById('modalTitle');
        let editingId = null;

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
            fetch(`crud.php?action=read_one&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const jadwal = data.data;
                        document.getElementById('jadwalId').value = jadwal.id;
                        document.getElementById('tanggal').value = jadwal.tanggal;
                        document.getElementById('waktu_mulai').value = jadwal.waktu_mulai;
                        document.getElementById('waktu_selesai').value = jadwal.waktu_selesai;
                        document.getElementById('agenda').value = jadwal.agenda;
                        document.getElementById('lokasi').value = jadwal.lokasi;
                    } else {
                        showAlert('formAlert', data.message, 'error');
                    }
                })
                .catch(error => {
                    showAlert('formAlert', 'Error: ' + error.message, 'error');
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
                lokasi: formData.get('lokasi')
            };

            const method = data.id ? 'PUT' : 'POST';
            const url = 'crud.php';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showAlert('alertContainer', result.message, 'success');
                    closeModal();
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('formAlert', result.message, 'error');
                }
            })
            .catch(error => {
                showAlert('formAlert', 'Error: ' + error.message, 'error');
            });
        }

        function deleteJadwal(id) {
            if (!confirm('⚠️ Apakah Anda yakin ingin menghapus data ini?')) {
                return;
            }

            fetch('crud.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showAlert('alertContainer', result.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('alertContainer', result.message, 'error');
                }
            })
            .catch(error => {
                showAlert('alertContainer', 'Error: ' + error.message, 'error');
            });
        }

        function showAlert(containerId, message, type) {
            const container = document.getElementById(containerId);
            const alertClass = type === 'success' ? 'alert-success' : 'alert-error';
            container.innerHTML = `<div class="alert ${alertClass}" style="display: block;">${message}</div>`;
            setTimeout(() => {
                container.innerHTML = '';
            }, 3000);
        }

        // Carousel CRUD Functions
        function openCarouselModal(id = null) {
            editingId = id;
            const modal = document.getElementById('carouselModal');
            const modalTitle = document.getElementById('carouselModalTitle');
            const form = document.getElementById('carouselForm');
            
            if (id) {
                modalTitle.textContent = '✏️ Edit Carousel';
                loadCarousel(id);
            } else {
                modalTitle.textContent = '➕ Tambah Carousel';
                form.reset();
                document.getElementById('carouselId').value = '';
            }
            document.getElementById('carouselFormAlert').innerHTML = '';
            modal.style.display = 'block';
        }

        function closeCarouselModal() {
            document.getElementById('carouselModal').style.display = 'none';
            document.getElementById('carouselForm').reset();
            document.getElementById('carouselPreviewContainer').style.display = 'none';
            editingId = null;
        }

        function loadCarousel(id) {
            fetch(`carousel_api.php?action=read_one&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const carousel = data.data;
                        document.getElementById('carouselId').value = carousel.id;
                        document.getElementById('carouselImageUrl').value = carousel.image_url;
                        document.getElementById('carouselCaption').value = carousel.caption || '';
                        document.getElementById('carouselOrderIndex').value = carousel.order_index;
                        document.getElementById('carouselIsActive').checked = carousel.is_active == 1;
                        
                        // Show preview if URL is local file
                        const preview = document.getElementById('carouselPreview');
                        const container = document.getElementById('carouselPreviewContainer');
                        if (carousel.image_url && (carousel.image_url.startsWith('uploads/') || !carousel.image_url.startsWith('http'))) {
                            preview.src = carousel.image_url;
                            container.style.display = 'block';
                        } else if (carousel.image_url) {
                            preview.src = carousel.image_url;
                            container.style.display = 'block';
                        } else {
                            container.style.display = 'none';
                        }
                    } else {
                        showAlert('carouselFormAlert', data.message, 'error');
                    }
                })
                .catch(error => {
                    showAlert('carouselFormAlert', 'Error: ' + error.message, 'error');
                });
        }

        function editCarousel(id) {
            openCarouselModal(id);
        }

        function previewCarouselImage(input) {
            const preview = document.getElementById('carouselPreview');
            const container = document.getElementById('carouselPreviewContainer');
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

        function previewVideoFile(input) {
            // Just show file name for video
            if (input.files && input.files[0]) {
                const fileName = input.files[0].name;
                const fileSize = (input.files[0].size / (1024 * 1024)).toFixed(2);
                console.log(`Video selected: ${fileName} (${fileSize} MB)`);
            }
        }

        function saveCarousel(event) {
            event.preventDefault();
            const form = document.getElementById('carouselForm');
            const formData = new FormData(form);
            
            // Check if file is uploaded or URL is provided
            const imageFile = document.getElementById('carouselImageFile').files[0];
            const imageUrl = document.getElementById('carouselImageUrl').value;
            
            if (!imageFile && !imageUrl) {
                showAlert('carouselFormAlert', 'Harap upload gambar atau masukkan URL gambar', 'error');
                return;
            }

            // Add other fields
            formData.append('caption', document.getElementById('carouselCaption').value);
            formData.append('order_index', parseInt(document.getElementById('carouselOrderIndex').value) || 0);
            formData.append('is_active', document.getElementById('carouselIsActive').checked ? 1 : 0);
            
            const id = document.getElementById('carouselId').value;
            if (id) {
                formData.append('id', id);
                formData.append('action', 'update');
            }

            fetch('carousel_api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showAlert('carouselAlertContainer', result.message, 'success');
                    closeCarouselModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert('carouselFormAlert', result.message, 'error');
                }
            })
            .catch(error => {
                showAlert('carouselFormAlert', 'Error: ' + error.message, 'error');
            });
        }

        function deleteCarousel(id) {
            if (!confirm('⚠️ Apakah Anda yakin ingin menghapus gambar ini?')) return;
            fetch('carousel_api.php', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showAlert('carouselAlertContainer', result.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert('carouselAlertContainer', result.message, 'error');
                }
            })
            .catch(error => {
                showAlert('carouselAlertContainer', 'Error: ' + error.message, 'error');
            });
        }

        // Video CRUD Functions
        function openVideoModal(id = null) {
            editingId = id;
            const modal = document.getElementById('videoModal');
            const modalTitle = document.getElementById('videoModalTitle');
            const form = document.getElementById('videoForm');
            
            if (id) {
                modalTitle.textContent = '✏️ Edit Video';
                loadVideo(id);
            } else {
                modalTitle.textContent = '➕ Tambah Video';
                form.reset();
                document.getElementById('videoId').value = '';
            }
            document.getElementById('videoFormAlert').innerHTML = '';
            modal.style.display = 'block';
        }

        function closeVideoModal() {
            document.getElementById('videoModal').style.display = 'none';
            document.getElementById('videoForm').reset();
            editingId = null;
        }

        function loadVideo(id) {
            fetch(`video_api.php?action=read_one&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const video = data.data;
                        document.getElementById('videoId').value = video.id;
                        document.getElementById('videoUrl').value = video.video_url;
                        document.getElementById('videoTitle').value = video.title || '';
                        document.getElementById('videoDescription').value = video.description || '';
                        document.getElementById('videoThumbnail').value = video.thumbnail_url || '';
                        document.getElementById('videoIsActive').checked = video.is_active == 1;
                    } else {
                        showAlert('videoFormAlert', data.message, 'error');
                    }
                })
                .catch(error => {
                    showAlert('videoFormAlert', 'Error: ' + error.message, 'error');
                });
        }

        function editVideo(id) {
            openVideoModal(id);
        }

        function saveVideo(event) {
            event.preventDefault();
            const form = document.getElementById('videoForm');
            const formData = new FormData(form);
            
            // Check if file is uploaded or URL is provided
            const videoFile = document.getElementById('videoFile').files[0];
            const videoUrl = document.getElementById('videoUrl').value;
            
            if (!videoFile && !videoUrl) {
                showAlert('videoFormAlert', 'Harap upload video atau masukkan URL YouTube', 'error');
                return;
            }

            // Add other fields
            formData.append('title', document.getElementById('videoTitle').value);
            formData.append('description', document.getElementById('videoDescription').value);
            const thumbnailUrl = document.getElementById('videoThumbnail').value;
            if (thumbnailUrl) {
                formData.append('thumbnail_url', thumbnailUrl);
            }
            formData.append('is_active', document.getElementById('videoIsActive').checked ? 1 : 0);
            
            const id = document.getElementById('videoId').value;
            if (id) {
                formData.append('id', id);
                formData.append('action', 'update');
            }

            fetch('video_api.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showAlert('videoAlertContainer', result.message, 'success');
                    closeVideoModal();
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert('videoFormAlert', result.message, 'error');
                }
            })
            .catch(error => {
                showAlert('videoFormAlert', 'Error: ' + error.message, 'error');
            });
        }

        function deleteVideo(id) {
            if (!confirm('⚠️ Apakah Anda yakin ingin menghapus video ini?')) return;
            fetch('video_api.php', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showAlert('videoAlertContainer', result.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showAlert('videoAlertContainer', result.message, 'error');
                }
            })
            .catch(error => {
                showAlert('videoAlertContainer', 'Error: ' + error.message, 'error');
            });
        }

        // Close modals when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('modal');
            const carouselModal = document.getElementById('carouselModal');
            const videoModal = document.getElementById('videoModal');
            if (event.target == modal) closeModal();
            if (event.target == carouselModal) closeCarouselModal();
            if (event.target == videoModal) closeVideoModal();
        }
    </script>

    <!-- Modal Carousel -->
    <div id="carouselModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="carouselModalTitle">➕ Tambah Carousel</h3>
                <span class="close" onclick="closeCarouselModal()">&times;</span>
            </div>
            <form id="carouselForm" onsubmit="saveCarousel(event)" enctype="multipart/form-data">
                <div class="modal-body">
                    <div id="carouselFormAlert"></div>
                    <input type="hidden" id="carouselId" name="id">
                    
                    <div class="form-group">
                        <label for="carouselImageFile">📤 Upload Gambar (Opsional)</label>
                        <input type="file" id="carouselImageFile" name="image_file" accept="image/*" onchange="previewCarouselImage(this)">
                        <small style="color: rgba(255,255,255,0.6); font-size: 12px;">Upload file atau isi URL di bawah (pilih salah satu)</small>
                    </div>

                    <div class="form-group">
                        <label for="carouselImageUrl">🖼️ URL Gambar (Opsional)</label>
                        <input type="url" id="carouselImageUrl" name="image_url" placeholder="https://example.com/image.jpg">
                        <small style="color: rgba(255,255,255,0.6); font-size: 12px;">Isi URL jika tidak menggunakan upload file</small>
                    </div>

                    <div class="form-group" id="carouselPreviewContainer" style="display: none;">
                        <label>Preview:</label>
                        <img id="carouselPreview" src="" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 8px; margin-top: 10px;">
                    </div>

                    <div class="form-group">
                        <label for="carouselCaption">📝 Caption</label>
                        <input type="text" id="carouselCaption" name="caption" placeholder="Caption gambar (opsional)">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="carouselOrderIndex">🔢 Urutan</label>
                            <input type="number" id="carouselOrderIndex" name="order_index" value="0" min="0">
                        </div>

                        <div class="form-group">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="checkbox" id="carouselIsActive" name="is_active" checked style="inline-size: auto;">
                                <span>✅ Aktif</span>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeCarouselModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">💾 Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Video -->
    <div id="videoModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="videoModalTitle">➕ Tambah Video</h3>
                <span class="close" onclick="closeVideoModal()">&times;</span>
            </div>
            <form id="videoForm" onsubmit="saveVideo(event)" enctype="multipart/form-data">
                <div class="modal-body">
                    <div id="videoFormAlert"></div>
                    <input type="hidden" id="videoId" name="id">
                    
                    <div class="form-group">
                        <label for="videoFile">📤 Upload Video (Opsional)</label>
                        <input type="file" id="videoFile" name="video_file" accept="video/*" onchange="previewVideoFile(this)">
                        <small style="color: rgba(255,255,255,0.6); font-size: 12px;">Upload file atau isi URL YouTube di bawah (pilih salah satu)</small>
                    </div>

                    <div class="form-group">
                        <label for="videoUrl">🎥 URL Video (YouTube) (Opsional)</label>
                        <input type="url" id="videoUrl" name="video_url" placeholder="https://youtube.com/watch?v=...">
                        <small style="color: rgba(255,255,255,0.6); font-size: 12px;">Isi URL YouTube jika tidak menggunakan upload file</small>
                    </div>

                    <div class="form-group">
                        <label for="videoTitle">📝 Judul</label>
                        <input type="text" id="videoTitle" name="title" placeholder="Judul video (opsional)">
                    </div>

                    <div class="form-group">
                        <label for="videoDescription">📄 Deskripsi</label>
                        <textarea id="videoDescription" name="description" rows="3" placeholder="Deskripsi video (opsional)" style="inline-size: 100%; padding: 14px; border: 2px solid rgba(255, 255, 255, 0.1); border-radius: 10px; background: rgba(30, 30, 30, 0.8); color: #ffffff; font-size: 15px; font-family: inherit; resize: vertical;"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="videoThumbnail">🖼️ URL Thumbnail</label>
                        <input type="url" id="videoThumbnail" name="thumbnail_url" placeholder="https://example.com/thumbnail.jpg">
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                            <input type="checkbox" id="videoIsActive" name="is_active" checked style="inline-size: auto;">
                            <span>✅ Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeVideoModal()">Batal</button>
                    <button type="submit" class="btn btn-primary">💾 Simpan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
