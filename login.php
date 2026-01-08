<?php
session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = isset($_POST['txtUsername']) ? trim($_POST['txtUsername']) : "";
    $password = isset($_POST['txtPassword']) ? trim($_POST['txtPassword']) : "";

    if (empty($username) || empty($password)) {
        $message = "Both fields are required!";
    } else {
        $stmt = $conn->prepare("SELECT id, username, password, firstname FROM signup WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $dbUsername, $dbPassword, $firstname);
            $stmt->fetch();

            if (password_verify($password, $dbPassword)) {
                $_SESSION['username'] = $dbUsername;
                $_SESSION['firstname'] = $firstname; // Store first name in session
                header("Location: logout.php");
                exit();
            } else {
                $message = "Invalid username or password!";
            }
        } else {
            $message = "Invalid username or password!";
        }
        $stmt->close();
    }
}
$conn->close();
?>


<!DOCTYPE html>
<html>
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPicks</title>
    <link rel="icon" href="img/Pet.png">
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>
<style>

body {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    background: url('img/login\ background.webp') no-repeat; 
    background-size: cover;
 
}
.loginpage {
    width: 420px;
    background:transparent ;
    border: 2px solid rgba(255,255,255, .2);
    backdrop-filter: blur(20px);
    box-shadow: 0 0 10px rgba(0,0,0, .2);
    color: #fff;
    border-radius: 10px;
    padding: 30px 40px;
}
.loginpage h1 {
    font-size: 36px;
    text-align: center;
}
.input-box {
    width: 100%;
    height: 50px;
    margin: 30px 0;
    position: relative;
}
.input-box input {
    width: 100%;
    height: 100%;
    background: transparent;
    border: none;
    outline: none;
    border: 2px solid gray;
    border-radius: 40px;
    font-size: 16px;
    color: #000000;
    padding: 20px 45px 20px 20px;
}
.input-box input::placeholder {
    color: #000000;
}
.input-box i {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 20px;
}
.remember-forget {
    display: flex;
    justify-content: space-between;
    font-size: 14.5px;
    margin: -15px 0 15px;
    color: #000000;
}
.remember-forget label input {
    accent-color: #000000;
    margin-right: 3px;
}
.remember-forget a {
    color: #000000;
    text-decoration: none;
}
.remember-forget a:hover {
    text-decoration: underline;
}
.btn {
    width: 100%;
    height: 45px;
    background: #088178;
    border: none;
    outline: none;
    border-radius: 40px;
    box-shadow: 50px rgb(88, 68, 3);
    cursor: pointer;
    font-size: 16px; 
    color: #333;
    font-weight: 600;
}
.register-link {
    font-size: 14.5px;
    text-align: center;
    margin: 20px 0 15px;
    display: flex;
    justify-content: center;
    align-items: center;
}
.register-link p {
    margin-right: 5px;
}
.register-link a {
    color: #088178;
    text-decoration: none;
    font-weight: bold;
}
.register-link a:hover {
    text-decoration: underline; 
}
    </style>
<body>
   <div class="loginpage">
   <?php if (!empty($message)) echo "<p class='message'>$message</p>"; ?>
        <form action="login.php" method="POST">
           <h1>Login</h1>
           <div class="input-box">
               <input type="text" placeholder="Username" name="txtUsername" required>
               <i class='bx bxs-user'></i>
           </div>
           <div class="input-box">
               <input type="password" placeholder="Password" name="txtPassword" required>
               <i class='bx bxs-lock-alt'></i>
           </div>
           <div class="remember-forget">
               <label><input type="checkbox">Remember Me</label>
               <a href="#">Forgot password?</a>
           </div>
           <button type="submit" class="btn">Login</button>
           <div class="register-link">
               <p>Don't have an account?</p>
               <a href="registration.php">Register</a>
           </div>
       </form>
   </div>
</body>
</html>

