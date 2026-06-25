<!DOCTYPE html>
<html>
<head>
    <title>Zoo Map - Lahore Zoo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="map-page">
    <h1>🗺️ Zoo Maps</h1>
    <p>Find your way around Lahore Zoo</p>

    <!-- Internal Zoo Map -->
    <div class="map-section">
        <h2>📍 Zoo Internal Map</h2>
        <div style="background: #f5f5f5; padding: 20px; border-radius: 15px; text-align: center;">
            <img src="images/internalMap.jpg" alt="Zoo Internal Map"
                 style="width: 50%; max-width: 500px; height: auto; border-radius: 10px; display: block; margin: 0 auto;"
                 onerror="this.style.display='none'">
        </div>
    </div>

    <!-- Google Map -->
    <div class="map-section">
        <h2>📍 How to Reach Us</h2>
        <div class="google-map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3400.123456!2d74.123456!3d31.123456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391904c8acc1a71b%3A0x5f6b6b6b6b6b6b6b!2sLahore%20Zoo!5e0!3m2!1sen!2s!4v1234567890"
                width="100%"
                height="350"
                style="border:0;"
                allowfullscreen=""
                loading="lazy">
            </iframe>
        </div>
        <div class="location-info">
            <p><strong>📍 Address:</strong> 90 Shahrah-e-Quaid-e-Azam, The Mall, Lahore, Punjab 54000, Pakistan</p>
            <p><strong>📞 Phone:</strong> (042) 36314682</p>
            <p><strong>✉️ Email:</strong> lahorezoolahore@gmail.com</p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>

</body>
</html>