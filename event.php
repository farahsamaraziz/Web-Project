<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Animal Events - Lahore Zoo</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .events-page { max-width:1200px; margin:0 auto; padding:40px 20px 70px; }
        .events-page h1 { text-align:center; color:#1b4332; font-size:38px; margin-bottom:6px; }
        .events-sub { text-align:center; color:#666; font-size:16px; margin-bottom:45px; }

        /* TODAY HERO */
        .today-hero {
            border-radius:22px; overflow:hidden;
            display:flex; flex-wrap:wrap;
            box-shadow:0 12px 40px rgba(27,67,50,0.28);
            margin-bottom:55px; background:#1b4332;
        }
        .today-hero-img { flex:0 0 420px; max-width:420px; display:flex; align-self:stretch; background:#0d2b1f; }
        .today-hero-img img { width:100%; height:100%; min-height:360px; object-fit:cover; object-position:center 35%; display:block; flex:1; }
        .today-hero-body { flex:1; padding:40px; color:white; display:flex; flex-direction:column; justify-content:center; min-width:260px; }
        .today-badge { display:inline-block; background:#FFC107; color:#1b4332; font-weight:bold; font-size:12px; padding:5px 16px; border-radius:20px; margin-bottom:16px; text-transform:uppercase; letter-spacing:1px; width:fit-content; }
        .today-hero-body h2 { font-size:34px; margin:0 0 6px; }
        .today-species { font-style:italic; opacity:0.75; margin-bottom:16px; font-size:14px; }
        .today-meta { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:18px; }
        .today-meta span { background:rgba(255,255,255,0.15); padding:7px 16px; border-radius:20px; font-size:13px; }
        .today-hero-body p { opacity:0.92; line-height:1.75; font-size:15px; margin-bottom:24px; }
        .today-cta { display:inline-block; background:#FFC107; color:#1b4332 !important; padding:12px 28px; border-radius:8px; text-decoration:none; font-weight:bold; font-size:15px; width:fit-content; transition:background 0.2s; margin-right:12px; margin-bottom:10px; }
        .today-cta:hover { background:#e6ac00; }
        .today-book { display:inline-block; background:white; color:#1b4332 !important; padding:12px 28px; border-radius:8px; text-decoration:none; font-weight:bold; font-size:15px; width:fit-content; transition:background 0.2s; }
        .today-book:hover { background:#f0f0f0; }

        /* WEEK GRID */
        .week-heading { text-align:center; color:#1b4332; font-size:26px; margin-bottom:8px; }
        .week-sub { text-align:center; color:#888; margin-bottom:28px; font-size:15px; }
        .week-grid { display:grid; grid-template-columns:repeat(7,1fr); gap:14px; margin-bottom:60px; }
        .day-card { background:white; border-radius:14px; overflow:hidden; box-shadow:0 4px 14px rgba(0,0,0,0.09); transition:transform 0.25s,box-shadow 0.25s; text-decoration:none; color:inherit; display:flex; flex-direction:column; border:3px solid transparent; }
        .day-card:hover { transform:translateY(-6px); box-shadow:0 12px 28px rgba(0,0,0,0.15); border-color:#2d6a4f; }
        .day-card.is-today { border-color:#FFC107; box-shadow:0 6px 24px rgba(255,193,7,0.4); }
        .day-card img { width:100%; height:120px; object-fit:cover; object-position:center 35%; display:block; }
        .day-card-body { padding:12px; flex:1; display:flex; flex-direction:column; }
        .day-label { font-size:10px; text-transform:uppercase; letter-spacing:0.8px; color:#999; margin-bottom:3px; }
        .day-card-body h3 { font-size:14px; color:#1b4332; margin:0 0 4px; }
        .day-time { font-size:11px; color:#2d6a4f; font-weight:bold; margin-top:auto; }
        .today-pill { display:inline-block; background:#FFC107; color:#1b4332; font-size:9px; font-weight:bold; padding:2px 8px; border-radius:10px; margin-bottom:4px; text-transform:uppercase; }

        /* EVENT DETAIL ROWS */
        .event-row { display:flex; gap:0; margin-bottom:28px; border-radius:18px; overflow:hidden; box-shadow:0 5px 22px rgba(0,0,0,0.10); background:white; min-height:230px; flex-wrap:nowrap; align-items:stretch; }
        .event-row.reverse { flex-direction:row-reverse; }
        .event-row-img { flex:0 0 340px; max-width:340px; min-height:230px; align-self:stretch; display:flex; background:#e8f0ea; }
        .event-row-img img { width:100%; height:100%; min-height:230px; object-fit:cover; object-position:center 35%; display:block; flex:1; }
        .event-row-body { flex:1; padding:28px 32px; display:flex; flex-direction:column; justify-content:center; min-width:220px; }
        .evt-day-badge { display:inline-block; background:#e8f5e9; color:#1b4332; font-size:12px; font-weight:bold; padding:4px 14px; border-radius:20px; margin-bottom:10px; width:fit-content; }
        .event-row-body h3 { font-size:24px; color:#1b4332; margin:0 0 4px; }
        .evt-species { color:#888; font-style:italic; font-size:14px; margin-bottom:12px; }
        .evt-meta { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:14px; }
        .evt-meta span { background:#f4f9f4; border:1px solid #c8e6c9; color:#2d6a4f; padding:5px 14px; border-radius:20px; font-size:13px; font-weight:bold; }
        .event-row-body p { color:#555; line-height:1.7; font-size:14px; margin-bottom:18px; }
        .evt-btns { display:flex; gap:12px; flex-wrap:wrap; }
        .evt-detail-btn { display:inline-block; background:#2d6a4f; color:white !important; padding:10px 22px; border-radius:7px; text-decoration:none; font-weight:bold; font-size:14px; transition:background 0.2s; }
        .evt-detail-btn:hover { background:#1b4332; }
        .evt-book-btn { display:inline-block; background:#FFC107; color:#1b4332 !important; padding:10px 22px; border-radius:7px; text-decoration:none; font-weight:bold; font-size:14px; transition:background 0.2s; }
        .evt-book-btn:hover { background:#e6ac00; }

        /* BOOKING BOX */
        .booking-notice {
            background: linear-gradient(135deg,#1b4332,#2d6a4f);
            color:white; border-radius:16px; padding:35px 40px;
            text-align:center; margin-bottom:55px;
            box-shadow:0 8px 30px rgba(27,67,50,0.25);
        }
        .booking-notice h3 { font-size:24px; margin-bottom:10px; }
        .booking-notice p { opacity:0.9; margin-bottom:22px; font-size:15px; line-height:1.6; }
        .booking-notice .price-tag { display:inline-block; background:#FFC107; color:#1b4332; font-size:28px; font-weight:bold; padding:10px 30px; border-radius:12px; margin-bottom:22px; }
        .book-now-big { display:inline-block; background:white; color:#1b4332 !important; padding:14px 40px; border-radius:10px; text-decoration:none; font-weight:bold; font-size:17px; transition:background 0.2s; }
        .book-now-big:hover { background:#f0f0f0; }

        @media(max-width:1024px){ .week-grid { grid-template-columns:repeat(4,1fr); } }
        @media(max-width:700px){
            .today-hero { flex-direction:column; }
            .today-hero-img { flex:none; max-width:100%; }
            .today-hero-img img { min-height:220px; }
            .today-hero-body { padding:24px 20px; }
            .week-grid { grid-template-columns:repeat(2,1fr); }
            .event-row,.event-row.reverse { flex-direction:column; flex-wrap:wrap; }
            .event-row-img { flex:none; max-width:100%; width:100%; }
            .event-row-img img { min-height:220px; max-height:280px; }
        }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<?php
require 'event_schedule.php';

$today    = (int)date('w');
$todayEvt = $schedule[$today];
$todayImg = file_exists("images/{$todayEvt['image']}") ? $todayEvt['image'] : 'tiger.jpg';
$todayPos = $todayEvt['imgPos'] ?? 'center 35%';
?>

<div class="events-page">

    <h1>🎪 Animal Events</h1>
    <p class="events-sub">A unique animal experience every day — all events at <strong><?php echo EVENT_TIME; ?></strong> · Event Ticket: <strong><?php echo EVENT_PRICE; ?></strong></p>

    <!-- TODAY'S EVENT HERO -->
    <div class="today-hero">
        <div class="today-hero-img">
            <img src="images/<?php echo htmlspecialchars($todayImg); ?>"
                 alt="<?php echo htmlspecialchars($todayEvt['animal']); ?>"
                 style="object-position:<?php echo htmlspecialchars($todayPos); ?>"
                 onerror="this.src='images/tiger.jpg'">
        </div>
        <div class="today-hero-body">
            <span class="today-badge">⭐ Today's Event — <?php echo $todayEvt['day']; ?></span>
            <h2><?php echo $todayEvt['emoji'].' '.$todayEvt['animal']; ?> Day</h2>
            <div class="today-species"><?php echo $todayEvt['species']; ?></div>
            <div class="today-meta">
                <span>🕐 <?php echo $todayEvt['time']; ?></span>
                <span>📍 <?php echo $todayEvt['loc']; ?></span>
                <span>⏱ <?php echo $todayEvt['dur']; ?></span>
                <span>🎫 <?php echo $todayEvt['price']; ?></span>
            </div>
            <p><?php echo $todayEvt['desc']; ?></p>
            <div>
                <a href="animal_details.php?id=<?php echo $todayEvt['id']; ?>" class="today-cta">Meet the <?php echo $todayEvt['animal']; ?> →</a>
                <a href="booking.php?type=event&amp;event=<?php echo urlencode($todayEvt['day'].'_'.$todayEvt['animal']); ?>#event" class="today-book">🎫 Book This Event</a>
            </div>
        </div>
    </div>

    <!-- BOOKING NOTICE -->
    <div class="booking-notice">
        <h3>🎫 Book Your Event Ticket</h3>
        <p>Join us for an exclusive animal experience every day at <?php echo EVENT_TIME; ?>.<br>Each event is guided by our expert keepers for an unforgettable visit.</p>
        <div class="price-tag"><?php echo EVENT_PRICE; ?> per person</div><br>
        <a href="booking.php?type=event#event" class="book-now-big">Book Event Tickets →</a>
    </div>

    <!-- WEEKLY SCHEDULE -->
    <h2 class="week-heading">📅 Weekly Schedule</h2>
    <p class="week-sub">All events start at <?php echo EVENT_TIME; ?> · Click any animal to learn more</p>
    <div class="week-grid">
        <?php foreach($schedule as $n => $evt):
            $isToday = ($n === $today);
            $cardImg = file_exists("images/{$evt['image']}") ? $evt['image'] : 'tiger.jpg';
            $cardPos = $evt['imgPos'] ?? 'center 35%';
        ?>
        <a href="animal_details.php?id=<?php echo $evt['id']; ?>"
           class="day-card <?php echo $isToday ? 'is-today' : ''; ?>">
            <img src="images/<?php echo htmlspecialchars($cardImg); ?>" alt="<?php echo htmlspecialchars($evt['animal']); ?>" style="object-position:<?php echo htmlspecialchars($cardPos); ?>" onerror="this.src='images/tiger.jpg'">
            <div class="day-card-body">
                <?php if($isToday): ?><span class="today-pill">Today</span><?php endif; ?>
                <div class="day-label"><?php echo $evt['day']; ?></div>
                <h3><?php echo $evt['emoji'].' '.$evt['animal']; ?></h3>
                <div class="day-time">🕐 <?php echo $evt['time']; ?></div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- ALL EVENTS DETAIL -->
    <h2 class="week-heading">🗓 All Events In Detail</h2>
    <p class="week-sub">Full information for every daily animal event</p>

    <?php foreach($schedule as $n => $evt):
        $isToday = ($n === $today);
        $imgFile = $evt['image'];
        if (!file_exists("images/$imgFile")) {
            $imgFile = 'tiger.jpg';
        }
        $imgPos = $evt['imgPos'] ?? 'center 35%';
    ?>
    <div class="event-row<?php echo ($n % 2 === 1) ? ' reverse' : ''; ?>">
        <div class="event-row-img">
            <img src="images/<?php echo htmlspecialchars($imgFile); ?>" alt="<?php echo htmlspecialchars($evt['animal']); ?>" style="object-position:<?php echo htmlspecialchars($imgPos); ?>" onerror="this.src='images/tiger.jpg'">
        </div>
        <div class="event-row-body">
            <span class="evt-day-badge"><?php echo $evt['emoji'].' '.$evt['day']; ?><?php if($isToday) echo ' &nbsp;⭐ Today'; ?></span>
            <h3><?php echo $evt['animal']; ?> Day</h3>
            <div class="evt-species"><?php echo $evt['species']; ?></div>
            <div class="evt-meta">
                <span>🕐 <?php echo $evt['time']; ?></span>
                <span>📍 <?php echo $evt['loc']; ?></span>
                <span>⏱ <?php echo $evt['dur']; ?></span>
                <span>🎫 <?php echo $evt['price']; ?></span>
            </div>
            <p><?php echo $evt['desc']; ?></p>
            <div class="evt-btns">
                <a href="animal_details.php?id=<?php echo $evt['id']; ?>" class="evt-detail-btn">View <?php echo $evt['animal']; ?> →</a>
                <a href="booking.php?type=event&amp;event=<?php echo urlencode($evt['day'].'_'.$evt['animal']); ?>#event" class="evt-book-btn">🎫 Book — <?php echo EVENT_PRICE; ?></a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

</div>

<?php include 'footer.php'; ?>
</body>
</html>