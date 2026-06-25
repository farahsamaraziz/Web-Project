<?php
include 'db.php';

$success = false;
$errors  = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname  = trim($_POST['lastname'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $subject   = trim($_POST['subject'] ?? '');
    $message   = trim($_POST['message'] ?? '');

    if($firstname === '') $errors[] = "First name is required.";
    if($lastname === '')  $errors[] = "Last name is required.";
    if($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "A valid email is required.";
    if($subject === '')   $errors[] = "Subject is required.";
    if($message === '')   $errors[] = "Message cannot be empty.";

    if(empty($errors)){
        $stmt = mysqli_prepare($conn, "INSERT INTO feedback (f_firstname, f_lastname, f_email, f_subject, f_message, f_reviewed) VALUES (?, ?, ?, ?, ?, 'false')");
        mysqli_stmt_bind_param($stmt, "sssss", $firstname, $lastname, $email, $subject, $message);

        if(mysqli_stmt_execute($stmt)){
            $success = true;
            $firstname = $lastname = $email = $subject = $message = '';
        } else {
            $errors[] = "Something went wrong while submitting your message. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>


<header>
    <div class="logo" style="display: flex; align-items: center; gap: 10px;">
        <img src="images/logo.jpg" alt="Zoo Logo" style="margin: 0; padding: 0;">
        <h1 style="margin: 0; padding: 0;">Lahore Zoo</h1>
    </div>
   

    <nav>
        <a href="index.php">Home</a>
        <a href="animals.php">Animals</a>
        <a href="booking.php">Book Ticket</a>
        <a href="contact.php">Contact</a>
        <a href="admin/login.php">Admin</a>
    </nav>
    </header>


<div class="booking-form">

    <h2>Contact Us</h2>

    <?php if($success): ?>
        <div class="alert alert-success">✅ Thank you! Your message has been sent.</div>
    <?php endif; ?>

    <?php if(!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach($errors as $err): ?>
                <p>⚠ <?php echo htmlspecialchars($err); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="contact.php">
        <input type="text" name="firstname" placeholder="First Name" value="<?php echo htmlspecialchars($firstname ?? ''); ?>">

        <input type="text" name="lastname" placeholder="Last Name" value="<?php echo htmlspecialchars($lastname ?? ''); ?>">

        <input type="email" name="email" placeholder="Your Email" value="<?php echo htmlspecialchars($email ?? ''); ?>">

        <input type="text" name="subject" placeholder="Subject" value="<?php echo htmlspecialchars($subject ?? ''); ?>">

        <textarea name="message" rows="5" placeholder="Message"><?php echo htmlspecialchars($message ?? ''); ?></textarea>

        <button type="submit">Send Message</button>
    </form>

</div>

<?php include 'footer.php'; ?>

</body>
</html>