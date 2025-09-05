<?php
// meetings.php (content only)
include 'db.php';
?>

<div class="card table-wrap">
  <h3>Meetings</h3>
  <table>
    <tr><th>Date</th><th>Day</th><th>Agenda</th><th>Minutes</th></tr>
    <?php
    $result = $conn->query("SELECT * FROM meetings ORDER BY date DESC");
    if ($result->num_rows > 0) {
while ($row = $result->fetch_assoc()) {
    $json = json_encode($row);

    // Decode minutes properly
    $minutesArr = json_decode($row['minutes'], true);
    if (is_array($minutesArr)) {
        $minutes = implode(", ", $minutesArr); // inline display
    } else {
        $minutes = htmlspecialchars($row['minutes']);
    }

    echo "<tr onclick='showMeeting($json)' style='cursor:pointer;'>
            <td>{$row['date']}</td>
            <td>{$row['day']}</td>
            <td>{$row['agenda']}</td>
            <td>{$minutes}</td>
          </tr>";

        }
    } else {
        echo "<tr><td colspan='4' class='empty'>No meetings yet</td></tr>";
    }
    ?>
  </table>
</div>

<!-- Modal -->
<div id="meetingModal" class="modal" style="display:none;">
  <div class="modal-content">
    <span class="close" onclick="closeModal()">&times;</span>
    <h3 id="m-date"></h3>
    <p><strong>Day:</strong> <span id="m-day"></span></p>
    <p><strong>Agenda:</strong> <span id="m-agenda"></span></p>
    <p><strong>Minutes:</strong></p>
    <p id="m-minutes"></p>

    <hr>
    <h4>Attendance</h4>
    <p><strong>Present:</strong> <span id="m-present-count"></span></p>
    <ul id="m-present-list"></ul>
    <p><strong>Absent:</strong> <span id="m-absent-count"></span></p>
    <ul id="m-absent-list"></ul>
  </div>
</div>

<style>
.modal {
  position: fixed;
  top: 0; left: 0; width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  display: flex; justify-content: center; align-items: center;
  z-index: 9999;
}
.modal-content {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  max-width: 600px;
  width: 95%;
  box-shadow: 0 4px 12px rgba(0,0,0,0.3);
  max-height: 80vh;
  overflow-y: auto;
}
.close {
  float: right;
  font-size: 22px;
  cursor: pointer;
}
.modal-content ul {
  margin: 5px 0 15px 20px;
  padding: 0;
}
</style>

<script>
function showMeeting(meeting) {
  document.getElementById("meetingModal").style.display = "flex";
  document.getElementById("m-date").textContent = "Meeting on " + meeting.date;
  document.getElementById("m-day").textContent = meeting.day;
  document.getElementById("m-agenda").textContent = meeting.agenda;
  document.getElementById("m-minutes").textContent = meeting.minutes;

  // fetch attendance for that date via AJAX
  fetch("meeting_attendance.php?date=" + meeting.date)
    .then(res => res.json())
    .then(data => {
      document.getElementById("m-present-count").textContent = data.present.length;
      document.getElementById("m-absent-count").textContent = data.absent.length;

      let presentList = document.getElementById("m-present-list");
      let absentList = document.getElementById("m-absent-list");

      presentList.innerHTML = "";
      absentList.innerHTML = "";

      data.present.forEach(p => {
        let li = document.createElement("li");
        li.textContent = p.name + " (" + p.role + ")";
        presentList.appendChild(li);
      });

      data.absent.forEach(p => {
        let li = document.createElement("li");
        li.textContent = p.name + " (" + p.role + ")";
        absentList.appendChild(li);
      });
    });
}
function closeModal() {
  document.getElementById("meetingModal").style.display = "none";
}
</script>
