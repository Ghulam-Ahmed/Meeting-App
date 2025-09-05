<?php
// meeting_attendance.php
include 'db.php';

$date = $_GET['date'] ?? null;
$response = ["present" => [], "absent" => []];

if ($date) {
    // Fetch all people with attendance on that date
    $sql = "
      SELECT p.name, p.role, a.status
      FROM people p
      LEFT JOIN attendance a 
      ON p.id = a.person_id AND a.date = ?
      ORDER BY p.name ASC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $date);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        if ($row['status'] === "Present") {
            $response["present"][] = $row;
        } elseif ($row['status'] === "Absent") {
            $response["absent"][] = $row;
        }
    }
}

header("Content-Type: application/json");
echo json_encode($response);
