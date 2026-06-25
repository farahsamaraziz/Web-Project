<?php
session_start();
include '../db.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where  = "an_archived='false'";
if($search) $where .= " AND (an_given_name LIKE '%$search%' OR an_species_name LIKE '%$search%')";

$result = mysqli_query($conn, "SELECT animals.*, animal_images.image_name FROM animals LEFT JOIN animal_images ON animals.animal_id=animal_images.animal_id WHERE $where GROUP BY animals.animal_id ORDER BY animals.animal_id DESC");
$total  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Animals — Lahore Zoo Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">
            <h1>🦁 All Animals</h1>
            <p><?php echo $total; ?> active animals in the zoo</p>
        </div>
        <div class="topbar-right">
            <a href="add_animal.php" class="btn btn-primary">➕ Add Animal</a>
        </div>
    </div>

    <div class="page-body">

        <?php if(isset($_GET['msg'])): ?>
        <div class="alert alert-success">✅ <?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="card" style="margin-bottom:20px">
            <div class="card-body" style="padding:16px 24px">
                <form method="GET" style="display:flex;gap:12px;align-items:center">
                    <input type="text" name="search" class="search-input" placeholder="🔍 Search by name or species..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="btn btn-primary btn-sm">Search</button>
                    <?php if($search): ?><a href="animals.php" class="btn btn-outline btn-sm">Clear</a><?php endif; ?>
                </form>
            </div>
        </div>

        <div class="card">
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
                    <?php if($total==0): ?>
                        <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--muted)">No animals found.</td></tr>
                    <?php endif; ?>
                    <?php while($a = mysqli_fetch_assoc($result)): ?>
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
