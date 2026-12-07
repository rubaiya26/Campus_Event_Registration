<?php
// register.php - REGISTRATION FORM for one event
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$error = "";

// get the event id (from the link, or from the hidden field when the form is submitted)
if (isset($_POST['event_id'])) {
    $event_id = (int) $_POST['event_id'];
} else if (isset($_GET['event_id'])) {
    $event_id = (int) $_GET['event_id'];
} else {
    header("Location: events.php");
    exit();
}

// find the event (it must exist and must be upcoming)
$stmt = $conn->prepare("SELECT title, event_date, event_time, venue FROM events WHERE event_id = ? AND event_date >= CURDATE()");
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows != 1) {
    header("Location: events.php");
    exit();
}
$event = $result->fetch_assoc();

// check if the student is already registered for this event
$stmt = $conn->prepare("SELECT registration_id FROM registrations WHERE user_id = ? AND event_id = ? AND status = 'registered'");
$stmt->bind_param("ii", $user_id, $event_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    header("Location: events.php");
    exit();
}

// the name, student ID and email always come from the logged in student's account
// (the student cannot change them, so nobody can register for another person)
$stmt = $conn->prepare("SELECT full_name, student_id, email FROM users WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$full_name = $user['full_name'];
$student_id = $user['student_id'];
$email = $user['email'];

// the phone number is the only thing the student types
$phone = "";


// when the form is submitted
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $phone = trim($_POST['phone']);

    if ($phone == "") {
        $error = "Please enter your phone number.";
    } else {
        // 1. save the registration (NOW() is the date and time of the MySQL server)
        $stmt = $conn->prepare("INSERT INTO registrations (user_id, event_id, full_name, student_id, email, phone, status, registered_at) VALUES (?, ?, ?, ?, ?, ?, 'registered', NOW())");
        $stmt->bind_param("iissss", $user_id, $event_id, $full_name, $student_id, $email, $phone);
        $stmt->execute();
        $registration_id = $conn->insert_id;

        // 2. save it in the log table too (so it can be traced)
        $stmt = $conn->prepare("INSERT INTO registration_log (registration_id, user_id, event_id, full_name, student_id, action, action_time) VALUES (?, ?, ?, ?, ?, 'REGISTERED', NOW())");
        $stmt->bind_param("iiiss", $registration_id, $user_id, $event_id, $full_name, $student_id);
        $stmt->execute();

        // go back to the events page and show the pop up
        header("Location: events.php?msg=registered");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Campus Events</title>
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
        <h2>Register for Event</h2>

        <p><b>Event:</b> <?php echo htmlspecialchars($event['title']); ?></p>
        <p><b>Date:</b> <?php echo date("d M Y", strtotime($event['event_date'])); ?></p>
        <p><b>Venue:</b> <?php echo htmlspecialchars($event['venue']); ?></p>

        <?php if ($error != "") { ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <form method="post" action="register.php">
            <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">

            <label>Full Name</label>
            <input type="text" value="<?php echo htmlspecialchars($full_name); ?>" readonly>

            <label>Student ID</label>
            <input type="text" value="<?php echo htmlspecialchars($student_id); ?>" readonly>

            <label>Email</label>
            <input type="text" value="<?php echo htmlspecialchars($email); ?>" readonly>

            <label>Phone Number</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($phone); ?>">

            <button type="submit" class="btn">Submit Registration</button>
            <a href="events.php" class="btn btn-gray">Back</a>
        </form>
    </div>

</body>
</html>
