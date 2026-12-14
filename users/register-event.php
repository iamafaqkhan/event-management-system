
<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "user") {
    header("Location: login.php");
    exit();
}

$message = "";

if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid event ID.");
}

$event_id = (int)$_GET["id"];
$user_id = (int)$_SESSION["user_id"];

// Check whether event exists and is still upcoming
$sql = "SELECT * FROM events
        WHERE event_id = ? AND event_date >= CURDATE()";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $event_id);
$stmt->execute();

$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    die("Event not found or registration is closed.");
}

// Process registration
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check existing registration
    $check = $conn->prepare(
        "SELECT registration_id FROM registrations
         WHERE user_id = ? AND event_id = ?"
    );

    $check->bind_param("ii", $user_id, $event_id);
    $check->execute();

    $existing = $check->get_result()->fetch_assoc();
    $check->close();

    if ($existing) {
        $message = "You have already registered for this event.";
    } else {

        // Check available capacity
        $count = $conn->prepare(
            "SELECT COUNT(*) AS total FROM registrations
             WHERE event_id = ? AND status = 'registered'"
        );

        $count->bind_param("i", $event_id);
        $count->execute();

        $total = $count->get_result()->fetch_assoc()["total"];
        $count->close();

        if ($total >= $event["capacity"]) {
            $message = "Sorry, this event is full.";
        } else {

            $insert = $conn->prepare(
                "INSERT INTO registrations (user_id, event_id)
                 VALUES (?, ?)"
            );

            $insert->bind_param("ii", $user_id, $event_id);

            if ($insert->execute()) {
                $message = "You have successfully registered!";
            } else {
                $message = "Registration failed. Please try again.";
            }

            $insert->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width: 600px;">

        <div class="card-body p-4">

            <h3>Event Registration</h3>

            <h5 class="mt-3">
                <?php echo htmlspecialchars($event["title"]); ?>
            </h5>

            <p>
                Date:
                <?php echo htmlspecialchars($event["event_date"]); ?>
            </p>

            <p>
                Venue:
                <?php echo htmlspecialchars($event["venue"]); ?>
            </p>

            <?php if (!empty($message)): ?>
                <div class="alert alert-info">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <button type="submit" class="btn btn-primary">
                    Confirm Registration
                </button>

                <a href="events.php" class="btn btn-secondary">
                    Back to Events
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
