<?php
require_once __DIR__ . '/../config.php';

// Get current page
$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Allowed pages
$allowed_pages = ['dashboard', 'jadwal', 'carousel', 'video', 'background'];

if (!in_array($page, $allowed_pages)) {
    $page = 'dashboard';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Solo Technopark</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="menu-toggle" onclick="toggleSidebar()" id="menuToggle">☰</button>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>🏢 Admin Panel</h2>
        </div>
        <nav class="sidebar-menu">
            <a href="?page=dashboard" class="menu-item <?php echo $page === 'dashboard' ? 'active' : ''; ?>">
                <i>📊</i> Dashboard
            </a>
            <a href="?page=jadwal" class="menu-item <?php echo $page === 'jadwal' ? 'active' : ''; ?>">
                <i>📅</i> Jadwal Kegiatan
            </a>
            <a href="?page=carousel" class="menu-item <?php echo $page === 'carousel' ? 'active' : ''; ?>">
                <i>🖼️</i> Carousel
            </a>
            <a href="?page=video" class="menu-item <?php echo $page === 'video' ? 'active' : ''; ?>">
                <i>🎥</i> Video
            </a>
            <a href="?page=background" class="menu-item <?php echo $page === 'background' ? 'active' : ''; ?>">
                <i>🖼️</i> Background Foto
            </a>
            <a href="../index.php" class="menu-item" target="_blank">
                <i>👁️</i> Lihat Display
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php
        // Include the appropriate page
        $page_file = "pages/{$page}.php";
        if (file_exists($page_file)) {
            include $page_file;
        } else {
            include 'pages/dashboard.php';
        }
        ?>
    </div>

    <script>
        // Mobile menu toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            sidebar.classList.toggle('open');
            
            // Change icon
            if (sidebar.classList.contains('open')) {
                menuToggle.textContent = '✕';
            } else {
                menuToggle.textContent = '☰';
            }
        }
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('open');
                    menuToggle.textContent = '☰';
                }
            }
        });
        
        // Close sidebar when clicking on menu item on mobile
        document.querySelectorAll('.menu-item').forEach(item => {
            item.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    const sidebar = document.getElementById('sidebar');
                    const menuToggle = document.getElementById('menuToggle');
                    sidebar.classList.remove('open');
                    menuToggle.textContent = '☰';
                }
            });
        });
    </script>
</body>
</html>
