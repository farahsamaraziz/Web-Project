<?php
session_start();
include '../db.php';

if(isset($_GET['status'], $_GET['id'])){
    $id = (int)$_GET['id'];
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    if(in_array($status, ['pending','confirmed','cancelled'])){
        mysqli_query($conn, "UPDATE bookings SET status='$status' WHERE booking_id=$id");
        header("Location: bookings.php?msg=Booking+updated");
        exit();
    }
}

$result = mysqli_query($conn, "SELECT * FROM bookings ORDER BY booking_date DESC");
$total  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bookings — Lahore Zoo Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">
            <h1>🎫 Bookings</h1>
            <p><?php echo $total; ?> total ticket bookings</p>
        </div>
    </div>

    <div class="page-body">

        <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Type</th>
                            <th>Event</th>
                            <th>Tickets</th>
                            <th>Visit Date</th>
                            <th>Booked On</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if($total==0): ?>
                        <tr><td colspan="11" style="text-align:center;padding:40px;color:var(--muted)">No bookings yet.</td></tr>
                    <?php endif; ?>
                    <?php while($b = mysqli_fetch_assoc($result)):
                        $s = $b['status'] ?? 'pending';
                        $cls = $s=='confirmed'?'badge-green':($s=='cancelled'?'badge-red':'badge-yellow');
                    ?>
                    <tr>
                        <td style="color:var(--muted)">#<?php echo $b['booking_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($b['fullname']); ?></strong></td>
                        <td style="color:var(--muted)"><?php echo htmlspecialchars($b['email']); ?></td>
                        <td><?php echo htmlspecialchars($b['phone']); ?></td>
                        <td>
                            <?php if(($b['ticket_type'] ?? 'general') === 'event'): ?>
                                <span class="badge badge-yellow">Event</span>
                            <?php else: ?>
                                <span class="badge badge-blue">General</span>
                            <?php endif; ?>
                        </td>
                        <td style="color:var(--muted);font-size:12px">
                            <?php echo !empty($b['event_name']) ? htmlspecialchars(str_replace('_', ' — ', $b['event_name'])) : '—'; ?>
                        </td>
                        <td><strong><?php echo $b['tickets']; ?></strong></td>
                        <td><?php echo date('d M Y', strtotime($b['visit_date'])); ?></td>
                        <td style="color:var(--muted);font-size:12px"><?php echo date('d M Y H:i', strtotime($b['booking_date'])); ?></td>
                        <td><span class="badge <?php echo $cls; ?>"><?php echo ucfirst($s); ?></span></td>
                        <td>
                            <?php if($s != 'confirmed'): ?>
                            <a href="bookings.php?id=<?php echo $b['booking_id']; ?>&status=confirmed" class="btn btn-info btn-sm">Confirm</a>
                            <?php endif; ?>
                            <?php if($s != 'cancelled'): ?>
                            <a href="bookings.php?id=<?php echo $b['booking_id']; ?>&status=cancelled" class="btn btn-danger btn-sm" onclick="return confirm('Cancel this booking?')">Cancel</a>
                            <?php endif; ?>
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
