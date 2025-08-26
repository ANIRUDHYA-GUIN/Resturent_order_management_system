<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (!$result) {
        echo "Error!: {$conn->error}";
        exit;
    }

    if ($result->num_rows > 0) {
        $row = mysqli_fetch_assoc($result);

        // Check password (plain text comparison, better to use password_hash)
        if ($row['password'] === $password) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_type'] = strtolower($row['type']); // normalize 
            $_SESSION['name'] = $row['name']; // <-- add this


            if ($_SESSION['user_type'] === "admin") {
                header("Location: admin/admin_dashboard.php");
                exit;
            } elseif ($_SESSION['user_type'] === "user") {
                header("Location: index.php");
                exit;
            } else {
                echo "<h1 style='color:red;'>Invalid user type in DB!</h1>";
                exit;
            }

        } else {
            echo "<h1 style='position:fixed; left:40%; top:15%; color:red;'>Password is Wrong!</h1>";
        }
    } else {
        echo "<h1 style='position:fixed; left:40%; top:15%; color:red;'>User not found!</h1>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Login</title>
    <style>
        .form {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: lightblue;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .form input {
            display: block;
            width: 250px;
            margin: 10px 0;
            padding: 10px;
            font-size: 16px;
        }
        .loginbutton {
            background-color: blue;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }
        .loginbutton:hover {
            background-color: darkblue;
        }
    </style>
</head>
<body>
    <form class="form" method="post" action="">
        <label>
            Enter Your Email:
            <input type="email" name="email" required>
        </label>
        <label>
            Enter Your Password:
            <input type="password" name="password" required>
        </label>
        <input type="submit" class="loginbutton" value="Log in">
        <p>Go for Registration: <a href="register.php">Register</a></p>
    </form>
</body>
</html>
