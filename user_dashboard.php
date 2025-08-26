<?php
 session_start();
 if(isset($_SESSION['user_id'])){
    if($_SESSION['user_type']=="admin"){
        header("Location: admin/admin_dashboard.php");
    }

    if($_SESSION['user_type']=='user'){
        // user dashboard will show
    }
 }
 else{
    header("Location: ../login.php");
 }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        /* Reset default margins and fonts */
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
            top: 70px; /* Leaves space for header */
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
            margin-top: 70px; /* Leaves space for header */
            padding: 40px;
            min-height: calc(100vh - 70px);
            background-color: #f4f4f4;

            /* Card-style enhancements */
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .dashboard-card {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            max-width: 600px;
            width: 100%;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        .dashboard-card h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 28px;
        }

        .dashboard-card p {
            color: #555;
            font-size: 18px;
            line-height: 1.5;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="header">
        <div>User Dashboard</div> 
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="sidebar">
        <a href="user_dashboard.php">User Dashboard</a>
        <a href="view_orders.php">View Orders</a>
    </div>

    <div class="main-content">
        <div class="dashboard-card">
            <h2>Welcome, User!</h2>
            <p>This is your dashboard. Select an option from the left menu to get started.</p>
        </div>
    </div>
</body>
</html>
