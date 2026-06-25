<?php
include 'db.php';
require 'event_schedule.php';

$activeSection = 'general';
$selectedEvent = '';

if (isset($_GET['type']) && $_GET['type'] === 'event') {
    $activeSection = 'event';
}
if (isset($_GET['event'])) {
    $activeSection = 'event';
    $selectedEvent = $_GET['event'];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Ticket - Lahore Zoo</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .booking-page { max-width:1100px; margin:40px auto 60px; padding:0 20px; }
        .booking-page > h1 { text-align:center; color:#1b4332; font-size:32px; margin-bottom:8px; }
        .booking-page > p { text-align:center; color:#666; margin-bottom:32px; }
        .booking-sections { display:grid; grid-template-columns:1fr 1fr; gap:28px; align-items:start; }
        .ticket-section {
            background:#f9f9f9; border-radius:14px; padding:28px;
            box-shadow:0 4px 18px rgba(0,0,0,0.08); border:2px solid #e0e0e0;
            scroll-margin-top:90px;
        }
        .ticket-section.highlight { border-color:#2d6a4f; box-shadow:0 6px 24px rgba(45,106,79,0.18); }
        .ticket-section h2 { color:#1b4332; margin:0 0 6px; font-size:22px; }
        .ticket-section .ticket-price {
            display:inline-block; background:#e8f5e9; color:#2d6a4f;
            font-weight:bold; padding:6px 14px; border-radius:20px; font-size:14px; margin-bottom:18px;
        }
        .ticket-section.event-ticket h2 { color:#1b4332; }
        .ticket-section.event-ticket .ticket-price { background:#fff8e1; color:#e65100; }
        .ticket-desc { color:#666; font-size:14px; line-height:1.6; margin-bottom:20px; }
        .booking-form .form-group select {
            width:100%; padding:10px; border:1px solid #ddd; border-radius:5px;
            font-size:16px; box-sizing:border-box; background:white;
        }
        .event-hint { font-size:12px; color:#2d6a4f; margin-top:6px; }
        @media(max-width:800px){ .booking-sections { grid-template-columns:1fr; } }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="booking-page">
    <h1>🎫 Book Your Tickets</h1>
    <p>Choose general zoo entry or a special daily animal event at <?php echo EVENT_TIME; ?></p>

    <div class="booking-sections">

        <!-- GENERAL TICKET -->
        <div id="general" class="ticket-section <?php echo $activeSection === 'general' ? 'highlight' : ''; ?>">
            <h2>🦁 General Ticket</h2>
            <span class="ticket-price"><?php echo GENERAL_PRICE; ?> per person</span>
            <p class="ticket-desc">Standard zoo admission — explore all exhibits, animals, and grounds at your own pace during opening hours.</p>

            <form action="save_booking.php" method="POST" class="booking-form">
                <input type="hidden" name="ticket_type" value="general">

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Number of Tickets</label>
                    <input type="number" name="tickets" min="1" max="20" required>
                </div>
                <div class="form-group">
                    <label>Visit Date</label>
                    <input type="date" name="visit_date" min="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <button type="submit" class="btn-book">Book General Ticket</button>
            </form>
        </div>

        <!-- EVENT TICKET -->
        <div id="event" class="ticket-section event-ticket <?php echo $activeSection === 'event' ? 'highlight' : ''; ?>">
            <h2>🎪 Event Ticket</h2>
            <span class="ticket-price"><?php echo EVENT_PRICE; ?> per person · <?php echo EVENT_TIME; ?></span>
            <p class="ticket-desc">Join a guided daily animal experience — one special event each day of the week with our expert keepers.</p>

            <form action="save_booking.php" method="POST" class="booking-form">
                <input type="hidden" name="ticket_type" value="event">

                <div class="form-group">
                    <label>Select Event</label>
                    <select name="event_name" required>
                        <option value="">— Choose an event —</option>
                        <?php foreach ($schedule as $evt):
                            $val = $evt['day'] . '_' . $evt['animal'];
                            $label = $evt['emoji'] . ' ' . $evt['day'] . ' — ' . $evt['animal'] . ' Day (' . EVENT_TIME . ')';
                        ?>
                        <option value="<?php echo htmlspecialchars($val); ?>" <?php echo $selectedEvent === $val ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($label); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="event-hint">Events run every <?php echo EVENT_TIME; ?> at the listed location.</div>
                </div>
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" required>
                </div>
                <div class="form-group">
                    <label>Number of Tickets</label>
                    <input type="number" name="tickets" min="1" max="20" required>
                </div>
                <div class="form-group">
                    <label>Visit Date</label>
                    <input type="date" name="visit_date" min="<?php echo date('Y-m-d'); ?>" required>
                    <div class="event-hint">Pick a date that falls on your chosen event day (e.g. Tuesday for Tiger Day).</div>
                </div>
                <button type="submit" class="btn-book" style="background:#FFC107;color:#1b4332;">Book Event Ticket</button>
            </form>
        </div>

    </div>
</div>

<?php if ($activeSection === 'event'): ?>
<script>document.getElementById('event').scrollIntoView({behavior:'smooth', block:'start'});</script>
<?php else: ?>
<script>
if (window.location.hash === '#event') {
    document.getElementById('event').scrollIntoView({behavior:'smooth', block:'start'});
} else if (window.location.hash === '#general') {
    document.getElementById('general').scrollIntoView({behavior:'smooth', block:'start'});
}
</script>
<?php endif; ?>

<?php include 'footer.php'; ?>
</body>
</html>
