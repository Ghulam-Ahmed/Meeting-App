<?php
include 'db.php';

// Handle form submission (bulk save)
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['attendance'])) {
    $today = date("Y-m-d");

    foreach ($_POST['attendance'] as $person_id => $status) {
        $stmt = $conn->prepare("
            INSERT INTO attendance (person_id, date, status) 
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE status = VALUES(status)
        ");
        $stmt->bind_param("iss", $person_id, $today, $status);
        $stmt->execute();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Attendance</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      background: #f4f6f9;
      font-family: Arial, sans-serif;
      padding: 20px;
    }

    .card {
      background: #fff;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    h3 {
      margin-bottom: 15px;
      color: #333;
    }

    .attendance-table {
      width: 100%;
      border-collapse: collapse;
    }

    .attendance-table th, .attendance-table td {
      padding: 10px;
      border: 1px solid #ddd;
      text-align: left;
    }

    .attendance-table th {
      background: #4a63f5;
      color: white;
    }

    .button {
      background: #4a63f5;
      color: white;
      border: none;
      padding: 8px 16px;
      cursor: pointer;
      border-radius: 4px;
    }

    .button:hover {
      background: #3744c7;
    }

    .mark-all {
      margin-bottom: 10px;
    }

    .actions {
      margin-top: 15px;
    }
  </style>
  <script>
    // JS function to mark all as Present
    function markAllPresent() {
      document.querySelectorAll("select.status-select").forEach(sel => {
        sel.value = "Present";
      });
    }
  </script>
</head>
<body>

<div class="card">
  <h3>Mark Attendance</h3>
  <form method="POST">
    <button type="button" class="button mark-all" onclick="markAllPresent()">Mark All Present</button>
    <table class="attendance-table">
      <tr><th>Name</th><th>Role</th><th>Status</th></tr>
      <?php
      $people = $conn->query("SELECT * FROM people ORDER BY name ASC");
      while ($p = $people->fetch_assoc()) {
          echo "<tr>
                  <td>{$p['name']}</td>
                  <td>{$p['role']}</td>
                  <td>
                    <select name='attendance[{$p['id']}]' class='status-select'>
                      <option value='Present'>Present</option>
                      <option value='Absent'>Absent</option>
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

</body>
</html>
