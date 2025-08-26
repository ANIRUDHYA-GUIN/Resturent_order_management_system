<?php
 session_start();
 if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type']=="admin"){
        // stay on admin dashboard
    }
    if($_SESSION['user_type']=='user'){
        header("Location: ../user_dashboard.php");
        exit;
    }
 }
 else{
    header("Location: ../login.php");
    exit;
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .header {
            padding: 20px;
            background-color: black;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 24px;
            font-weight: bold;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 1000;
        }

        .header a {
            color: white;
            text-decoration: none;
        }

        .logout-btn {
            background-color: red;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            font-size: 16px;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .logout-btn:hover {
            background-color: darkred;
        }

        .sidebar {
            position: fixed;
            top: 70px;
            left: 0;
            height: calc(100% - 70px);
            width: 20%;
            background-color: #333;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 18px;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background-color: #575757;
        }

        .main-content {
            margin-left: 20%;
            margin-top: 70px;
            padding: 20px;
            min-height: calc(100vh - 70px);
            background: linear-gradient(135deg, #f4f4f4, #e0e0e0);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .welcome-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            animation: fadeIn 1.5s ease-in-out;
            max-width: 600px;
        }

        .welcome-card img {
            width: 100%;
            border-radius: 10px;
            animation: floatImage 3s infinite ease-in-out;
        }

        .welcome-card h2 {
            margin: 20px 0 10px;
            font-size: 28px;
            color: #333;
        }

        .welcome-card p {
            font-size: 18px;
            color: #555;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: scale(0.9); }
            100% { opacity: 1; transform: scale(1); }
        }

        @keyframes floatImage {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>Admin Panel</div>
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="sidebar">
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="add_items.php">Add Menu Items</a>
        <a href="view_items.php">View Menu Items</a>
        <a href="view_order_items.php">View Orders</a>
    </div>

    <div class="main-content">
        <div class="welcome-card">
            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Admin Icon">
            <h2>Welcome, Admin!</h2>
            <p>Manage your restaurant orders, menu items, and more — all in one place.</p>
        </div>
    </div>
</body>
</html>
