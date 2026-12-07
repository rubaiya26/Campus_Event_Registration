<?php
// cancel.php - CANCEL REGISTRATION form (same process as registering)
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// get the registration id (from the link, or from the hidden field when the form is submitted)
if (isset($_POST['registration_id'])) {
    $registration_id = (int) $_POST['registration_id'];
} else if (isset($_GET['registration_id'])) {
    $registration_id = (int) $_GET['registration_id'];
} else {
    header("Location: events.php");
    exit();
}

// find the registration (it must belong to this student and must still be active)
$sql = "SELECT registrations.registration_id, registrations.event_id, registrations.full_name,
               registrations.student_id, registrations.email, registrations.phone,
               events.title, events.event_date, events.venue
        FROM registrations
        JOIN events ON events.event_id = registrations.event_id
        WHERE registrations.registration_id = ?
        AND registrations.user_id = ?
        AND registrations.status = 'registered'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $registration_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    header("Location: events.php");
    exit();
}
$reg = $result->fetch_assoc();


// when the cancel form is submitted
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // 1. change the status of the registration to cancelled (NOW() is the MySQL server time)
    $stmt = $conn->prepare("UPDATE registrations SET status = 'cancelled', cancelled_at = NOW() WHERE registration_id = ? AND user_id = ?");
    $stmt->bind_param("ii", $registration_id, $user_id);
    $stmt->execute();

    // 2. save it in the log table too (so it can be traced)
    $stmt = $conn->prepare("INSERT INTO registration_log (registration_id, user_id, event_id, full_name, student_id, action, action_time) VALUES (?, ?, ?, ?, ?, 'CANCELLED', NOW())");
    $stmt->bind_param("iiiss", $registration_id, $user_id, $reg['event_id'], $reg['full_name'], $reg['student_id']);
    $stmt->execute();

    // go back to the events page and show the pop up
    header("Location: events.php?msg=cancelled");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cancel Registration - Campus Events</title>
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

    <div class="form-box">
        <h2>Cancel Registration</h2>

        <p><b>Event:</b> <?php echo htmlspecialchars($reg['title']); ?></p>
        <p><b>Date:</b> <?php echo date("d M Y", strtotime($reg['event_date'])); ?></p>
        <p><b>Venue:</b> <?php echo htmlspecialchars($reg['venue']); ?></p>

        <p>Your registration details:</p>

        <form method="post" action="cancel.php">
            <input type="hidden" name="registration_id" value="<?php echo $reg['registration_id']; ?>">

            <label>Full Name</label>
            <input type="text" value="<?php echo htmlspecialchars($reg['full_name']); ?>" readonly>

            <label>Student ID</label>
            <input type="text" value="<?php echo htmlspecialchars($reg['student_id']); ?>" readonly>

            <label>Email</label>
            <input type="text" value="<?php echo htmlspecialchars($reg['email']); ?>" readonly>

            <label>Phone Number</label>
            <input type="text" value="<?php echo htmlspecialchars($reg['phone']); ?>" readonly>

            <button type="submit" class="btn btn-red">Confirm Cancellation</button>
            <a href="events.php" class="btn btn-gray">Back</a>
        </form>
    </div>

</body>
</html>
