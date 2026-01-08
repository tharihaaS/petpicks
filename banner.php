<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #00c6ff, #0072ff);
            color: white;
            font-family: inherit; /* Uses your website's default font */
            margin: 0;
            text-align: center;
        }

        .banner {
            background: rgb(255, 255, 255);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            animation: fadeIn 1.5s ease-in-out;
        }

        h1 {
            font-size: 40px;
            margin-bottom: 10px;
            font-weight: bold;
            text-transform: capitalize;
            animation: slideIn 1.2s ease-in-out;
        }

        p {
            font-size: 18px;
            margin-top: 10px;
            opacity: 0.9;
            animation: fadeInText 2s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes slideIn {
            from {
                transform: translateY(-20px);
            }
            to {
                transform: translateY(0);
            }
        }

        @keyframes fadeInText {
            from {
                opacity: 0;
            }
            to {
                opacity: 0.9;
            }
        }
    </style>
    <script>
        setTimeout(function() {
            window.location.href = "index1.html";
        }, 3000); // Redirect after 3 seconds
    </script>
</head>
<body>
    <div class="banner">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['firstname']); ?>!</h1>
        
    </div>
</body>
</html>
