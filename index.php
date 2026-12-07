<?php
// index.php - LOGIN PAGE (this is the first page)
session_start();
include "db.php";

// if the student is already logged in, go to the events page
if (isset($_SESSION['user_id'])) {
    header("Location: events.php");
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $student_id = trim($_POST['student_id']);
    $password = $_POST['password'];

    if ($student_id == "" || $password == "") {
        $error = "Please enter your student ID and password.";
    } else {
        $stmt = $conn->prepare("SELECT user_id, full_name, password FROM users WHERE student_id = ?");
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();

            if (password_verify($password, $row['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['full_name'] = $row['full_name'];
                header("Location: events.php");
                exit();
            } else {
                $error = "Wrong student ID or password.";
            }
        } else {
            $error = "Wrong student ID or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Campus Events</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <div class="header">
        <h1>Campus Event Registration</h1>
    </div>

    <div class="login-box">
        <h2>Student Login</h2>

        <?php if ($error != "") { ?>
            <p class="error"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>

        <form method="post" action="index.php">
            <label>Student ID</label>
            <input type="text" name="student_id" placeholder="Enter your student ID">

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password">

            <button type="submit" class="btn">Login</button>
        </form>
    </div>

</body>
</html>
