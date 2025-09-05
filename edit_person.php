<?php
include 'db.php';
include 'header.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "Invalid person ID.";
    include 'footer.php';
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE people SET name=?, role=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $role, $id);

    if ($stmt->execute()) {
        header("Location: people.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}

$result = $conn->query("SELECT * FROM people WHERE id=$id");
$person = $result->fetch_assoc();
?>

<h2>Edit Person</h2>
<form method="post" action="">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo htmlspecialchars($person['name']); ?>" required><br><br>

    <label>Role:</label>
    <select name="role" required>
        <option value="Coordinator" <?php if ($person['role'] === 'Coordinator') echo 'selected'; ?>>Coordinator</option>
        <option value="Member" <?php if ($person['role'] === 'Member') echo 'selected'; ?>>Member</option>
    </select><br><br>

    <button type="submit">Update</button>
</form>

<?php include 'footer.php'; ?>
