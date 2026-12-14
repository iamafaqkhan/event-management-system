
<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION["admin_id"]) || $_SESSION["admin_role"] !== "admin") {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $event_date = $_POST["event_date"];
    $event_time = $_POST["event_time"];
    $venue = trim($_POST["venue"]);
    $capacity = (int)$_POST["capacity"];

    if (
        $title == "" ||
        $description == "" ||
        $event_date == "" ||
        $event_time == "" ||
        $venue == "" ||
        $capacity <= 0
    ) {
        $message = "Please enter valid information in all fields.";
    } else {

        $sql = "INSERT INTO events
                (title, description, event_date, event_time, venue, capacity)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssssi",
            $title,
            $description,
            $event_date,
            $event_time,
            $venue,
            $capacity
        );

        if ($stmt->execute()) {
            header("Location: manage-events.php");
            exit();
        } else {
            $message = "Unable to add event. Please try again.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width: 650px;">

        <div class="card-body p-4">

            <h3 class="mb-4">Add New Event</h3>

            <?php if ($message != ""): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Event Title</label>
                    <input type="text" name="title"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Date</label>
                    <input type="date" name="event_date"
                           class="form-control"
                           min="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Time</label>
                    <input type="time" name="event_time"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Venue</label>
                    <input type="text" name="venue"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Capacity</label>
                    <input type="number" name="capacity"
                           class="form-control" min="1" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Save Event
                </button>

                <a href="manage-events.php" class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
