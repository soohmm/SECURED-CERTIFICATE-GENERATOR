<?php
// Database config
$host = 'localhost';
$user = 'root';
$pass = '';
$dbname = 'test';
?>
<!DOCTYPE html>
<html>
<head>
    <title>CRYPTO CERT</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="index-container">
        <h1>ENCRYPTED CERTIFICATE GENERATORS</h1>

        <div class="btn-container">
            <p>New user? Sign up here:</p>
            <form action="signup.html" method="get">
                <button type="submit">Sign Up</button>
            </form>
        </div>

        <div class="btn-container">
            <p>Already have an account? Login here:</p>
            <form action="login.html" method="get">
                <button type="submit">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
