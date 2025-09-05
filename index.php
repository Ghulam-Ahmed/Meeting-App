<?php include 'db.php'; ?>
<?php include 'header.php'; ?>

<div class="book">

  <!-- Navigation -->
  <nav class="book-nav">
    <button onclick="showPage('page-attendance')">📖 Attendance</button>
    <button onclick="showPage('page-meetings')">📖 Meetings</button>
    <button onclick="showPage('page-add')">➕ Add Meeting</button>
    <button onclick="window.location.href='attendance_log.php'" class="log-btn">🗓️ Attendance Log</button>
  </nav>

  <!-- Page 1: Attendance -->
  <section class="page" id="page-attendance">
    <?php include 'attendance.php'; ?> 
  </section>

  <!-- Page 2: Meetings -->
  <section class="page" id="page-meetings" style="display:none;">
    <?php include 'meetings.php'; ?>
  </section>

  <!-- Page 3: Add Meeting -->
  <section class="page" id="page-add" style="display:none;">
    <?php include 'add_meeting.php'; ?>
  </section>

</div>

<?php
// ✅ Extra: Show meetings + attendance for a selected date
if (isset($_GET['date'])) {
    $date = $_GET['date'];
    echo "<div class='card'>";
    echo "<h2>Meetings on " . htmlspecialchars($date) . "</h2>";

    $meetings = $conn->query("SELECT * FROM meetings WHERE date = '$date'");

    if ($meetings->num_rows > 0) {
        while ($m = $meetings->fetch_assoc()) {
            echo "<div class='sub-card'>";
            echo "<h3>" . htmlspecialchars($m['agenda']) . "</h3>";
            echo "<p><strong>Minutes:</strong> " . htmlspecialchars($m['minutes']) . "</p>";

            // Count attendance for this date (day-level, since meeting_id not linked yet)
            $present = 0; $absent = 0;
            $stats = $conn->query("
                SELECT status, COUNT(*) as count 
                FROM attendance 
                WHERE date = '$date'
                GROUP BY status
            ");
            while ($row = $stats->fetch_assoc()) {
                if ($row['status'] === "Present") $present = $row['count'];
                if ($row['status'] === "Absent") $absent = $row['count'];
            }

            echo "<p>✅ Present: $present | ❌ Absent: $absent</p>";
            echo "</div>";
        }
    } else {
        echo "<p>No meetings recorded for this date.</p>";
    }
    echo "</div>";
}
?>

<script>
function showPage(pageId) {
  // Hide all pages
  document.querySelectorAll('.page').forEach(p => p.style.display = 'none');
  // Show the selected page
  document.getElementById(pageId).style.display = 'block';
}
</script>

<?php include 'footer.php'; ?>
