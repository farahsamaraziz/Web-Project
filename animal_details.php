<?php
include 'db.php';

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header('Location: animals.php');
    exit();
}

$animal_id = intval($_GET['id']);

$query = "SELECT animals.*, animal_images.image_name
          FROM animals
          LEFT JOIN animal_images ON animals.animal_id = animal_images.animal_id
          WHERE animals.animal_id = $animal_id
          AND animals.an_archived = 'false'";

$result = mysqli_query($conn, $query);
$row    = mysqli_fetch_assoc($result);

if(!$row){
    header('Location: animals.php');
    exit();
}

$image  = $row['image_name'];

// Handles .jpg AND .png — uses exact filename stored in DB
if(!empty($image) && file_exists("images/" . $image)){
    $imgSrc = "images/" . htmlspecialchars($image);
} else {
    $imgSrc = "images/tiger.jpg";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo htmlspecialchars($row['an_given_name']); ?> - Lahore Zoo</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .detail-wrapper {
            max-width: 860px;
            margin: 35px auto;
            padding: 0 20px 40px;
        }
        .detail-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.12);
            overflow: hidden;
        }
        .detail-card .animal-photo {
            width: 100%;
            height: 360px;
            object-fit: cover;
            object-position: center;
            display: block;
        }
        .detail-body { padding: 30px; }
        .detail-body h1 { color:#1b4332; font-size:30px; margin-bottom:4px; }
        .detail-body .species { color:#888; font-style:italic; margin-bottom:22px; font-size:15px; }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 22px;
        }
        .info-item {
            background: #f4f9f4;
            border-left: 4px solid #2d6a4f;
            border-radius: 6px;
            padding: 11px 15px;
        }
        .info-item .lbl { font-size:11px; color:#777; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:3px; }
        .info-item .val { font-size:15px; color:#222; font-weight:bold; }
        .full-w { grid-column: span 2; }
        .desc-box {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            line-height: 1.8;
            color: #444;
            margin-bottom: 22px;
            font-size: 15px;
        }
        .desc-box h3 { color:#1b4332; margin-bottom:10px; font-size:17px; }
        .back-btn {
            display: inline-block;
            background: #2d6a4f;
            color: white !important;
            padding: 11px 26px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 14px;
        }
        .back-btn:hover { background:#1b4332; }
        @media(max-width:600px){
            .info-grid { grid-template-columns:1fr; }
            .full-w { grid-column:span 1; }
            .detail-body { padding:18px; }
            .detail-card .animal-photo { height:220px; }
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="detail-wrapper">
    <div class="detail-card">

        <img class="animal-photo"
             src="<?php echo $imgSrc; ?>"
             alt="<?php echo htmlspecialchars($row['an_given_name']); ?>">

        <div class="detail-body">
            <h1><?php echo htmlspecialchars($row['an_given_name']); ?></h1>
            <p class="species"><?php echo htmlspecialchars($row['an_species_name']); ?></p>

            <div class="info-grid">
                <div class="info-item">
                    <div class="lbl">Date of Birth</div>
                    <div class="val">
                        <?php echo ($row['an_dob'] && $row['an_dob'] != '0000-00-00')
                            ? date('d M Y', strtotime($row['an_dob'])) : 'Unknown'; ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="lbl">Gender</div>
                    <div class="val"><?php echo $row['an_gender']=='m' ? '♂ Male' : '♀ Female'; ?></div>
                </div>
                <div class="info-item">
                    <div class="lbl">Average Lifespan</div>
                    <div class="val"><?php echo htmlspecialchars($row['an_avg_lifespan']); ?></div>
                </div>
                <div class="info-item">
                    <div class="lbl">Height</div>
                    <div class="val"><?php echo $row['an_height']; ?> ft</div>
                </div>
                <div class="info-item">
                    <div class="lbl">Weight</div>
                    <div class="val"><?php echo $row['an_weight']; ?> kg</div>
                </div>
                <div class="info-item">
                    <div class="lbl">Dietary Requirements</div>
                    <div class="val"><?php echo htmlspecialchars($row['an_dietary_req']); ?></div>
                </div>
                <div class="info-item full-w">
                    <div class="lbl">Natural Habitat</div>
                    <div class="val"><?php echo htmlspecialchars($row['an_natural_habitat']); ?></div>
                </div>
                <div class="info-item full-w">
                    <div class="lbl">Population Distribution</div>
                    <div class="val"><?php echo htmlspecialchars($row['an_pop_dist']); ?></div>
                </div>
            </div>

            <?php if(!empty($row['an_description'])): ?>
            <div class="desc-box">
                <h3>About This Animal</h3>
                <?php echo nl2br(htmlspecialchars($row['an_description'])); ?>
            </div>
            <?php endif; ?>

            <a href="animals.php" class="back-btn">← Back to Animals</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
</body>
</html>