<?php
// attendance_day.php
include 'db.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Attendance — Day Details</title>
  <link rel="stylesheet" href="css/style.css">
  <style> .container { max-width:900px; margin:22px auto; padding:0 16px; } </style>
</head>
<body>
  <div class="container">
    <header style="display:flex;justify-content:space-between;align-items:center;">
      <h1>📖 Day Details</h1>
      <div>
        <a href="attendance_log.php" class="button secondary">← Back to Calendar</a>
        <a href="index.php" class="button">Back to Book</a>
      </div>
    </header>

    <section class="card">
      <?php
      if (!isset($_GET['date']) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'])) {
        echo "<p class='empty'>No valid date provided.</p>";
      } else {
        $date = $_GET['date'];

        echo "<h2>" . date("d M Y", strtotime($date)) . "</h2>";

        // Attendance list for that day
        $stmt = $conn->prepare("
          SELECT p.name, p.role, COALESCE(a.status, 'Not Marked') AS status
          FROM people p
          LEFT JOIN attendance a ON a.person_id = p.id AND a.date = ?
          ORDER BY p.role DESC, p.name ASC
        ");
        $stmt->bind_param("s", $date);
        $stmt->execute();
        $res = $stmt->get_result();

        echo "<h3>Attendance</h3>";
        echo "<table><tr><th>Name</th><th>Role</th><th>Status</th></tr>";
        while ($r = $res->fetch_assoc()) {
          echo "<tr><td>" . htmlspecialchars($r['name']) . "</td>
                    <td>" . htmlspecialchars($r['role']) . "</td>
                    <td>" . htmlspecialchars($r['status']) . "</td></tr>";
        }
        echo "</table>";
        $stmt->close();

        // Meetings for that date
        $stmt2 = $conn->prepare("SELECT date, day, agenda, minutes FROM meetings WHERE date = ? ORDER BY id ASC");
        $stmt2->bind_param("s", $date);
        $stmt2->execute();
        $mres = $stmt2->get_result();

        echo "<h3 style='margin-top:12px;'>Meetings</h3>";
        if ($mres->num_rows > 0) {
          while ($m = $mres->fetch_assoc()) {
            echo "<div class='card' style='margin-top:8px; padding:12px;'>";
            echo "<strong>Agenda:</strong> " . nl2br(htmlspecialchars($m['agenda'])) . "<br>";
            echo "<strong>Minutes:</strong> <div style='margin-top:6px;'>" . nl2br(htmlspecialchars($m['minutes'])) . "</div>";
            echo "</div>";
          }
        } else {
          echo "<p class='empty'>No meetings recorded on this date.</p>";
        }
        $stmt2->close();
      }
      ?>
    </section>
  </div>
</body>
</html>
