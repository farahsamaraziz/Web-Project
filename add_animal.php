<?php
session_start();

// ── Auth guard ────────────────────────────────────────────────────────────────
if (empty($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../db.php';

$error = '';

// ── CSRF token setup ──────────────────────────────────────────────────────────
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (isset($_POST['save'])) {

    // ── CSRF check ────────────────────────────────────────────────────────────
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    }

    if (!$error) {
        // ── Collect & validate inputs ─────────────────────────────────────────
        $name        = trim($_POST['name']        ?? '');
        $species     = trim($_POST['species']     ?? '');
        $dob         = $_POST['dob']              ?? '';
        $gender      = $_POST['gender']           ?? '';
        $lifespan    = trim($_POST['lifespan']    ?? '');
        $location_id = (int)($_POST['location_id'] ?? 0);
        $class_id    = (int)($_POST['class_id']    ?? 0);
        $diet        = trim($_POST['diet']        ?? '');
        $habitat     = trim($_POST['habitat']     ?? '');
        $pop_dist    = trim($_POST['pop_dist']    ?? '');
        $height      = (float)($_POST['height']   ?? 0);
        $weight      = (float)($_POST['weight']   ?? 0);
        $desc        = trim($_POST['description'] ?? '');
        $joindate    = date('Y-m-d');

        // Basic required-field validation
        if ($name === '' || $species === '' || !in_array($gender, ['m', 'f']) || !$location_id || !$class_id) {
            $error = 'Please fill in all required fields.';
        }

        // Validate date format
        if (!$error && $dob !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
            $error = 'Invalid date of birth format.';
        }
    }

    // ── Image upload ──────────────────────────────────────────────────────────
    $image_name = null;
    if (!$error && !empty($_FILES['image']['name'])) {
        $original_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($original_ext, $allowed_exts)) {
            $error = 'Invalid image format. Use JPG, PNG, GIF or WebP.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = 'Image must be smaller than 5 MB.';
        } else {
            // Use a unique filename to avoid collisions and path traversal
            $safe_base  = preg_replace('/[^a-z0-9_]/', '_', strtolower($name));
            $image_name = $safe_base . '_' . bin2hex(random_bytes(6)) . '.' . $original_ext;
            $dest       = realpath('../images') . '/' . $image_name;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $dest)) {
                $error      = 'Failed to save the uploaded image.';
                $image_name = null;
            }
        }
    }

    // ── Insert into database (prepared statement) ─────────────────────────────
    if (!$error) {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO animals
                (an_given_name, an_species_name, an_dob, an_gender, an_avg_lifespan,
                 location_id, class_id, an_dietary_req, an_natural_habitat, an_pop_dist,
                 an_joindate, an_height, an_weight, an_description,
                 an_med_record, an_transfer, an_transfer_reason,
                 an_death_date, an_death_cause, an_incineration, an_archived)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '', '', '', '', '', '', 'false')"
        );

        // dob: store NULL if empty
        $dob_val = $dob !== '' ? $dob : null;

        mysqli_stmt_bind_param(
            $stmt,
            'sssssiiisssdds',
            $name, $species, $dob_val, $gender, $lifespan,
            $location_id, $class_id,
            $diet, $habitat, $pop_dist,
            $joindate, $height, $weight, $desc
        );

        if (mysqli_stmt_execute($stmt)) {
            $new_id = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);

            if ($image_name) {
                $img_stmt = mysqli_prepare($conn,
                    "INSERT INTO animal_images (animal_id, image_name) VALUES (?, ?)"
                );
                mysqli_stmt_bind_param($img_stmt, 'is', $new_id, $image_name);
                mysqli_stmt_execute($img_stmt);
                mysqli_stmt_close($img_stmt);
            }

            header("Location: animals.php?msg=Animal+added+successfully");
            exit();
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
            mysqli_stmt_close($stmt);
        }
    }
}

