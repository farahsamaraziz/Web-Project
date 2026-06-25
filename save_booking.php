<?php
include 'db.php';

function ensureBookingColumns($conn) {
    $check = mysqli_query($conn, "SHOW COLUMNS FROM bookings LIKE 'ticket_type'");
    if ($check && mysqli_num_rows($check) === 0) {
        mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN ticket_type VARCHAR(20) NOT NULL DEFAULT 'general'");
        mysqli_query($conn, "ALTER TABLE bookings ADD COLUMN event_name VARCHAR(255) DEFAULT NULL");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    ensureBookingColumns($conn);

    $fullname   = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $phone      = mysqli_real_escape_string($conn, $_POST['phone']);
    $tickets    = (int)$_POST['tickets'];
    $visit_date = mysqli_real_escape_string($conn, $_POST['visit_date']);
    $ticket_type = ($_POST['ticket_type'] ?? 'general') === 'event' ? 'event' : 'general';
    $event_name = $ticket_type === 'event'
        ? mysqli_real_escape_string($conn, $_POST['event_name'] ?? '')
        : '';

    if ($ticket_type === 'event' && $event_name === '') {
        echo "<script>alert('Please select an event.'); window.location.href='booking.php?type=event';</script>";
        exit();
    }

    $query = "INSERT INTO bookings (fullname, email, phone, tickets, visit_date, booking_date, ticket_type, event_name)
              VALUES ('$fullname', '$email', '$phone', $tickets, '$visit_date', NOW(), '$ticket_type', " .
              ($event_name !== '' ? "'$event_name'" : "NULL") . ")";

    if (mysqli_query($conn, $query)) {
        $msg = $ticket_type === 'event' ? 'Event ticket booked successfully!' : 'General ticket booked successfully!';
        echo "<script>
                alert('$msg');
                window.location.href='booking.php" . ($ticket_type === 'event' ? '?type=event' : '') . "';
              </script>";
    } else {
        echo "<script>
                alert('Error: " . addslashes(mysqli_error($conn)) . "');
                window.location.href='booking.php';
              </script>";
    }

} else {
    header('Location: booking.php');
}
