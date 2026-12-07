<?php
// events.php - UPCOMING CAMPUS EVENTS PAGE
session_start();
include "db.php";

// only logged in students can see this page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// message for the pop up window (set by register.php and cancel.php)
$popup = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] == "registered") {
        $popup = "registered";
    } else if ($_GET['msg'] == "cancelled") {
        $popup = "cancelled";
    }
}

// get all upcoming events
// the LEFT JOIN checks if this student is currently registered for the event
$sql = "SELECT events.event_id, events.title, events.description, events.event_date,
               events.event_time, events.venue, registrations.registration_id
        FROM events
        LEFT JOIN registrations
            ON registrations.event_id = events.event_id
            AND registrations.user_id = ?
            AND registrations.status = 'registered'
        WHERE events.event_date >= CURDATE()
        ORDER BY events.event_date, events.event_time";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Events - Campus Events</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="header">
        <h1>Campus Event Registration</h1>
        <div class="user-info">
            Logged in as: <?php echo htmlspecialchars($_SESSION['full_name']); ?> |
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2>Upcoming Campus Events</h2>

        <?php if ($result->num_rows == 0) { ?>
            <p>There are no upcoming events right now.</p>
        <?php } ?>

        <?php while ($event = $result->fetch_assoc()) { ?>
            <div class="event-card">
                <h3><?php echo htmlspecialchars($event['title']); ?></h3>
                <p><?php echo htmlspecialchars($event['description']); ?></p>
                <p><b>Date:</b> <?php echo date("d M Y", strtotime($event['event_date'])); ?></p>
                <p><b>Time:</b> <?php echo date("h:i A", strtotime($event['event_time'])); ?></p>
                <p><b>Venue:</b> <?php echo htmlspecialchars($event['venue']); ?></p>

                <?php if ($event['registration_id'] == null) { ?>
                    <!-- not registered yet -->
                    <a href="register.php?event_id=<?php echo $event['event_id']; ?>" class="btn">Register</a>
                <?php } else { ?>
                    <!-- already registered, so show the cancel button -->
                    <p class="registered-text">You are registered for this event.</p>
                    <a href="cancel.php?registration_id=<?php echo $event['registration_id']; ?>" class="btn btn-red">Cancel Registration</a>
                <?php } ?>
            </div>
        <?php } ?>
    </div>


    <?php if ($popup == "registered") { ?>
        <div class="popup-background">
            <div class="popup-box">
                <div class="popup-icon green-icon">&#10004;</div>
                <h2>Registration Successful</h2>
                <p>You have been registered for the event.</p>
                <a href="events.php" class="btn">OK</a>
            </div>
        </div>
    <?php } ?>

    <?php if ($popup == "cancelled") { ?>
        <div class="popup-background">
            <div class="popup-box">
                <div class="popup-icon red-icon">&#10006;</div>
                <h2>Registration Cancelled</h2>
                <p>Your registration has been cancelled.</p>
                <a href="events.php" class="btn">OK</a>
            </div>
        </div>
    <?php } ?>

</body>
</html>
