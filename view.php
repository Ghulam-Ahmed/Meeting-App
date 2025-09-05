<?php
include 'db.php';
if (!isset($_SESSION['checked_in']) || $_SESSION['checked_in'] !== true) {
    header("Location: attendance.php");
    exit;
}
?>

<?php
include 'db.php';
include 'header.php';

if (!isset($_GET['id'])) die("Meeting not found.");
$meeting_id = intval($_GET['id']);

$meeting = $conn->query("SELECT * FROM meetings WHERE id=$meeting_id")->fetch_assoc();
?>

<div class="card">
  <h2>Meeting Details</h2>
  <p><strong>Date:</strong> <?= $meeting['date'] ?></p>
  <p><strong>Day:</strong> <?= $meeting['day'] ?></p>
  <p><strong>Agenda:</strong><br><?= nl2br($meeting['agenda']) ?></p>
  <p><strong>Minutes:</strong><br><?= nl2br($meeting['minutes']) ?></p>
</div>

<div class="card">
  <h2>Attendance</h2>
  <form method="POST" action="attendance.php">
    <input type="hidden" name="meeting_id" value="<?= $meeting_id ?>">
    <table>
      <tr><th>Name</th><th>Status</th></tr>
      <?php
      $people = $conn->query("SELECT * FROM people ORDER BY name ASC");
      while($p = $people->fetch_assoc()) {
          $att = $conn->query("SELECT status FROM attendance WHERE meeting_id=$meeting_id AND person_id={$p['id']}")->fetch_assoc();
          $status = $att['status'] ?? 'Absent';
          echo "<tr>
                  <td>{$p['name']}</td>
                  <td>
                    <select name='attendance[{$p['id']}]'>
                      <option value='Present'".($status=='Present'?' selected':'').">Present</option>
                      <option value='Absent'".($status=='Absent'?' selected':'').">Absent</option>
                    </select>
                  </td>
                </tr>";
      }
      ?>
    </table>
    <div class="actions">
      <button type="submit" class="button">Save Attendance</button>
    </div>
  </form>
</div>

<?php include 'footer.php'; ?>