$locations = mysqli_query($conn, "SELECT * FROM locations ORDER BY location_name");
$classes   = mysqli_query($conn, "SELECT * FROM classifications WHERE class_archived='false' ORDER BY class_id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Animal — Lahore Zoo Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">
            <h1>➕ Add New Animal</h1>
            <p>Fill in the details to register a new animal</p>
        </div>
        <div class="topbar-right">
            <a href="animals.php" class="btn btn-outline">← Back to Animals</a>
        </div>
    </div>

    <div class="page-body">

        <?php if ($error): ?>
            <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">

            <!-- CSRF token -->
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">

            <div class="two-col">

                <div class="card">
                    <div class="card-header"><h2>🦁 Basic Information</h2></div>
                    <div class="card-body">
                        <div class="form-grid">

                            <div class="form-group">
                                <label>Given Name *</label>
                                <input type="text" name="name" placeholder="e.g. Simba" required
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label>Species Name *</label>
                                <input type="text" name="species" placeholder="e.g. Panthera leo" required
                                       value="<?php echo htmlspecialchars($_POST['species'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label>Date of Birth</label>
                                <input type="date" name="dob"
                                       value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label>Gender *</label>
                                <select name="gender" required>
                                    <option value="m" <?php echo ($_POST['gender'] ?? '') === 'm' ? 'selected' : ''; ?>>♂ Male</option>
                                    <option value="f" <?php echo ($_POST['gender'] ?? '') === 'f' ? 'selected' : ''; ?>>♀ Female</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Average Lifespan</label>
                                <input type="text" name="lifespan" placeholder="e.g. 20 Years"
                                       value="<?php echo htmlspecialchars($_POST['lifespan'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label>Category *</label>
                                <select name="class_id" required>
                                    <option value="">— Select Category —</option>
                                    <?php while ($c = mysqli_fetch_assoc($classes)): ?>
                                    <option value="<?php echo (int)$c['class_id']; ?>"
                                        <?php echo ($_POST['class_id'] ?? '') == $c['class_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($c['class_display_name']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Location / Enclosure *</label>
                                <select name="location_id" required>
                                    <option value="">— Select Location —</option>
                                    <?php while ($l = mysqli_fetch_assoc($locations)): ?>
                                    <option value="<?php echo (int)$l['location_id']; ?>"
                                        <?php echo ($_POST['location_id'] ?? '') == $l['location_id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($l['location_name']); ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Dietary Requirements</label>
                                <input type="text" name="diet" placeholder="e.g. Meat, Grass &amp; Fruits"
                                       value="<?php echo htmlspecialchars($_POST['diet'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label>Height (ft)</label>
                                <input type="number" step="0.1" name="height" placeholder="e.g. 4.5"
                                       value="<?php echo htmlspecialchars($_POST['height'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label>Weight (kg)</label>
                                <input type="number" step="0.1" name="weight" placeholder="e.g. 180"
                                       value="<?php echo htmlspecialchars($_POST['weight'] ?? ''); ?>">
                            </div>

                            <div class="form-group full">
                                <label>Natural Habitat</label>
                                <input type="text" name="habitat" placeholder="e.g. Savanna &amp; Grasslands"
                                       value="<?php echo htmlspecialchars($_POST['habitat'] ?? ''); ?>">
                            </div>

                            <div class="form-group full">
                                <label>Population Distribution</label>
                                <input type="text" name="pop_dist" placeholder="e.g. 20,000 in Africa"
                                       value="<?php echo htmlspecialchars($_POST['pop_dist'] ?? ''); ?>">
                            </div>

                        </div>
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:20px">

                    <div class="card">
                        <div class="card-header"><h2>🖼 Animal Image</h2></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Upload Photo</label>
                                <input type="file" name="image" accept=".jpg,.jpeg,.png,.gif,.webp"
                                       onchange="previewImg(this)">
                                <small style="color:#888">Max 5 MB · JPG, PNG, GIF, WebP</small>
                            </div>
                            <div id="img-preview" style="margin-top:10px;display:none">
                                <img id="preview-img" style="width:100%;border-radius:10px;max-height:200px;object-fit:cover" alt="Preview">
                            </div>
                        </div>
                    </div>

                    <div class="card" style="flex:1">
                        <div class="card-header"><h2>📝 Description</h2></div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>About This Animal</label>
                                <textarea name="description" placeholder="Write a description of this animal..."
                                          style="min-height:160px"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-body">
                            <div class="form-actions">
                                <button type="submit" name="save" class="btn btn-primary"
                                        style="flex:1;justify-content:center;padding:13px">
                                    ✅ Save Animal
                                </button>
                                <a href="animals.php" class="btn btn-outline"
                                   style="flex:1;justify-content:center;padding:13px">Cancel</a>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </form>

    </div>
</div>

<script>
function previewImg(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('img-preview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

</body>
</html>