<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index1.html");
    exit();
}

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "db";

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user details
$user = $_SESSION['username'];
$sql = "SELECT username, firstname, lastname, email FROM signup WHERE username = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();
    $userData = $result->fetch_assoc();
    $stmt->close();
} else {
    die("Query preparation failed: " . $conn->error);
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PetPicks - My Account</title>
    <link rel="icon" href="img/Pet.png">
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
</head>
    
<style>
    @import url('https://fonts.googleapis.com/css?family=Spartan:wght@100;200;300;400;500;600;700;800;900&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Spartan', sans-serif;
    }

    body {
        background: url('img/banner2.webp') no-repeat center center/cover;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background-size: cover;
    }

    .account-box {
        width: 600px;
        background: transparent;
        border: 2px solid rgba(255,255,255, .2);
        backdrop-filter: blur(20px);
        box-shadow: 0 0 10px rgba(0,0,0, .2);
        color: #fff;
        border-radius: 10px;
        padding: 30px 40px;
    }

    h2 {
        text-align: center;
        margin-bottom: 30px;
        color: black;
        font-size: 30px;
    }

    .form-group {
        margin-bottom: 20px;
        display: flex;
        flex-direction: column;
    }

    label {
        font-weight: bold;
        color: black;
        font-size: 16px;
        margin-bottom: 8px; /* Space between label and input */
    }

    input {
        width: 100%;
        padding: 12px;
        border: 1px solid rgba(5, 5, 5, 0.5);
        border-radius: 8px;
        font-size: 16px;
        background: rgba(255, 255, 255, 0.2);
        color: black;
        outline: none;
    }

    input::placeholder {
        color: rgba(255, 255, 255, 0.7);
    }

    .save-btn {
        width: 100%;
        padding: 12px;
        background: #088178;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 20px;
        text-align: center;
    }

    .save-btn:hover {
        background: #066b63;
    }
</style>

<body>
    <div class="account-box">
        <h2>My Account</h2>
        <form>
            <div class="form-group">
                <label>Username</label>
                <input type="text" value="<?php echo htmlspecialchars($userData['username'] ?? ''); ?>" disabled>
            </div>
            <div class="form-group">
                <label>First Name</label>
                <input type="text" value="<?php echo htmlspecialchars($userData['firstname'] ?? ''); ?>" disabled>
            </div>
            <div class="form-group">
                <label>Last Name</label>
                <input type="text" value="<?php echo htmlspecialchars($userData['lastname'] ?? ''); ?>" disabled>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" value="<?php echo htmlspecialchars($userData['email'] ?? ''); ?>" disabled>
            </div>
            <div class="form-group">
                <label>Birthday</label>
                <input type="date" name="birthday">
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" placeholder="Enter your phone number">
            </div>
            <button type="submit" class="save-btn">Save</button>
        </form>
    </div>
</body>
</html>

<?php
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index1.html");
    exit();
}
?>
