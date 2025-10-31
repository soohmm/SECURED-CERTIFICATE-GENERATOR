<?php
// Connect to MySQL
$conn = new mysqli("localhost", "root", "", "test");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get submitted data
$email = $_POST['email'];
$password = $_POST['password'];

// Check if user exists
$sql = "SELECT * FROM signup WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if one user found
if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // Verify the password
 if (password_verify($password, $user['password'])) {
    echo "<div style='
            background: #e9f9ef;
            border: 2px solid #28a745;
            color: #155724;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            font-family: Arial, sans-serif;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 30px auto;
            width: 400px;'>
            <h2 style='margin-bottom: 15px;'>✅ Login successful!</h2>
            <p>Welcome, <strong>" . htmlspecialchars($user['fullname']) . "</strong></p>
            <form action='stud_data.php' method='get'>
                <button type='submit' style='
                    padding: 10px 20px;
                    background: linear-gradient(135deg, #28a745, #218838);
                    color: white;
                    border: none;
                    border-radius: 8px;
                    cursor: pointer;
                    font-size: 16px;
                    font-weight: bold;
                    margin-top: 15px;
                    transition: 0.3s;'
                    onmouseover=\"this.style.background='linear-gradient(135deg, #218838, #28a745)'\"
                    onmouseout=\"this.style.background='linear-gradient(135deg, #28a745, #218838)'\">
                    Student Data
                </button>
            </form>
          </div>";
} else {
    echo "<div style='
            background: #fceaea;
            border: 2px solid #dc3545;
            color: #721c24;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            font-family: Arial, sans-serif;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin: 30px auto;
            width: 400px;'>
            <h3 style='margin-bottom: 15px;'>❌ Incorrect password</h3>
            <form action='login.html' method='get'>
                <button type='submit' style='
                    padding: 10px 20px;
                    background: linear-gradient(135deg, #dc3545, #c82333);
                    color: white;
                    border: none;
                    border-radius: 8px;
                    cursor: pointer;
                    font-size: 16px;
                    font-weight: bold;
                    transition: 0.3s;'
                    onmouseover=\"this.style.background='linear-gradient(135deg, #c82333, #dc3545)'\"
                    onmouseout=\"this.style.background='linear-gradient(135deg, #dc3545, #c82333)'\">
                    Try Again
                </button>
            </form>
          </div>";
}
}

$stmt->close();
$conn->close();
?>
