
<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "user") {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">
            Event Management
        </a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">

    <h2>
        Welcome, <?php echo htmlspecialchars($_SESSION["user_name"]); ?>!
    </h2>

    <p>You have successfully logged into your account.</p>

    <a href="events.php" class="btn btn-primary">
        Browse Events
    </a>

    <a href="my-registrations.php" class="btn btn-success">
        My Registrations
    </a>

</div>

</body>
</html>
