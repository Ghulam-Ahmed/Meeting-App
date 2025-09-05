<?php include 'db.php'; ?>
<?php include 'header.php'; ?>
<?php
include 'db.php';
if (!isset($_SESSION['checked_in']) || $_SESSION['checked_in'] !== true) {
    header("Location: attendance.php");
    exit;
}
?>


<div class="card">
  <h2>Add Person</h2>
  <form method="POST" action="add_person.php" class="form-grid">
    <div>
      <label>Name</label>
      <input type="text" name="name" required>
    </div>
    <div>
      <label>Role</label>
      <select name="role" required>
        <option value="Coordinator">Coordinator</option>
        <option value="Member">Member</option>
      </select>
    </div>
    <div class="actions">
      <button type="submit" class="button">Save</button>
    </div>
  </form>
</div>

<div class="card table-wrap">
  <h2>People List</h2>
  <table>
    <tr><th>Name</th><th>Role</th><th>Actions</th></tr>
    <?php
    $result = $conn->query("SELECT * FROM people ORDER BY role DESC, name ASC");
    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $roleLabel = ($row['role'] === 'Coordinator') ? "⭐ Coordinator" : "👤 Member";
            echo "<tr>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . $roleLabel . "</td>
                    <td>
                        <a href='edit_person.php?id={$row['id']}' class='button secondary'>Edit</a>
                        <a href='delete_person.php?id={$row['id']}' class='button danger' onclick='return confirm(\"Delete?\")'>Delete</a>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3' class='empty'>No people added</td></tr>";
    }
    ?>
  </table>
</div>

<?php include 'footer.php'; ?>
