<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION["admin_id"]) || $_SESSION["admin_role"] !== "admin") {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM events ORDER BY event_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </nav>

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Manage Events</h2>

            <a href="add-event.php" class="btn btn-primary">
                + Add New Event
            </a>
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-striped bg-white">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Event Name</th>
                        <th>Date</th>
                        <th>Venue</th>
                        <th>Capacity</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result->num_rows > 0): ?>

                        <?php while ($event = $result->fetch_assoc()): ?>

                            <tr>
                                <td><?php echo (int) $event["event_id"]; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($event["title"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($event["event_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($event["venue"]); ?>
                                </td>

                                <td><?php echo (int) $event["capacity"]; ?></td>

                                <td>
                                    <a href="edit-event.php?id=<?php echo (int) $event["event_id"]; ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="delete-event.php" method="POST" class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this event?');">

                                        <input type="hidden" name="id" value="<?php echo (int) $event['event_id']; ?>">

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Delete
                                        </button>

                                    </form>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                No events found.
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