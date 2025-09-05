<?php
// File: meetings-app/delete_person.php
include 'db.php';

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    // Why: ON DELETE CASCADE will remove attendance for this person.
    $stmt = $conn->prepare("DELETE FROM people WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}
header("Location: people.php");
exit;
