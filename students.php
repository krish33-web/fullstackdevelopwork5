<?php
include 'header.php';

echo "<h2>Student List</h2>";

if (file_exists("students.txt")) {
    $lines = file("students.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        // Guard against malformed lines
        $parts = explode("|", $line);
        if (count($parts) !== 3) {
            echo "<p style='color:#b00;'>Skipped malformed record: " . htmlspecialchars($line) . "</p>";
            continue;
        }

        list($name, $email, $skills) = $parts;

        // Clean values
        $name = trim($name);
        $email = trim($email);

        // Skills to array (trim each)
        $skillsArray = array_filter(array_map('trim', explode(",", $skills)), fn($s) => $s !== "");

        echo "<p>
                <strong>Name:</strong> " . htmlspecialchars($name) . "<br>
                <strong>Email:</strong> " . htmlspecialchars($email) . "<br>
                <strong>Skills:</strong> " . htmlspecialchars(implode(", ", $skillsArray)) . "
              </p>";
    }
} else {
    echo "<p>No students found.</p>";
}
?>

<?php include 'footer.php'; ?>
