<?php
session_start();
include '../db.php';

$totalAnimals  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM animals WHERE an_archived='false'"))['c'];
$totalBookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM bookings"))['c'];
$todayBookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM bookings WHERE DATE(booking_date)=CURDATE()"))['c'];
$totalVisitors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM visitors WHERE v_archived='false'"))['c'];
$pendingBk     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM bookings WHERE status='pending'"))['c'];
$totalTickets  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(tickets) c FROM bookings"))['c'] ?? 0;
$unreadFeedback= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM feedback WHERE f_reviewed='false'"))['c'];

$mammals   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM animals WHERE class_id=1 AND an_archived='false'"))['c'];
$birds     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM animals WHERE class_id=2 AND an_archived='false'"))['c'];
$fish      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM animals WHERE class_id=3 AND an_archived='false'"))['c'];
$reptiles  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM animals WHERE class_id=4 AND an_archived='false'"))['c'];
$amphibians= mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM animals WHERE class_id=5 AND an_archived='false'"))['c'];

$recentBk = mysqli_query($conn, "SELECT * FROM bookings ORDER BY booking_date DESC LIMIT 6");
$recentAnimals = mysqli_query($conn, "SELECT animals.*, animal_images.image_name FROM animals LEFT JOIN animal_images ON animals.animal_id=animal_images.animal_id WHERE an_archived='false' GROUP BY animals.animal_id ORDER BY animals.animal_id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard — Lahore Zoo Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">
            <h1>Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin']); ?>! Here's what's happening today.</p>
        </div>
        <div class="topbar-right">
            <span class="topbar-date">📅 <?php echo date('l, d M Y'); ?></span>
            <a href="add_animal.php" class="btn btn-primary">➕ Add Animal</a>
        </div>
    </div>

    <div class="page-body">

        <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon green">🦁</div>
                <div class="stat-info">
                    <h3><?php echo $totalAnimals; ?></h3>
                    <p>Total Animals</p>
                    <div class="trend up">↑ <?php echo $mammals; ?> mammals · <?php echo $birds; ?> birds</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow">🎫</div>
                <div class="stat-info">
                    <h3><?php echo $totalBookings; ?></h3>
                    <p>Total Bookings</p>
                    <div class="trend up">↑ <?php echo $todayBookings; ?> today · <?php echo $pendingBk; ?> pending</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue">👥</div>
                <div class="stat-info">
                    <h3><?php echo $totalVisitors; ?></h3>
                    <p>Registered Visitors</p>
                    <div class="trend up">↑ <?php echo $totalTickets; ?> tickets sold</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red">💬</div>
                <div class="stat-info">
                    <h3><?php echo $unreadFeedback; ?></h3>
                    <p>Unread Feedback</p>
                    <div class="trend <?php echo $unreadFeedback>0?'down':'up'; ?>">
                        <?php echo $unreadFeedback>0 ? '⚠ Needs review' : '✓ All reviewed'; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="quick-grid">
            <a href="add_animal.php" class="quick-card">
                <span class="qicon">🦒</span>
                <span>Add Animal</span>
            </a>
            <a href="bookings.php" class="quick-card">
                <span class="qicon">🎟️</span>
                <span>Manage Bookings</span>
            </a>
            <a href="visitors.php" class="quick-card">
                <span class="qicon">👤</span>
                <span>View Visitors</span>
            </a>
            <a href="feedback.php" class="quick-card">
                <span class="qicon">📩</span>
                <span>Read Feedback</span>
            </a>
        </div>

        <div class="three-col">
            <div class="card">
                <div class="card-header">
                    <h2>🎫 Recent Bookings</h2>
                    <a href="bookings.php" class="btn btn-outline btn-sm">View All</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Tickets</th>
                                <th>Visit Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while($b = mysqli_fetch_assoc($recentBk)): ?>
                        <tr>
                            <td style="color:var(--muted)">#<?php echo $b['booking_id']; ?></td>
                            <td><?php echo htmlspecialchars($b['fullname']); ?></td>
                            <td><strong><?php echo $b['tickets']; ?></strong></td>
                            <td><?php echo date('d M Y', strtotime($b['visit_date'])); ?></td>
                            <td>
                                <?php
                                $s = $b['status'] ?? 'pending';
                                $cls = $s=='confirmed'?'badge-green':($s=='cancelled'?'badge-red':'badge-yellow');
                                echo "<span class='badge $cls'>".ucfirst($s)."</span>";
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>🐾 By Category</h2>
                </div>
                <div class="card-body">
                    <?php
                    $cats = [
                        ['🐅 Mammals',    $mammals],
                        ['🐦 Birds',       $birds],
                        ['🐟 Fish',        $fish],
                        ['🐍 Reptiles',    $reptiles],
                        ['🐸 Amphibians',  $amphibians],
                    ];
                    foreach($cats as $cat):
                        $pct = $totalAnimals > 0 ? round(($cat[1]/$totalAnimals)*100) : 0;
                    ?>
                    <div style="margin-bottom:18px">
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                            <span style="font-size:13px;font-weight:600"><?php echo $cat[0]; ?></span>
                            <span style="font-size:13px;color:var(--muted)"><?php echo $cat[1]; ?> animals</span>
                        </div>
                        <div style="background:var(--bg);border-radius:20px;height:8px;overflow:hidden">
                            <div style="width:<?php echo $pct; ?>%;height:100%;background:var(--mid);border-radius:20px;transition:width 0.6s"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>🦁 Recently Added Animals</h2>
                <a href="animals.php" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Animal</th>
                            <th>Species</th>
                            <th>Gender</th>
                            <th>Date of Birth</th>
                            <th>Weight</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while($a = mysqli_fetch_assoc($recentAnimals)): ?>
                    <tr>
                        <td>
                            <div class="animal-name-cell">
                                <?php if(!empty($a['image_name'])): ?>
                                    <img src="../images/<?php echo htmlspecialchars($a['image_name']); ?>" class="animal-thumb" onerror="this.style.display='none'">
                                <?php else: ?>
                                    <div class="animal-thumb-placeholder">🐾</div>
                                <?php endif; ?>
                                <strong><?php echo htmlspecialchars($a['an_given_name']); ?></strong>
                            </div>
                        </td>
                        <td style="font-style:italic;color:var(--muted)"><?php echo htmlspecialchars($a['an_species_name']); ?></td>
                        <td><?php echo $a['an_gender']=='m'?'♂ Male':'♀ Female'; ?></td>
                        <td><?php echo $a['an_dob']!='0000-00-00' ? date('d M Y',strtotime($a['an_dob'])) : '—'; ?></td>
                        <td><?php echo $a['an_weight']; ?> kg</td>
                        <td>
                            <a href="../animal_details.php?id=<?php echo $a['animal_id']; ?>" class="btn btn-info btn-sm" target="_blank">View</a>
                            <a href="delete_animal.php?id=<?php echo $a['animal_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this animal?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

</body>
</html>
