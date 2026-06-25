<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Lahore Zoo</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .entrance-gallery-item {
            border-radius: 16px; overflow: hidden;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            transition: box-shadow 0.3s;
        }
        .entrance-gallery-item:hover { box-shadow: 0 12px 32px rgba(0,0,0,0.25); }
        .entrance-gallery-item img {
            width: 100%; height: 100%; object-fit: cover;
            display: block; transition: transform 0.4s ease;
        }
        .entrance-gallery-item:hover img { transform: scale(1.04); }
        @media(max-width:700px){
            .entrance-grid  { grid-template-columns: 1fr !important; }
            .entrance-span  { grid-column: span 1 !important; }
        }
        /* Hero — full width, heads visible, professional look */
        .hero {
            background-size: cover !important;
            background-position: center 15% !important;
            background-repeat: no-repeat !important;
            min-height: 600px !important;
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<section class="hero">
    <div class="hero-content">
        <h2>Welcome To The Zoo</h2>
        <p>Explore Wild Animals &amp; Book Tickets Online</p>
        <a href="booking.php" class="btn">Book Now</a>
    </div>
</section>

<h2 class="section-title">Popular Animals</h2>

<?php
$pop = mysqli_query($conn,
    "SELECT animals.*, animal_images.image_name
     FROM animals
     LEFT JOIN animal_images ON animals.animal_id = animal_images.animal_id
     WHERE animals.an_archived='false'
     GROUP BY animals.animal_id
     ORDER BY animals.animal_id ASC LIMIT 3");
?>
<div class="animals-container">
<?php while($a = mysqli_fetch_assoc($pop)):
    $src = (!empty($a['image_name']) && file_exists("images/".$a['image_name']))
           ? "images/".htmlspecialchars($a['image_name']) : "images/tiger.jpg";
?>
    <div class="card">
        <img src="<?php echo $src; ?>" alt="<?php echo htmlspecialchars($a['an_given_name']); ?>">
        <div class="card-content">
            <h3><?php echo htmlspecialchars($a['an_given_name']); ?></h3>
            <p><?php echo htmlspecialchars($a['an_species_name']); ?></p>
            <a href="animal_details.php?id=<?php echo $a['animal_id']; ?>" class="btn">View Details</a>
        </div>
    </div>
<?php endwhile; ?>
</div>

<script src="script.js"></script>

<!-- Plan Your Visit -->
<h2 class="section-title">Plan Your Visit</h2>
<section style="background:#f5f5f5; padding:40px 20px 50px;">
    <div style="max-width:1100px; margin:0 auto; display:flex; gap:50px; align-items:center; flex-wrap:wrap;">
        <div style="flex:1; min-width:280px; max-width:460px;">
            <img src="images/welcome.jpg" alt="Welcome to Lahore Zoo"
                 style="width:100%; height:320px; object-fit:cover;
                        border-radius:16px; display:block;
                        box-shadow:0 8px 24px rgba(0,0,0,0.12);">
        </div>
        <div style="flex:1; min-width:280px;">
            <div style="margin-bottom:22px;">
                <h3 style="margin:0 0 8px; color:#aa6e14; font-size:18px;">🕘 Zoo Timings</h3>
                <p style="margin:0; line-height:1.6; color:#444;">Open from <strong>09:00 am till sunset</strong>, seven days a week.</p>
            </div>
            <div style="margin-bottom:22px;">
                <h3 style="margin:0 0 8px; color:#4CAF50; font-size:18px;">🎫 Ticket Rates</h3>
                <ul style="margin:0; padding-left:20px; line-height:1.9; color:#444;">
                    <li>Adults &amp; Children: <strong>PKR 100</strong></li>
                    <li>Senior Citizens (60+): <strong>Free</strong></li>
                    <li>Special Animal Events: <strong>PKR 500</strong></li>
                </ul>
            </div>
            <div>
                <h3 style="margin:0 0 8px; color:#b15a13; font-size:18px;">📝 Note</h3>
                <ul style="margin:0; padding-left:20px; line-height:1.9; color:#444;">
                    <li>Tickets valid for the date of purchase only.</li>
                    <li>Non-refundable and non-transferable.</li>
                    <li>Student package available on request.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Entrance Gallery -->
<h2 class="section-title">Our Zoo Entrance</h2>
<section style="background:#fff; padding:20px 40px 60px;">
    <div class="entrance-grid"
         style="max-width:1200px; margin:0 auto; display:grid;
                grid-template-columns:repeat(2,1fr); gap:20px;">
        <div class="entrance-gallery-item entrance-span" style="grid-column:span 2; height:380px;">
            <img src="images/entrance.png" alt="Zoo Entrance Main">
        </div>
        <div class="entrance-gallery-item" style="height:260px;">
            <img src="images/entrance1.png" alt="Zoo Entrance 1">
        </div>
        <div class="entrance-gallery-item" style="height:260px;">
            <img src="images/entrance2.png" alt="Zoo Entrance 2">
        </div>
        <div class="entrance-gallery-item entrance-span" style="grid-column:span 2; height:300px;">
            <img src="images/entrance3.png" alt="Zoo Entrance 3">
        </div>
    </div>
</section>

<?php if(isset($_GET['success'])): ?>
    <div class="success-msg">Booking Successfully Done!</div>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>