<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $date = $_POST['date'] ?? '';
    $day = $_POST['day'] ?? '';
    $agenda = $_POST['agenda'] ?? '';
    $minutes_raw = $_POST['minutes'] ?? '';

    // Convert minutes text into bullet points (split by newlines)
    $minutes = json_encode(array_filter(array_map('trim', explode("\n", $minutes_raw))));

    if ($date && $agenda) {
        $stmt = $conn->prepare("INSERT INTO meetings (date, day, agenda, minutes) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $date, $day, $agenda, $minutes);
        $stmt->execute();
    }
}
?>

<div class="card">
  <h3>Add Meeting</h3>
  <form method="POST">
    <label>Date</label>
    <input type="date" name="date" required>

    <label>Day</label>
    <input type="text" name="day" required>

    <label>Agenda</label>
    <input type="text" name="agenda" required>

    <label>Minutes (one per line)</label>
    <textarea name="minutes" rows="6" placeholder="Write each point on a new line"></textarea>

    <button type="submit" class="button">Save</button>
  </form>
</div>
