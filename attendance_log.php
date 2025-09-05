<?php
// attendance_log.php
include 'db.php';               // make sure this sets up $conn and session_start()
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Attendance Calendar</title>

  <!-- IMPORTANT: path to your stylesheet (css/style.css in project root) -->
  <link rel="stylesheet" href="css/style.css">
  <style>
    /* Minor page-level tweaks so calendar looks good even if CSS is slightly different */
    .container { max-width:1100px; margin:24px auto; padding:0 16px; }
    h1 { margin-bottom:12px; }
    .controls { display:flex; gap:8px; align-items:center; margin-bottom:12px; }
  </style>
</head>
<body>
  <div class="container">
    <header style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
      <h1>📅 Attendance Calendar</h1>
      <div>
        <a href="index.php" class="button secondary">← Back to Book</a>
        <a href="attendance.php" class="button">Mark Attendance</a>
      </div>
    </header>

    <section class="card">
      <form method="GET" class="controls" style="align-items:center;">
        <label for="month">Select month:</label>
        <input id="month" type="month" name="month" value="<?php echo htmlspecialchars($_GET['month'] ?? date('Y-m')); ?>">
        <button type="submit" class="button">View</button>
      </form>

      <?php
      // Determine month range
      $month = $_GET['month'] ?? date('Y-m');
      // sanitize expected format YYYY-MM
      if (!preg_match('/^\d{4}-\d{2}$/', $month)) $month = date('Y-m');
      $start = $month . "-01";
      $end = date("Y-m-t", strtotime($start)); // last day of month

      echo "<h3 style='margin-top:8px;'>" . date("F Y", strtotime($start)) . "</h3>";

      // get distinct attendance dates in the month
      $sql = "SELECT DISTINCT date FROM attendance WHERE date BETWEEN ? AND ? ORDER BY date ASC";
      $stmt = $conn->prepare($sql);
      if (!$stmt) {
        echo "<p class='error'>DB error: " . htmlspecialchars($conn->error) . "</p>";
      } else {
        $stmt->bind_param("ss", $start, $end);
        $stmt->execute();
        $res = $stmt->get_result();
        $attendanceDays = [];
        while ($r = $res->fetch_assoc()) {
          $attendanceDays[$r['date']] = true;
        }
        $stmt->close();

        // Build calendar grid (Mon-Sun)
        $firstDayIndex = date("N", strtotime($start)); // 1 (Mon) .. 7 (Sun)
        $daysInMonth = date("t", strtotime($start));

        echo "<div class='calendar' role='grid' aria-label='Attendance calendar'>";

        // weekday headers
        $weekdays = ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"];
        foreach ($weekdays as $wd) {
          echo "<div class='calendar-header'>{$wd}</div>";
        }

        // leading empty cells
        for ($i=1; $i < $firstDayIndex; $i++) {
          echo "<div class='calendar-cell empty'></div>";
        }

        // days
        for ($d=1; $d <= $daysInMonth; $d++) {
          $dateStr = $month . "-" . str_pad($d, 2, "0", STR_PAD_LEFT);
          $has = isset($attendanceDays[$dateStr]);
          $cellClass = "calendar-cell" . ($has ? " active" : "");
          echo "<div class='{$cellClass}'>";
            if ($has) {
              // clickable to day view
              echo "<a href='attendance_day.php?date=" . urlencode($dateStr) . "'>{$d}</a>";
              // optionally show a small dot indicator
              echo "<div style='position:absolute;right:6px;bottom:6px;width:8px;height:8px;border-radius:50%;background:#6c63ff;'></div>";
            } else {
              echo "{$d}";
            }
          echo "</div>";
        }

        echo "</div>"; // calendar
      }
      ?>
    </section>
  </div>
</body>
</html>
