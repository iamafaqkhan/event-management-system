
<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "user") {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION["user_id"];

$sql = "SELECT
            registrations.registration_id,
            registrations.registration_date,
            registrations.status,
            events.title,
            events.event_date,
            events.event_time,
            events.venue
        FROM registrations
        INNER JOIN events
        ON registrations.event_id = events.event_id
        WHERE registrations.user_id = ?
        ORDER BY registrations.registration_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Registrations</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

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

    <h2 class="mb-4">My Registrations</h2>

    <?php if ($result->num_rows > 0): ?>

        <div class="table-responsive">

            <table class="table table-bordered table-striped bg-white">

                <thead class="table-dark">
                    <tr>
                        <th>Event Name</th>
                        <th>Event Date</th>
                        <th>Time</th>
                        <th>Venue</th>
                        <th>Registration Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row["title"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["event_date"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["event_time"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["venue"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row["registration_date"]); ?>
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    <?php echo htmlspecialchars($row["status"]); ?>
                                </span>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="alert alert-info">
            You have not registered for any events yet.
        </div>

    <?php endif; ?>

    <a href="events.php" class="btn btn-primary mt-3">
        Browse More Events
    </a>

</div>

</body>
</html>

<?php
$stmt->close();
?>
