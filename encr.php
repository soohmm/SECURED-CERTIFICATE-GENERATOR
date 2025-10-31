<?php
if (!isset($_POST['selected']) || empty($_POST['selected'])) {
    echo "<p style='text-align:center; color:red; margin-top:30px;'>❌ No students selected. <a href='stud_data.php'>Go back</a></p>";
    exit;
}

$selected_ids = $_POST['selected'];

// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "test");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch selected students
$ids = implode(',', array_map('intval', $selected_ids));
$sql = "SELECT * FROM Student_data WHERE Unique_prn_id IN ($ids)";
$result = $conn->query($sql);

$students = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

// Function to generate a random unique code
function generateUniqueCode($length = 12) {
    return bin2hex(random_bytes($length)); // 24-char hex code
}

$students_with_code = [];

// Insert codes into encr_codes table only if not already present
foreach ($students as $student) {
    $prn = intval($student['Unique_prn_id']);

    // Check if a code already exists for this student
    $check_stmt = $conn->prepare("SELECT encr_code FROM encr_codes WHERE Unique_prn_id = ?");
    $check_stmt->bind_param("i", $prn);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        // Use existing code
        $row = $check_result->fetch_assoc();
        $student['encr_code'] = $row['encr_code'];
    } else {
        // Generate new code and insert
        $code = generateUniqueCode(8); // 16-char hex
        $insert_stmt = $conn->prepare("INSERT INTO encr_codes (Unique_prn_id, encr_code) VALUES (?, ?)");
        $insert_stmt->bind_param("is", $prn, $code);
        $insert_stmt->execute();
        $student['encr_code'] = $code;
    }

    $students_with_code[] = $student;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Selected Student Data</title>
<link rel="stylesheet" href="stud_data.css">
</head>
<body>
<div class="container">
    <h1>📘Unique Code Generated</h1>

    <?php if (!empty($students_with_code)) : ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>PRN ID</th>
                        <th>Name</th>
                        <th>Surname</th>
                        <th>SEM1</th>
                        <th>SEM2</th>
                        <th>SEM3</th>
                        <th>SEM4</th>
                        <th>Overall CGPA</th>
                        <th>Grade</th>
                        <th>Unique Code</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students_with_code as $student): ?>
                        <tr>
                            <td><?= $student['Unique_prn_id'] ?></td>
                            <td><?= $student['Name'] ?></td>
                            <td><?= $student['Surname'] ?></td>
                            <td><?= $student['SEM1_CGPA'] ?></td>
                            <td><?= $student['SEM2_CGPA'] ?></td>
                            <td><?= $student['SEM3_CGPA'] ?></td>
                            <td><?= $student['SEM4_CGPA'] ?></td>
                            <td><?= $student['OVERALL_CGPA'] ?></td>
                            <td class="grade <?= $student['GRADE'] ?>"><?= $student['GRADE'] ?></td>
                         <td style="display:flex; align-items:center; gap:8px;">
                        <a href="view_student.php?code=<?= $student['encr_code'] ?>" target="_blank" class="unique-code-link"><?= $student['encr_code'] ?></a>
                        <button class="copy-btn" onclick="copyLink('<?= $student['encr_code'] ?>')">📋</button>
                        </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="proceed-btn">
            <a href="stud_data.php">
                <button type="button" class="back-btn">Back to Student List</button>
            </a>
        </div>
    <?php else: ?>
        <p class="no-data" style="text-align:center; color:red; margin-top:20px;">❌ No records found.</p>
    <?php endif; ?>
</div>
<script>
function copyLink(code) {
    const url = `${window.location.origin}/view_student.php?code=${code}`;
    navigator.clipboard.writeText(url).then(() => {
        alert('Link copied to clipboard: ' + url);
    }).catch(err => {
        console.error('Failed to copy: ', err);
    });
}
</script>

</body>
</html>
