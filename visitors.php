<?php
session_start();
include '../db.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where  = "v_archived='false'";
if($search) $where .= " AND (v_firstname LIKE '%$search%' OR v_lastname LIKE '%$search%' OR v_email LIKE '%$search%')";

$result = mysqli_query($conn, "SELECT * FROM visitors WHERE $where ORDER BY visitor_id DESC");
$total  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Visitors — Lahore Zoo Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">
            <h1>👥 Visitors</h1>
            <p><?php echo $total; ?> registered visitors</p>
        </div>
    </div>

    <div class="page-body">
        <div class="card" style="margin-bottom:20px">
            <div class="card-body" style="padding:16px 24px">
                <form method="GET" style="display:flex;gap:12px;align-items:center">
                    <input type="text" name="search" class="search-input" placeholder="🔍 Search by name or email..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Search</button>
                    <?php if($search): ?><a href="visitors.php" class="btn btn-outline btn-sm">Clear</a><?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Total Bookings</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if($total==0): ?>
                        <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--muted)">No visitors found.</td></tr>
                    <?php endif; ?>
                    <?php while($v = mysqli_fetch_assoc($result)):
                        $bkCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM tickets WHERE visitor_id={$v['visitor_id']}"))['c'];
                    ?>
                    <tr>
                        <td style="color:var(--muted);font-size:12px">#<?php echo $v['visitor_id']; ?></td>
                        <td><?php echo htmlspecialchars($v['v_firstname']); ?></td>
                        <td><?php echo htmlspecialchars($v['v_lastname']); ?></td>
                        <td style="color:var(--muted)"><?php echo htmlspecialchars($v['v_email']); ?></td>
                        <td><?php echo htmlspecialchars($v['v_address']); ?></td>
                        <td><span class="badge badge-blue"><?php echo $bkCount; ?> visits</span></td>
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
