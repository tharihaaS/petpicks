<?php 
session_start();
$connect = mysqli_connect("localhost", "root", "", "tset");

if (!$connect) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['add_product'])) {
    // Sanitize input data
    $name  = mysqli_real_escape_string($connect, $_POST['p_name']);
    $price = mysqli_real_escape_string($connect, $_POST['p_price']);
    
    $p_image           = $_FILES['p_image']['name'];
    $p_image_temp_name = $_FILES['p_image']['tmp_name'];
    $p_image_folder    = 'img/' . $p_image;

    $query = "INSERT INTO tbl_product (`name`, `price`, `image`) VALUES ('$name', '$price', '$p_image')";
    $insert_query = mysqli_query($connect, $query);

    if ($insert_query) {
        move_uploaded_file($p_image_temp_name, $p_image_folder);
        header('Location: category2.php');
        exit();
    } else {
        $error_message = 'Product was not added successfully.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PetPicks - Add New Product</title>
  <link rel="icon" href="img/Pet.png" type="image/png">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css?family=Spartan:wght@100;200;300;400;500; 600;700; 800;900&display=swap'); 
    /* Reset some basic elements */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Spartan', sans-serif;
    }

    body {
      font-family: 'Spartan', sans-serif;
      background: url('img/login background.webp') no-repeat center center/cover;
   
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      display: flex;
      min-height: 100vh;
    }

    .form-container {
        max-width: 600px;
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(20px);
    margin: 50px auto;
    padding: 30px 40px;
    color: #fff;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    }

    .form-container h3 {
      text-align: center;
      margin-bottom: 1.5rem;
      color: #333;
      font-size: 1.5rem;
    }

    .form-container input[type="text"],
    .form-container input[type="number"],
    .form-container input[type="file"] {
      width: 100%;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #ddd;
      border-radius: 4px;
      font-size: 1rem;
    }

    .form-container input[type="submit"] {
      width: 100%;
      padding: 0.75rem;
      border: none;
      border-radius: 4px;
      background:  #00a99d;;
      color: #fff;
      font-size: 1rem;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.3s ease;
    }


    .error-message {
      background: #ffdddd;
      color: #a94442;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border: 1px solid #a94442;
      border-radius: 4px;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <?php 
      if (isset($error_message)) {
          echo '<div class="error-message">' . $error_message . '</div>';
      }
    ?>
    <form method="post" enctype="multipart/form-data">
      <h3>Add New Product</h3>
      <input type="text" name="p_name" placeholder="Enter product name" required>
      <input type="number" name="p_price" min="0" placeholder="Enter product price" required>
      <input type="file" name="p_image" accept="image/png, image/jpg, image/jpeg" required>
      <input type="submit" name="add_product" value="Add Product">
    </form>
  </div>
</body>
</html>
