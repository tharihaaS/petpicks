<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
$firstname = $lastname = $username = $email = $password = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = isset($_POST['firstname']) ? trim($_POST['firstname']) : "";
    $lastname = isset($_POST['lastname']) ? trim($_POST['lastname']) : "";
    $username = isset($_POST['username']) ? trim($_POST['username']) : ""; // Fix
    $email = isset($_POST['email']) ? trim($_POST['email']) : "";
    $password = isset($_POST['password']) ? trim($_POST['password']) : "";
    $confirm_password = isset($_POST['confirm_password']) ? trim($_POST['confirm_password']) : "";

    // Validate input
    if (empty($firstname) || empty($lastname) || empty($username) || empty($email) || empty($password)) { // Fix
        $message = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $message = "Passwords do not match!";
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare and execute SQL statement
        $stmt = $conn->prepare("INSERT INTO signup (firstname, lastname, username, email, password) VALUES (?, ?, ?, ?, ?)"); // Fix
        $stmt->bind_param("sssss", $firstname, $lastname, $username, $email, $hashed_password); // Fix

        if ($stmt->execute()) {
            $message = "Registration successful!";
            // Redirect to the login page
            header("Location: login.php");
            exit(); // Always call exit() after header redirection to stop further execution
        } else {
            $message = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$conn->close();
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPicks</title>
    <link rel="icon" href="img/Pet.png">
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"/>

<style>
    body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    background: url('img/login background.webp') no-repeat;
    background-size: cover;
    color: #fff;
}

.name-row {
    display: flex;
    justify-content: space-between; /* Space between the fields */
    gap: 10px; /* Add spacing between the two inputs */
    margin-bottom: 20px; /* Spacing below the row */
}

.name-row .input-field {
    flex: 1; /* Makes the fields equal and dynamic in size */
    max-width: 48%; /* Optional: Ensures fields fit on one line */
}

.form-box {
    width: 800px;
    background: transparent;
    border: 2px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(20px);
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    color: #ffffff;
    border-radius: 10px;
    padding: 30px 40px;
}

.form-box header {
    font-size: 36px;
    margin-bottom: 20px;
    color: #000000;
    text-align: center;
}

span {
    display: block;
    margin-bottom: 20px; /* Add spacing below the 'Have an account?' text */
    color: #000000; /* Ensure the text remains visible on the background */
    font-size: 14px;
}

.form-box span a {
    color: #088178;
    text-decoration: underline;
    cursor: pointer;
    margin-bottom: 20px;
}

.input-field {
    width: 100%; /* For single-row fields */
    background: transparent;
    border: 2px solid gray;
    border-radius: 40px;
    padding: 20px 45px 20px 20px;
    margin-bottom: 20px;
    color: #000000;
    font-size: 16px;
    box-sizing: border-box; /* Ensure padding doesn’t affect width */
}

.name-row .input-field {
    width: calc(50% - 10px); /* Two fields with gap factored in */
}


.input-field::placeholder {
    color: #000000;
}

.submit {
    background: #088178;
    border: none;
    color: #000000;
    padding: 12px;
    width: 100%;
    border-radius: 25px;
    font-size: 16px;
    cursor: pointer;
}

.submit:hover {
    background: rgba(255, 255, 255, 0.9);
    box-shadow: 0px 3px 5px rgba(0, 0, 0, 0.2);
}

.remember-forget {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
    margin-bottom: 20px;
    color: #000000;
}

.remember-forget a {
    color: #000000;
    text-decoration: none;
}

.remember-forget a:hover {
    text-decoration: underline;
}

</style>
<body>

    <div class="form-box">
        <header>Sign Up</header>
        <span>Have an account? <a href="login.php">Login</a></span>
        <!-- Display success/error message -->
        <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>

        <form method="POST" action="">
            <div class="name-row">
                <input type=text name="firstname" class="input-field" placeholder="Firstname">
                <input type=text name="lastname" class="input-field" placeholder="Lastname">
            </div>
            <input type=username name="username" class="input-field" placeholder="Username">
            <input type=email name="email" class="input-field" placeholder="Email">
            <input type=password name="password" class="input-field" placeholder="Password">
            <input type=password name="confirm_password" class="input-field" placeholder="Confirm Password">
            
            <div class="remember-forget">
                <label><input type="checkbox"> Remember Me</label>
                <a href="Terms&condition.html">Terms & Conditions</a>
            </div>
            <button type="submit" class="submit">Register</button>
        </form>
    </div>
    
    
</body>
    