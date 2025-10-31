<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "test");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM Student_data";
$result = $conn->query($sql);
$students = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Data</title>
<link rel="stylesheet" href="stud_data.css">
</head>
<body>
<div class="container">
    <h1>📘 Student Records</h1>

    <?php if (!empty($students)) : ?>
    <form action="encr.php" method="POST">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>PRN ID</th>
                        <th>Name</th>
                        <th>Surname</th>
                        <th>SEM1</th>
                        <th>SEM2</th>
                        <th>SEM3</th>
                        <th>SEM4</th>
                        <th>Overall CGPA</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="selected[]" value="<?= $student['Unique_prn_id'] ?>">
                            </td>
                            <td><?= $student['Unique_prn_id'] ?></td>
                            <td><?= $student['Name'] ?></td>
                            <td><?= $student['Surname'] ?></td>
                            <td><?= $student['SEM1_CGPA'] ?></td>
                            <td><?= $student['SEM2_CGPA'] ?></td>
                            <td><?= $student['SEM3_CGPA'] ?></td>
                            <td><?= $student['SEM4_CGPA'] ?></td>
                            <td><?= $student['OVERALL_CGPA'] ?></td>
                            <td class="grade <?= $student['GRADE'] ?>"><?= $student['GRADE'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
<div class="proceed-btn">
    <button type="submit" class="proceed-btn-professional">
        Generate unique code
    </button>
</div>
    </form>
    <?php else: ?>
        <p class="no-data">❌ No student records found</p>
    <?php endif; ?>
</div>
</body>
</html>
