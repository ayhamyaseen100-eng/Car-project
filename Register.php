<?php
$host = "localhost";
$port = "5432";
$dbname = "CarsBackEnd";
$user = "postgres";
$password = "karam12";

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

if (!$conn) {
    die("Connection failed: " . pg_last_error());
}
$email = $_POST['email'];
$password = $_POST['password'];
$username = $_POST['username'];
$sql = "insert into users (email, password, username) values ('$email', '$password', '$username')";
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
        if ($result) {
            echo "<h1 class='text-2xl font-bold text-green-500'>Sing UP successful!</h1>";
            echo "<p class='text-lg text-gray-300'>You will be redirected to the Login page shortly.</p>";
            echo "<script type='text/javascript'>setTimeout(function(){ window.location.href = 'index.html'; }, 5000);</script>";
        } else {
            echo "<h1 class='text-2xl font-bold text-red-500'>Sign UP failed. Please check your email, password and username.</h1>";
            echo "<p class='text-lg text-gray-300'>You will be redirected back to the Register page shortly.</p>";
            echo "<script type='text/javascript'>setTimeout(function(){ window.location.href = 'Register.html'; }, 5000);</script>";
        }
        ?>
    </div>
</div>
</body>
</html>