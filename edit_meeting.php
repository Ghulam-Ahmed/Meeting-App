<?php
include 'db.php';
if (!isset($_SESSION['checked_in']) || $_SESSION['checked_in'] !== true) {
    header("Location: attendance.php");
    exit;
}


// File: meetings-app/edit_meeting.php
include 'db.php';
include 'header.php';

$id = intval($_GET['id'] ?? 0);
if ($id <= 0) { die("Invalid meeting id."); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'] ?? '';
    $day = $_POST['day'] ?? '';
    $agenda = $_POST['agenda'] ?? '';
    $minutes = $_POST['minutes'] ?? '';

    $stmt = $conn->prepare("UPDATE meetings SET date=?, day=?, agenda=?, minutes=? WHERE id=?");
    if (!$stmt) { die("Prepare failed: ".$conn->error); }
    $stmt->bind_param("ssssi", $date, $day, $agenda, $minutes, $id);
    $stmt->execute();
    header("Location: meetings.php");
    exit;
}

// Load current
$stmt = $conn->prepare("SELECT id, date, day, agenda, minutes FROM meetings WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) { die("Meeting not found."); }
$m = $res->fetch_assoc();
?>
<div class="card">
  <h2>Edit Meeting</h2>
  <form method="POST" class="form-grid">
    <div>
      <label>Date</label>
      <input type="date" name="date" value="<?= htmlspecialchars($m['date']) ?>" required>
    </div>
    <div>
      <label>Day</label>
      <input type="text" name="day" value="<?= htmlspecialchars($m['day']) ?>" required>
    </div>
    <div class="full">
      <label>Agenda</label>
      <textarea name="agenda" required><?= htmlspecialchars($m['agenda']) ?></textarea>
    </div>
    <div class="full">
      <label>Minutes</label>
      <textarea name="minutes" required><?= htmlspecialchars($m['minutes']) ?></textarea>
    </div>
    <div class="actions">
      <button type="submit" class="button">Update</button>
      <a href="meetings.php" class="button secondary">Cancel</a>
    </div>
  </form>
</div>
<?php include 'footer.php'; ?>
<script src="js/main.js"></script>
