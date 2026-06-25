<?php
session_start();
include '../db.php';

if(isset($_GET['review'])){
    $id = (int)$_GET['review'];
    mysqli_query($conn, "UPDATE feedback SET f_reviewed='true' WHERE feedback_id=$id");
    header("Location: feedback.php?msg=Feedback+marked+as+reviewed");
    exit();
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$where  = "1=1";
if($filter == 'unread') $where = "f_reviewed='false'";
if($filter == 'read')   $where = "f_reviewed='true'";

$result   = mysqli_query($conn, "SELECT * FROM feedback WHERE $where ORDER BY feedback_id DESC");
$total    = mysqli_num_rows($result);
$unread   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) c FROM feedback WHERE f_reviewed='false'"))['c'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback — Lahore Zoo Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">
            <h1>💬 Feedback</h1>
            <p><?php echo $total; ?> messages · <?php echo $unread; ?> unread</p>
        </div>
    </div>

    <div class="page-body">

        <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="card" style="margin-bottom:20px">
            <div class="card-body" style="padding:16px 24px">
                <div style="display:flex;gap:10px;flex-wrap:wrap">
                    <a href="feedback.php" class="btn <?php echo $filter=='all'?'btn-primary':'btn-outline'; ?> btn-sm">All (<?php echo mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM feedback"))['c']; ?>)</a>
                    <a href="feedback.php?filter=unread" class="btn <?php echo $filter=='unread'?'btn-primary':'btn-outline'; ?> btn-sm">Unread (<?php echo $unread; ?>)</a>
                    <a href="feedback.php?filter=read"   class="btn <?php echo $filter=='read'?'btn-primary':'btn-outline'; ?> btn-sm">Read</a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>From</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if($total==0): ?>
                        <tr><td colspan="7" style="text-align:center;padding:40px;color:var(--muted)">No feedback found.</td></tr>
                    <?php endif; ?>
                    <?php while($f = mysqli_fetch_assoc($result)): ?>
                    <tr style="<?php echo $f['f_reviewed']=='false'?'background:#fffde7':''; ?>">
                        <td style="color:var(--muted);font-size:12px">#<?php echo $f['feedback_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($f['f_firstname'].' '.$f['f_lastname']); ?></strong></td>
                        <td style="color:var(--muted)"><?php echo htmlspecialchars($f['f_email']); ?></td>
                        <td><strong><?php echo htmlspecialchars($f['f_subject']); ?></strong></td>
                        <td style="max-width:300px;font-size:13px;color:#555"><?php echo htmlspecialchars(substr($f['f_message'],0,100)).(strlen($f['f_message'])>100?'…':''); ?></td>
                        <td>
                            <?php if($f['f_reviewed']=='false'): ?>
                                <span class="badge badge-yellow">Unread</span>
                            <?php else: ?>
                                <span class="badge badge-green">Read</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($f['f_reviewed']=='false'): ?>
                            <a href="feedback.php?review=<?php echo $f['feedback_id']; ?>" class="btn btn-info btn-sm">✓ Mark Read</a>
                            <?php else: ?>
                            <span style="color:var(--muted);font-size:12px">—</span>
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
