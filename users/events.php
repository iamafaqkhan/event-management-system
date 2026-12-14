
<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "user") {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM events
        WHERE event_date >= CURDATE()
        ORDER BY event_date ASC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Upcoming Events</title>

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

    <h2 class="mb-4">Upcoming Events</h2>

    <div class="row">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($event = $result->fetch_assoc()): ?>

                <div class="col-md-4 mb-4">

                    <div class="card shadow h-100">

                        <?php if (!empty($event["image"])): ?>
                            <img
                                src="../assets/images/<?php echo htmlspecialchars($event["image"]); ?>"
                                class="card-img-top"
                                style="height: 200px; object-fit: cover;"
                                alt="Event image">
                        <?php endif; ?>

                        <div class="card-body">

                            <h5 class="card-title">
                                <?php echo htmlspecialchars($event["title"]); ?>
                            </h5>

                            <p class="card-text">
                                <?php echo htmlspecialchars($event["description"]); ?>
                            </p>

                            <p>
                                <strong>Date:</strong>
                                <?php echo htmlspecialchars($event["event_date"]); ?>
                            </p>

                            <p>
                                <strong>Time:</strong>
                                <?php echo htmlspecialchars($event["event_time"]); ?>
                            </p>

                            <p>
                                <strong>Venue:</strong>
                                <?php echo htmlspecialchars($event["venue"]); ?>
                            </p>

                            <p>
                                <strong>Capacity:</strong>
                                <?php echo (int)$event["capacity"]; ?>
                            </p>

                            <a href="register-event.php?id=<?php echo (int)$event["event_id"]; ?>"
                               class="btn btn-primary">
                                Register for Event
                            </a>

                        </div>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="alert alert-info">
                    No upcoming events available.
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
