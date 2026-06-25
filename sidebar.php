<?php
if(!isset($_SESSION['admin'])){ header('Location: login.php'); exit(); }
$currentPage = basename($_SERVER['PHP_SELF']);

$pendingQ  = mysqli_query($conn, "SELECT COUNT(*) as c FROM bookings WHERE status='pending'");
$pendingRow = mysqli_fetch_assoc($pendingQ);
$pendingCount = $pendingRow['c'];
?>
<div class="sidebar">
    <div class="sidebar-logo">
        <img src="../images/logo.jpg" alt="Logo" onerror="this.style.display='none'">
        <div class="sidebar-logo-text">
            <h2>Lahore Zoo</h2>
            <span>Management System</span>
        </div>
    </div>

    <div class="sidebar-admin">
        <div class="sidebar-admin-avatar"><?php echo strtoupper(substr($_SESSION['admin'],0,1)); ?></div>
        <div class="sidebar-admin-info">
            <span><?php echo htmlspecialchars($_SESSION['admin']); ?></span>
            <small><?php echo ucfirst($_SESSION['admin_role'] ?? 'Admin'); ?></small>
        </div>
    </div>

    <nav>
        <div class="nav-section">Main</div>
        <a href="dashboard.php" class="nav-link <?php echo $currentPage=='dashboard.php'?'active':''; ?>">
            <span class="icon">📊</span> Dashboard
        </a>

        <div class="nav-section">Animals</div>
        <a href="animals.php" class="nav-link <?php echo $currentPage=='animals.php'?'active':''; ?>">
            <span class="icon">🦁</span> All Animals
        </a>
        <a href="add_animal.php" class="nav-link <?php echo $currentPage=='add_animal.php'?'active':''; ?>">
            <span class="icon">➕</span> Add Animal
        </a>

        <div class="nav-section">Visitors</div>
        <a href="bookings.php" class="nav-link <?php echo $currentPage=='bookings.php'?'active':''; ?>">
            <span class="icon">🎫</span> Bookings
            <?php if($pendingCount > 0): ?>
                <span class="badge"><?php echo $pendingCount; ?></span>
            <?php endif; ?>
        </a>
        <a href="visitors.php" class="nav-link <?php echo $currentPage=='visitors.php'?'active':''; ?>">
            <span class="icon">👥</span> Visitors
        </a>
        <a href="feedback.php" class="nav-link <?php echo $currentPage=='feedback.php'?'active':''; ?>">
            <span class="icon">💬</span> Feedback
        </a>

        <div class="nav-section">Site</div>
        <a href="../index.php" class="nav-link" target="_blank">
            <span class="icon">🌐</span> View Website
        </a>
    </nav>

    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn">
            <span>🚪</span> Sign Out
        </a>
    </div>
</div>
