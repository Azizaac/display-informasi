<?php
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../functions.php';

// Get statistics
$total_jadwal = 0;
$total_carousel = 0;
$total_video = 0;
$total_background = 0;

try {
    $result = $conn->query("SELECT COUNT(*) as total FROM jadwal");
    if ($result) $total_jadwal = $result->fetch_assoc()['total'];
} catch (Exception $e) {}

try {
    $result = $conn->query("SELECT COUNT(*) as total FROM carousel_images");
    if ($result) $total_carousel = $result->fetch_assoc()['total'];
} catch (Exception $e) {}

try {
    $result = $conn->query("SELECT COUNT(*) as total FROM videos");
    if ($result) $total_video = $result->fetch_assoc()['total'];
} catch (Exception $e) {}

try {
    $result = $conn->query("SELECT COUNT(*) as total FROM background_images");
    if ($result) $total_background = $result->fetch_assoc()['total'];
} catch (Exception $e) {}

if (isset($conn)) {
    $conn->close();
}
?>
<div class="content-header">
    <h1>📊 Dashboard</h1>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 20px;">
    <a href="?page=jadwal" style="text-decoration: none; display: block;">
        <div class="table-section" style="padding: 25px; cursor: pointer; transition: all 0.3s ease; border: 2px solid transparent;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                <div style="font-size: 40px; background: rgba(217, 169, 26, 0.2); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">📅</div>
                <div>
                    <h3 style="margin: 0 0 5px 0; color: #D9A91A; font-size: 16px; font-weight: 600;">Jadwal Kegiatan</h3>
                    <p style="font-size: 36px; font-weight: 700; margin: 0; color: #ffffff; line-height: 1;"><?php echo $total_jadwal; ?></p>
                </div>
            </div>
            <div style="color: #D9A91A; font-size: 14px; font-weight: 500; margin-top: 10px; display: flex; align-items: center; gap: 5px;">
                Kelola <span style="font-size: 18px;">→</span>
            </div>
        </div>
    </a>
    
    <a href="?page=carousel" style="text-decoration: none; display: block;">
        <div class="table-section" style="padding: 25px; cursor: pointer; transition: all 0.3s ease; border: 2px solid transparent;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                <div style="font-size: 40px; background: rgba(217, 169, 26, 0.2); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">🖼️</div>
                <div>
                    <h3 style="margin: 0 0 5px 0; color: #D9A91A; font-size: 16px; font-weight: 600;">Carousel</h3>
                    <p style="font-size: 36px; font-weight: 700; margin: 0; color: #ffffff; line-height: 1;"><?php echo $total_carousel; ?></p>
                </div>
            </div>
            <div style="color: #D9A91A; font-size: 14px; font-weight: 500; margin-top: 10px; display: flex; align-items: center; gap: 5px;">
                Kelola <span style="font-size: 18px;">→</span>
            </div>
        </div>
    </a>
    
    <a href="?page=video" style="text-decoration: none; display: block;">
        <div class="table-section" style="padding: 25px; cursor: pointer; transition: all 0.3s ease; border: 2px solid transparent;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                <div style="font-size: 40px; background: rgba(217, 169, 26, 0.2); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">🎥</div>
                <div>
                    <h3 style="margin: 0 0 5px 0; color: #D9A91A; font-size: 16px; font-weight: 600;">Video</h3>
                    <p style="font-size: 36px; font-weight: 700; margin: 0; color: #ffffff; line-height: 1;"><?php echo $total_video; ?></p>
                </div>
            </div>
            <div style="color: #D9A91A; font-size: 14px; font-weight: 500; margin-top: 10px; display: flex; align-items: center; gap: 5px;">
                Kelola <span style="font-size: 18px;">→</span>
            </div>
        </div>
    </a>
    
    <a href="?page=background" style="text-decoration: none; display: block;">
        <div class="table-section" style="padding: 25px; cursor: pointer; transition: all 0.3s ease; border: 2px solid transparent;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                <div style="font-size: 40px; background: rgba(217, 169, 26, 0.2); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center;">🖼️</div>
                <div>
                    <h3 style="margin: 0 0 5px 0; color: #D9A91A; font-size: 16px; font-weight: 600;">Background Foto</h3>
                    <p style="font-size: 36px; font-weight: 700; margin: 0; color: #ffffff; line-height: 1;"><?php echo $total_background; ?></p>
                </div>
            </div>
            <div style="color: #D9A91A; font-size: 14px; font-weight: 500; margin-top: 10px; display: flex; align-items: center; gap: 5px;">
                Kelola <span style="font-size: 18px;">→</span>
            </div>
        </div>
    </a>
</div>

<style>
    .table-section:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
        border-color: #D9A91A !important;
    }
    
    @media (max-width: 768px) {
        .table-section {
            padding: 20px !important;
        }
    }
</style>
