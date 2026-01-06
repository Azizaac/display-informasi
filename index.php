<?php
require_once 'config.php';
require_once 'functions.php';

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

// Fetch carousel images (only active)
$carousel_list = [];
$sql_carousel = "SELECT * FROM carousel_images WHERE is_active = 1 ORDER BY order_index ASC, id ASC";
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

// Fetch video (only active, get first one)
$video_data = null;
$sql_video = "SELECT * FROM videos WHERE is_active = 1 ORDER BY id DESC LIMIT 1";
$result_video = $conn->query($sql_video);

if ($result_video !== false && $result_video->num_rows > 0) {
    $video_data = $result_video->fetch_assoc();
}

// Fetch background image (only active, get first one)
$background_data = null;
$sql_background = "SELECT * FROM background_images WHERE is_active = 1 ORDER BY id DESC LIMIT 1";
$result_background = $conn->query($sql_background);

if ($result_background !== false && $result_background->num_rows > 0) {
    $background_data = $result_background->fetch_assoc();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solo Technopark - Display Informasi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #ffffff;
            <?php 
            if ($background_data && !empty($background_data['image_url'])): 
                $bg_url = getFileUrl($background_data['image_url']);
                $position = $background_data['position'] ?? 'center';
                echo "background-image: url('" . htmlspecialchars($bg_url) . "');\n";
                echo "background-size: cover;\n";
                echo "background-position: " . htmlspecialchars($position) . ";\n";
                echo "background-repeat: no-repeat;\n";
                echo "background-attachment: fixed;\n";
            else:
                echo "background: linear-gradient(135deg, #193F7A 0%, #11263F 100%);\n";
            endif; 
            ?>
        }

        .container {
            height: 100vh;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background-color: rgba(0, 0, 0, 0.14);
        }

        /* Header Section */
        .header {
            display: grid;
            grid-template-columns: 160px 1fr 160px;
            gap: 12px;
            align-items: center;
            flex-shrink: 0;
        }

        .date-box, .time-box {
            background: #D9A91A; /* primary yellow */
            color: #1a1a1a;
            padding: 12px 14px;
            border-radius: 14px;
            text-align: center;
            font-weight: bold;
            box-shadow: 0 6px 18px rgba(217,169,26,0.22);
        }

        .date-box .day {
            font-size: 20px;
            margin-bottom: 4px;
            font-weight: 700;
        }

        .date-box .date {
            font-size: 13px;
            font-weight: 600;
        }

        .time-box {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .time-box .time {
            font-size: 34px;
            font-weight: 700;
            line-height: 1;
        }

        .title-section {
            background: #193F7A; /* primary blue */
            padding: 10px 18px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 6px 18px rgba(25,63,122,0.22);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .title-section h1 {
            font-size: 20px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 6px;
            letter-spacing: 1px;
        }

        .title-section .address {
            font-size: 12px;
            opacity: 0.95;
            line-height: 1.4;
            font-weight: 400;
        }

        /* Main Content */
        .main-content {
            display: grid;
            grid-template-columns: 1fr 480px;
            gap: 15px;
            flex: 1;
            min-height: 0;
        }

        /* Table Section */
        .table-section {
            background: transparent;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            backdrop-filter: none;
            box-shadow: none;
        }

        .table-wrapper {
            flex: 1;
            position: relative;
            overflow: hidden;
            padding: 0;
            margin-top: 0;
        }

        .schedule-header {
            display: grid;
            grid-template-columns: 140px 140px 1fr 140px;
            gap: 10px;
            padding: 8px 12px;
            background: rgba(25,63,122,0.98); /* lebih solid untuk tidak tembus */
            border-radius: 10px;
            font-weight: 800;
            font-size: 15px;
            position: sticky;
            top: 0;
            z-index: 100;
            color: #fff;
            box-shadow: 0 8px 20px rgba(25,63,122,0.25);
            margin-bottom: 0;
            backdrop-filter: blur(10px);
        }

        .schedule-header > div {
            padding: 10px 12px;
            text-align: center;
            border-right: none;
            background: transparent;
        }

        .schedule-track {
            display: flex;
            flex-direction: column;
            gap: 16px;
            transition: none;
            will-change: transform;
            padding: 0 8px 12px 8px;
            margin-top: 12px; /* space after sticky header */
        }

        .schedule-row {
            display: grid;
            grid-template-columns: 140px 140px 1fr 140px;
            gap: 10px;
            padding: 12px 16px;
            background: rgba(0, 0, 0, 0.50); /* background opacity 50% */
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.35);
            border: 1px solid rgba(255,255,255,0.04);
            flex-shrink: 0;
            color: #ffffff; /* text tetap cerah 100% */
            text-shadow: 0 1px 2px rgba(0,0,0,0.6);
        }

        .schedule-row:nth-child(even) {
            background: rgba(0, 0, 0, 0.50); /* background opacity 50% */
        }

        .schedule-row > div {
            padding: 6px 8px;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff; /* text tetap cerah 100% */
            display: flex;
            align-items: center;
            justify-content: center; /* center text */
            border-right: none; /* hapus garis */
        }


        /* Gradient masks */
        .table-wrapper::after {
            content: none;
        }

        /* Media Section */
        .media-section {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .media-card {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(10px);
            flex: 1;
            display: flex;
            flex-direction: column;
            border: 2px solid rgba(255, 255, 255, 0.1);
        }

        .video-card {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(0, 0, 0, 0.3);
            min-height: 220px;
        }

        .video-card iframe,
        .video-card video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .video-icon {
            font-size: 80px;
            opacity: 0.3;
        }

        .image-carousel {
            position: relative;
            width: 100%;
            height: 100%;
            overflow: hidden;
            background: rgba(0, 0, 0, 0.3);
            min-height: 220px;
        }

        .carousel-container {
            display: flex;
            width: 100%;
            height: 100%;
            transition: transform 0.6s ease-in-out;
        }

        .carousel-slide {
            min-width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .carousel-slide .caption {
            position: absolute;
            bottom: 60px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.8);
            padding: 12px 24px;
            border-radius: 10px;
            color: white;
            font-size: 14px;
            max-width: 80%;
            text-align: center;
        }

        .carousel-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.6);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 28px;
            cursor: pointer;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .carousel-nav:hover {
            background: rgba(0, 0, 0, 0.8);
            transform: translateY(-50%) scale(1.1);
        }

        .carousel-nav.prev { left: 15px; }
        .carousel-nav.next { right: 15px; }

        .carousel-indicators {
            position: absolute;
            bottom: 15px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 10px;
            z-index: 5;
        }

        .carousel-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .carousel-indicator.active {
            background: #D9A91A;
            width: 35px;
            border-radius: 6px;
        }

        /* Responsive Design */
        @media (max-width: 1400px) {
            .main-content {
                grid-template-columns: 1fr 450px;
            }

            .schedule-header,
            .schedule-row {
                grid-template-columns: 150px 150px 1fr 150px;
            }
        }

        @media (max-width: 1200px) {
            .header {
                grid-template-columns: 1fr;
            }

            .main-content {
                grid-template-columns: 1fr;
            }

            .schedule-header,
            .schedule-row {
                grid-template-columns: 1fr 1fr 2fr 1fr;
                font-size: 14px;
            }

            .schedule-header > div,
            .schedule-row > div {
                padding: 15px;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .title-section h1 {
                font-size: 20px;
            }

            .schedule-header {
                display: none;
            }

            .schedule-row {
                grid-template-columns: 1fr;
                gap: 8px;
                padding: 15px;
            }

            .schedule-row > div {
                padding: 8px 0;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, 0.1);
                justify-content: center;
                text-align: center;
            }

            .schedule-row > div:last-child {
                border-bottom: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <div class="date-box">
                <div class="day">Senin</div>
                <div class="date">01/01/2026</div>
            </div>

            <div class="title-section">
                <h1>UPTD KAWASAN SAINS DAN TEKNOLOGI SOLO TECHNOPARK</h1>
                <div class="address">
                    Jl. Ki Hajar Dewantara No.19, Jebres, Kec. Jebres, Kota Surakarta, Jawa Tengah 57126
                </div>
            </div>

            <div class="time-box">
                <div class="time" id="currentTime">07:30</div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Table Section -->
            <div class="table-section">
                <div class="table-wrapper">
                    <!-- Header -->
                    <div class="schedule-header">
                        <div>Tanggal</div>
                        <div>Waktu</div>
                        <div>Agenda</div>
                        <div>Lokasi</div>
                    </div>

                    <div class="schedule-track" id="scheduleTrack">
                        <?php if (empty($jadwal_list)): ?>
                            <div style="text-align: center; padding: 60px 20px; color: rgba(255, 255, 255, 0.5); font-size: 18px;">
                                Tidak ada jadwal kegiatan
                            </div>
                        <?php else: ?>
                            <?php foreach ($jadwal_list as $jadwal): 
                                $tanggal = date('d/m/Y', strtotime($jadwal['tanggal']));
                                $waktu_mulai = date('H:i', strtotime($jadwal['waktu_mulai']));
                                $waktu_selesai = date('H:i', strtotime($jadwal['waktu_selesai']));
                            ?>
                                <div class="schedule-row">
                                    <div><?php echo htmlspecialchars($tanggal); ?></div>
                                    <div><?php echo htmlspecialchars($waktu_mulai . ' - ' . $waktu_selesai); ?></div>
                                    <div><?php echo htmlspecialchars($jadwal['agenda']); ?></div>
                                    <div><?php echo htmlspecialchars($jadwal['lokasi']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Media Section -->
            <div class="media-section">
                <div class="media-card">
                    <div class="video-card">
                        <?php if ($video_data): ?>
                            <?php 
                            $video_url = $video_data['video_url'];
                            $is_youtube = false;
                            $embed_url = '';
                            
                            if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $video_url, $matches)) {
                                $is_youtube = true;
                                $embed_url = 'https://www.youtube.com/embed/' . $matches[1] . '?autoplay=1&mute=1&loop=1&playlist=' . $matches[1];
                            } else {
                                $video_url = getFileUrl($video_url);
                            }
                            ?>
                            <?php if ($is_youtube): ?>
                                <iframe 
                                    src="<?php echo htmlspecialchars($embed_url); ?>" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen>
                                </iframe>
                            <?php else: ?>
                                <video 
                                    src="<?php echo htmlspecialchars($video_url); ?>" 
                                    autoplay 
                                    muted 
                                    loop 
                                    playsinline>
                                </video>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="video-icon">▶</div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="media-card">
                    <div class="image-carousel">
                        <?php if (!empty($carousel_list)): ?>
                            <button class="carousel-nav prev" onclick="changeSlide(-1)">‹</button>
                            <div class="carousel-container" id="carouselContainer">
                                <?php foreach ($carousel_list as $carousel): 
                                    $image_url = getFileUrl($carousel['image_url']);
                                ?>
                                    <div class="carousel-slide">
                                        <img src="<?php echo htmlspecialchars($image_url); ?>" alt="Carousel Image">
                                        <?php if (!empty($carousel['caption'])): ?>
                                            <div class="caption"><?php echo htmlspecialchars($carousel['caption']); ?></div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-nav next" onclick="changeSlide(1)">›</button>
                            <div class="carousel-indicators" id="carouselIndicators"></div>
                        <?php else: ?>
                            <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: rgba(255,255,255,0.3); font-size: 60px;">
                                🖼️
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update waktu real-time
        function updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            document.getElementById('currentTime').textContent = `${hours}:${minutes}`;
        }
        updateTime();
        setInterval(updateTime, 1000);

        // Update tanggal dan hari
        function updateDate() {
            const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            const now = new Date();
            const dayName = days[now.getDay()];
            const day = String(now.getDate()).padStart(2, '0');
            const month = String(now.getMonth() + 1).padStart(2, '0');
            const year = now.getFullYear();
            
            document.querySelector('.date-box .day').textContent = dayName;
            document.querySelector('.date-box .date').textContent = `${day}/${month}/${year}`;
        }
        updateDate();
        setInterval(updateDate, 60000);

        // Smooth Auto-scroll for Schedule with infinite loop
        (function() {
            const track = document.getElementById('scheduleTrack');
            const tableWrapper = track ? track.closest('.table-wrapper') : null;
            if (!track || !tableWrapper) return;
            
            const rows = Array.from(track.children).filter(c => c.classList.contains('schedule-row'));
            if (rows.length === 0) return;
            
            // Simpan jumlah baris asli sebelum cloning
            const originalRowCount = rows.length;

            // Clone rows untuk infinite loop - clone beberapa kali untuk memastikan ada cukup data
            const cloneCount = Math.max(5, Math.ceil(10 / originalRowCount)); // clone lebih banyak untuk smooth scroll
            for (let i = 0; i < cloneCount; i++) {
                rows.forEach(row => {
                    const clone = row.cloneNode(true);
                    track.appendChild(clone);
                });
            }

            let scrollPos = 0;
            const scrollSpeed = 30; // pixels per second
            let lastTime = performance.now();
            let isPaused = false;
            let singleSetHeight = 0;
            let initialized = false;

            // Initialize scroll parameters after elements are rendered
            function initScroll() {
                const firstRow = track.querySelector('.schedule-row');
                if (!firstRow) {
                    return false;
                }
                
                // Pastikan elemen sudah ter-render dengan benar
                const rowHeight = firstRow.offsetHeight || firstRow.clientHeight;
                
                if (rowHeight === 0) {
                    return false;
                }
                
                // Hitung tinggi satu set data asli (untuk infinite loop)
                const rowHeightWithGap = rowHeight + 16; // row height + gap
                singleSetHeight = rowHeightWithGap * originalRowCount;
                
                // Pastikan singleSetHeight valid
                if (singleSetHeight <= 0) {
                    return false;
                }
                
                // Set posisi awal scroll ke 0
                scrollPos = 0;
                
                initialized = true;
                return true;
            }

            function animate(currentTime) {
                if (!isPaused) {
                    // Initialize on first run or if not initialized yet
                    if (!initialized) {
                        if (!initScroll()) {
                            // Retry initialization on next frame
                            requestAnimationFrame(animate);
                            return;
                        }
                    }
                    
                    // Pastikan singleSetHeight valid sebelum scroll
                    if (singleSetHeight <= 0) {
                        // Jika masih belum valid, coba init lagi
                        if (!initScroll()) {
                            requestAnimationFrame(animate);
                            return;
                        }
                    }
                    
                    const deltaTime = (currentTime - lastTime) / 1000;
                    lastTime = currentTime;
                    
                    // Scroll terus ke bawah
                    scrollPos += scrollSpeed * deltaTime;
                    
                    // Infinite loop: ketika mencapai akhir satu set data asli,
                    // kurangi dengan singleSetHeight untuk loop yang mulus
                    // Karena ada clone di bawah, akan terlihat seperti data terus berlanjut
                    if (scrollPos >= singleSetHeight) {
                        scrollPos = scrollPos % singleSetHeight;
                    }
                    
                    // Apply transform untuk scroll
                    track.style.transform = `translateY(-${scrollPos}px)`;
                }
                
                requestAnimationFrame(animate);
            }

            // Pause on hover
            const tableSection = track.closest('.table-section');
            if (tableSection) {
                tableSection.addEventListener('mouseenter', () => isPaused = true);
                tableSection.addEventListener('mouseleave', () => {
                    isPaused = false;
                    lastTime = performance.now();
                });
            }

            // Start animation - coba beberapa kali untuk memastikan elemen sudah ter-render
            function startAnimation() {
                if (!initialized) {
                    if (initScroll()) {
                        requestAnimationFrame(animate);
                    } else {
                        // Retry setelah 100ms jika belum siap
                        setTimeout(startAnimation, 100);
                    }
                } else {
                    requestAnimationFrame(animate);
                }
            }

            // Start setelah DOM ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', startAnimation);
            } else {
                // DOM sudah ready, tunggu sedikit untuk memastikan layout sudah selesai
                setTimeout(startAnimation, 100);
            }
        })();

        // Image Carousel
        <?php if (!empty($carousel_list)): ?>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.carousel-slide');
        const totalSlides = slides.length;
        const carouselContainer = document.getElementById('carouselContainer');
        const indicatorsContainer = document.getElementById('carouselIndicators');

        // Create indicators
        if (indicatorsContainer && totalSlides > 0) {
            for (let i = 0; i < totalSlides; i++) {
                const indicator = document.createElement('div');
                indicator.className = 'carousel-indicator' + (i === 0 ? ' active' : '');
                indicator.onclick = () => goToSlide(i);
                indicatorsContainer.appendChild(indicator);
            }
        }

        function updateCarousel() {
            carouselContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
            document.querySelectorAll('.carousel-indicator').forEach((ind, idx) => {
                ind.classList.toggle('active', idx === currentSlide);
            });
        }

        function changeSlide(direction) {
            currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
            updateCarousel();
        }

        function goToSlide(index) {
            currentSlide = index;
            updateCarousel();
        }

        // Auto-advance carousel
        if (totalSlides > 1) {
            setInterval(() => changeSlide(1), 5000);
        }
        <?php endif; ?>
    </script>
</body>
</html>