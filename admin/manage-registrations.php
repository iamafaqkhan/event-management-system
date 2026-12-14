
<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION["admin_id"]) || $_SESSION["admin_role"] !== "admin") {
    header("Location: login.php");
    exit();
}

// Retrieve all registrations with user and event details
$sql = "SELECT
            registrations.registration_id,
            registrations.registration_date,
            registrations.status,
            users.name,
            users.email,
            events.title,
            events.event_date,
            events.venue
        FROM registrations
        INNER JOIN users
            ON registrations.user_id = users.user_id
        INNER JOIN events
            ON registrations.event_id = events.event_id
        ORDER BY registrations.registration_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Manage Registrations</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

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

    <h2 class="mb-4">Manage Registrations</h2>

    <div class="table-responsive">

        <table class="table table-bordered table-striped bg-white">

            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Event</th>
                    <th>Event Date</th>
                    <th>Venue</th>
                    <th>Registration Date</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($result && $result->num_rows > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo (int)$row["registration_id"]; ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["email"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["title"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["event_date"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["venue"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["registration_date"]); ?>
                            </td>

                            <td>
                                <?php if ($row["status"] == "registered"): ?>
                                    <span class="badge bg-success">Registered</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php endif; ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            No registrations found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

    <a href="dashboard.php" class="btn btn-secondary">
        Back to Dashboard
    </a>

</div>

</body>
</html>
