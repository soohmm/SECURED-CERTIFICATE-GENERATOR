<?php
// Connect to DB
$conn = new mysqli("localhost", "root", "", "test");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = $_POST['password'];

// 1. Check if email is in allowed list
$checkAuth = $conn->prepare("SELECT * FROM allowed_users WHERE email = ?");
$checkAuth->bind_param("s", $email);
$checkAuth->execute();
$resultAuth = $checkAuth->get_result();

if ($resultAuth->num_rows === 0) {
    // Email not authorized
    echo "
    <html>
    <head>
        <link rel='stylesheet' type='text/css' href='signup.css'>
    </head>
    <body>
        <div class='signup-container'>
            <h2 style='color:red;'>This email is not authorized to sign up.</h2>
            <a href='signup.html' 
               style='display:inline-block; margin-top:15px; padding:10px 20px; 
                      background:#2575fc; color:white; text-decoration:none; 
                      border-radius:8px; transition:0.3s;'>
                Go Back
            </a>
        </div>
    </body>
    </html>
    ";
    exit();
}


// 2. Check if already signed up
$checkUser = $conn->prepare("SELECT * FROM signup WHERE email = ?");
$checkUser->bind_param("s", $email);
$checkUser->execute();
$res = $checkUser->get_result();

if ($res->num_rows > 0) {
    echo "
    <html>
    <head>
        <link rel='stylesheet' type='text/css' href='signup.css'>
    </head>
    <body>
        <div class='signup-container'>
            <h2 style='color:red;'>You already have an account.</h2>
            <p>Please login using your credentials.</p>
            <a href='login.html' 
               style='display:inline-block; margin-top:15px; padding:10px 20px; 
                      background:#2575fc; color:white; text-decoration:none; 
                      border-radius:8px; transition:0.3s;'>
                Go to Login
            </a>
        </div>
    </body>
    </html>
    ";
    exit();
}


// 3. Hash the password securely
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 4. Insert new user into signup table
$sql = "INSERT INTO signup (fullname, email, password) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $fullname, $email, $hashed_password);

if ($stmt->execute()) {
    echo "
    <html>
    <head>
        <link rel='stylesheet' type='text/css' href='signup.css'>
    </head>
    <body>
        <div class='signup-container'>
            <h2 style='color:green;'>Signup successful!</h2>
            <p>Your account has been created successfully.</p>
            <a href='login.html' 
               style='display:inline-block; margin-top:15px; padding:10px 20px; 
                      background:#2575fc; color:white; text-decoration:none; 
                      border-radius:8px; transition:0.3s;'>
                Go to Login
            </a>
        </div>
    </body>
    </html>
    ";
} else {
    // Optional: display DB error in the same style
    echo "
    <html>
    <head>
        <link rel='stylesheet' type='text/css' href='signup.css'>
    </head>
    <body>
        <div class='signup-container'>
            <h2 style='color:red;'>Error: " . $stmt->error . "</h2>
            <a href='signup.html' 
               style='display:inline-block; margin-top:15px; padding:10px 20px; 
                      background:#2575fc; color:white; text-decoration:none; 
                      border-radius:8px; transition:0.3s;'>
                Go Back
            </a>
        </div>
    </body>
    </html>
    ";
}


$stmt->close();
$conn->close();
?>
