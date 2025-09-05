<?php
include 'db.php';
include 'header.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO people (name, role) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $role);

    if ($stmt->execute()) {
        header("Location: people.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<h2>Add Person</h2>
<form method="post" action="">
    <label>Name:</label>
    <input type="text" name="name" required><br><br>

    <label>Role:</label>
    <select name="role" required>
        <option value="Coordinator">Coordinator</option>
        <option value="Member">Member</option>
    </select><br><br>

    <button type="submit">Save</button>
</form>

<?php include 'footer.php'; ?>
