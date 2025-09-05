<?php
// File: meetings-app/delete_meeting.php
include 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // Why: Use prepared to avoid injection; ON DELETE CASCADE handles attendance rows.
    $stmt = $conn->prepare("DELETE FROM meetings WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
header("Location: meetings.php");
exit;
