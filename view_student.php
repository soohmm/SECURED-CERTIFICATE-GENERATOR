<?php
// view_student.php

if (!isset($_GET['code']) || empty($_GET['code'])) {
    echo "<p style='text-align:center; color:red;'>❌ Invalid or missing code.</p>";
    exit;
}

$code = $_GET['code'];

// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "test");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Get the student PRN ID from encr_codes table
$stmt = $conn->prepare("SELECT Unique_prn_id FROM encr_codes WHERE encr_code = ?");
$stmt->bind_param("s", $code);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p style='text-align:center; color:red;'>❌ No student found for this code.</p>";
    exit;
}

$row = $result->fetch_assoc();
$prn_id = $row['Unique_prn_id'];

// Get student data
$stmt2 = $conn->prepare("SELECT * FROM Student_data WHERE Unique_prn_id = ?");
$stmt2->bind_param("i", $prn_id);
$stmt2->execute();
$student_result = $stmt2->get_result();

if ($student_result->num_rows === 0) {
    echo "<p style='text-align:center; color:red;'>❌ Student data not found.</p>";
    exit;
}

$student = $student_result->fetch_assoc();
$conn->close();

// Full URL of current page for copy/email
$current_url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

// Handle send email form
$email_status = "";
if (isset($_POST['send_email'])) {
    $to = $student['Email'];
    $subject = "Digital Marksheet Link";
    $message = "Hello " . $student['Name'] . ",\n\nHere is your digital marksheet link:\n\n" . $current_url . "\n\nRegards,\nYour Institute";
    $headers = "From: no-reply@yourdomain.com";

    if (mail($to, $subject, $message, $headers)) {
        $email_status = "✅ Email sent successfully to " . htmlspecialchars($to);
    } else {
        $email_status = "❌ Failed to send email. Check server email settings.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Details</title>
<link rel="stylesheet" href="stud_data.css">
<style>
.copy-btn, .email-btn {
    padding: 6px 12px;
    background-color: #3498db;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
}
.copy-btn:hover, .email-btn:hover {
    background-color: #2980b9;
}
.link-container {
    margin: 20px 0;
    display: flex;
    align-items: center;
    gap: 10px;
}
.email-btn {
    background-color: #2ecc71;
}
.email-btn:hover {
    background-color: #27ae60;
}
.status-msg {
    margin: 10px 0;
    font-weight: bold;
}
</style>
</head>
<body>
<div class="container">
    <h1>📘 Student Details</h1>

    <div class="link-container">
        <span>Shareable Link:</span>
        <input type="text" readonly value="<?= $current_url ?>" id="studentLink" style="flex:1; padding:5px;">
        <button class="copy-btn" onclick="copyLink()">📋 Copy Link</button>

        <form method="POST" style="display:inline;">
            <button type="submit" name="send_email" class="email-btn">📧 Send Link to Email</button>
        </form>
    </div>

    <?php if ($email_status): ?>
        <p class="status-msg"><?= $email_status ?></p>
    <?php endif; ?>

    <table>
        <tr><th>PRN ID</th><td><?= $student['Unique_prn_id'] ?></td></tr>
        <tr><th>Name</th><td><?= $student['Name'] ?></td></tr>
        <tr><th>Surname</th><td><?= $student['Surname'] ?></td></tr>
        <tr><th>Email</th><td><?= $student['Email'] ?></td></tr>
        <tr><th>SEM1 CGPA</th><td><?= $student['SEM1_CGPA'] ?></td></tr>
        <tr><th>SEM2 CGPA</th><td><?= $student['SEM2_CGPA'] ?></td></tr>
        <tr><th>SEM3 CGPA</th><td><?= $student['SEM3_CGPA'] ?></td></tr>
        <tr><th>SEM4 CGPA</th><td><?= $student['SEM4_CGPA'] ?></td></tr>
        <tr><th>Overall CGPA</th><td><?= $student['OVERALL_CGPA'] ?></td></tr>
        <tr><th>Grade</th><td><?= $student['GRADE'] ?></td></tr>
    </table>
</div>

<script>
function copyLink() {
    const linkInput = document.getElementById("studentLink");
    linkInput.select();
    linkInput.setSelectionRange(0, 99999); // For mobile
    navigator.clipboard.writeText(linkInput.value).then(() => {
        alert("Link copied to clipboard!");
    }).catch(err => {
        console.error("Failed to copy: ", err);
    });
}
</script>
</body>
</html>
