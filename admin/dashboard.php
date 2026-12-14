
<?php
session_start();

if (
    !isset($_SESSION["admin_id"]) ||
    $_SESSION["admin_role"] !== "admin"
) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="dashboard.php">
            Admin Panel
        </a>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>

    </div>
</nav>

<div class="container mt-5">

    <h2>
        Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>!
    </h2>

    <p>You are successfully logged in as an administrator.</p>

    <a href="manage-events.php" class="btn btn-primary mt-3">
        Manage Events
    </a>

    <a href="manage-registrations.php" class="btn btn-success mt-3">
        Manage Registrations
    </a>

</div>

</body>
</html>
