<?php
session_start();

// Redirect to login page if not logged in
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}

// Logout functionality
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* Read bookings */
$bookings = [];
$filename = 'bookings.txt';
if (file_exists($filename)) {
    $lines = file($filename, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $bookings = array_reverse($lines);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Management - Loving Homes</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .logo {
            display: flex;
            align-items: center;   /* vertical alignment */
            gap: 10px;             /* space between image and text */
        }

            .logo img {
            height: 40px;          /* adjust as needed */
            width: auto;
        }
    </style>
</head>
<body>

<header>
    <nav>
        <div class="logo"><img src="logo 3.png" alt="" srcset="">Loving Homes</div>
        <ul class="nav-links">
            <li><a href="index.html">View Site</a></li>
            <li><a href="admin-bookings.php">Bookings</a></li>
            <li><a href="?logout=1">Logout</a></li>
        </ul>
    </nav>
</header>

<main>
    <h1>Booking Management</h1>
    <p>Total Bookings: <strong><?php echo count($bookings); ?></strong></p>

    <?php if (empty($bookings)): ?>
        <p>No bookings yet.</p>
    <?php else: ?>
        <div class="bookings-list">
            <?php foreach ($bookings as $booking): ?>
                <div class="booking-item">
                    <div class="booking-meta">
                        <?php
                        if (preg_match('/\[(.*?)\]/', $booking, $matches)) {
                            echo "<strong>Submitted:</strong> " . $matches[1];
                        }
                        ?>
                        <span class="status-badge status-new">NEW</span>
                    </div>
                    <div class="booking-details">
                        <?php
                        $parts = explode('|', $booking);
                        foreach ($parts as $part) {
                            if (strpos($part, ':') !== false) {
                                list($key, $value) = explode(':', $part, 2);
                                echo "<p><strong>" . trim($key) . ":</strong> " . trim($value) . "</p>";
                            }
                        }
                        ?>
                    </div>
                    <div class="booking-actions">
                        <button onclick="markContacted(this)">Mark as Contacted</button>
                        <button onclick="deleteBooking(this)" style="background:#e74c3c;">Delete</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer>
    <p>&copy; 2025 Loving Homes . All rights reserved.</p>
</footer>

<script>
function markContacted(button) {
    const item = button.closest('.booking-item');
    const badge = item.querySelector('.status-badge');
    badge.textContent = 'CONTACTED';
    badge.className = 'status-badge';
    badge.style.background = '#fff3cd';
    badge.style.color = '#856404';
    button.disabled = true;
}

function deleteBooking(button) {
    if (confirm('Are you sure you want to delete this booking?')) {
        button.closest('.booking-item').style.display = 'none';
    }
}

setInterval(() => {
    location.reload();
}, 30000);
</script>

</body>
</html>
