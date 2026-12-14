
<?php
session_start();
include "../config/database.php";

if (!isset($_SESSION["admin_id"]) || $_SESSION["admin_role"] !== "admin") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage-events.php");
    exit();
}

if (!isset($_POST["id"]) || !filter_var($_POST["id"], FILTER_VALIDATE_INT)) {
    die("Invalid event ID.");
}

$id = (int)$_POST["id"];

// Check whether registrations exist
$check = $conn->prepare(
    "SELECT COUNT(*) AS total FROM registrations WHERE event_id = ?"
);

$check->bind_param("i", $id);
$check->execute();

$total = $check->get_result()->fetch_assoc()["total"];
$check->close();

if ($total > 0) {
    die("This event has registrations and cannot be deleted.");
}

// Delete event
$stmt = $conn->prepare("DELETE FROM events WHERE event_id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: manage-events.php");
    exit();
}

$stmt->close();
die("Unable to delete event.");
?>
