
<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION["admin_id"]) || $_SESSION["admin_role"] !== "admin") {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT)) {
    die("Invalid event ID.");
}

$id = (int)$_GET["id"];

$stmt = $conn->prepare("SELECT * FROM events WHERE event_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$event = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$event) {
    die("Event not found.");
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
        $title == "" || $description == "" ||
        $event_date == "" || $event_time == "" ||
        $venue == "" || $capacity <= 0
    ) {
        $message = "Please enter valid information in all fields.";
    } else {

        $sql = "UPDATE events
                SET title = ?, description = ?, event_date = ?,
                    event_time = ?, venue = ?, capacity = ?
                WHERE event_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssssii",
            $title,
            $description,
            $event_date,
            $event_time,
            $venue,
            $capacity,
            $id
        );

        if ($stmt->execute()) {
            header("Location: manage-events.php");
            exit();
        } else {
            $message = "Unable to update event.";
        }

        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow mx-auto" style="max-width: 650px;">
        <div class="card-body p-4">

            <h3 class="mb-4">Edit Event</h3>

            <?php if ($message != ""): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Event Title</label>
                    <input type="text" name="title" class="form-control"
                           value="<?php echo htmlspecialchars($event["title"]); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"
                              required><?php echo htmlspecialchars($event["description"]); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Date</label>
                    <input type="date" name="event_date" class="form-control"
                           value="<?php echo htmlspecialchars($event["event_date"]); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Time</label>
                    <input type="time" name="event_time" class="form-control"
                           value="<?php echo htmlspecialchars($event["event_time"]); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Venue</label>
                    <input type="text" name="venue" class="form-control"
                           value="<?php echo htmlspecialchars($event["venue"]); ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Capacity</label>
                    <input type="number" name="capacity" class="form-control"
                           min="1"
                           value="<?php echo (int)$event["capacity"]; ?>"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Event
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
