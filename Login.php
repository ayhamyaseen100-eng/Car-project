<?php
global $conn;
require_once 'db.php';
$email = isset($_POST['email']) ? pg_escape_string($conn, $_POST['email']) : '';
$password = isset($_POST['password']) ? pg_escape_string($conn, $_POST['password']) : '';

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = pg_query($conn, $sql);
pg_close($conn);

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="./output.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="input.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body>
    <div class="flex items-center justify-center min-h-screen bg-black">
        <div>
            <?php
            if (pg_num_rows($result) > 0) {
                echo "<h1 class='text-2xl font-bold text-green-500'>Login successful!</h1>";
                echo "<p class='text-lg text-gray-300'>You will be redirected to the main page shortly.</p>";
                echo "<script type='text/javascript'>setTimeout(function(){ window.location.href = 'main.html'; }, 5000);</script>";
            } else {
                echo "<h1 class='text-2xl font-bold text-red-500'>Login failed. Please check your email and password.</h1>";
                echo "<p class='text-lg text-gray-300'>You will be redirected back to the login page shortly.</p>";
                echo "<script type='text/javascript'>setTimeout(function(){ window.location.href = 'index.html'; }, 5000);</script>";
            }
            ?>
        </div>
    </div>
</body>
</html>

