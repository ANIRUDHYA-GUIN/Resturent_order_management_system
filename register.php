<?php

include "db.php";
if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $type="user";
    $address=$_POST['address'];
    $phone=$_POST['phone_no'];
    
    $sql="insert into users(name,email,password,type,address,phone_no) values('$name','$email','$password','$type', '$address', '$phone')";
    $result=mysqli_query($conn,$sql);
    if(!$result){
        echo "Error!: {$conn->error}";
    }
    else{
        echo '<h1 style="margin-top:5px; margin-left:550px; color:green;">Registered Successfully!</h1>';
    }



}


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Sign Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            margin: 0;
            padding: 0;
        }
        .form {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            width: 350px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }
        .form h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form label {
            display: block;
            font-weight: bold;
            margin: 10px 0 5px;
            color: #444;
        }
        .form input, .form textarea {
            width: 100%;
            padding: 10px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }
        .form textarea {
            resize: none;
            height: 80px;
        }
        .loginbutton {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 6px;
            padding: 12px;
            width: 100%;
            margin-top: 15px;
            transition: background 0.3s ease;
        }
        .loginbutton:hover {
            background-color: #0056b3;
        }
        .form p {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }
        .form a {
            color: #007bff;
            text-decoration: none;
        }
        .form a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <form class="form" method="post" action="register.php">
        <h2>Create Account</h2>
        <label>Enter Your Name:</label>
        <input type="text" name="name" required>

        <label>Enter Your Email:</label>
        <input type="email" name="email" required>

        <label>Enter Your Password:</label>
        <input type="password" name="password" required>

        <label>Enter Your Address:</label>
        <textarea name="address"></textarea>

        <label>Enter Your Phone Number:</label>
        <input type="text" name="phone_no" required>

        <input type="submit" class="loginbutton" value="Sign Up">
        <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
</body>
</html>
