<?php
session_start();
include "../db.php";

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] == "admin") {
        $sql = "SELECT * FROM menu_items";
        $result = mysqli_query($conn, $sql);
        if (!$result) {
            echo "Error!: {$conn->error}";
        }
    } elseif ($_SESSION['user_type'] == 'user') {
        header("Location: ../user_dashboard.php");
    }
} else {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
            padding: 20px;
            background-color: #f4f4f4;
            min-height: calc(100vh - 70px);
        }

        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 0px 5px rgba(0,0,0,0.2);
            border-radius: 8px;
            overflow: hidden;
        }

        thead {
            background-color: #333;
            color: white;
        }

        thead th {
            padding: 12px;
            text-align: left;
            font-size: 16px;
        }

        tbody td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            font-size: 15px;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tbody tr:hover {
            background-color: #f1f1f1;
        }

        img {
            border-radius: 6px;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <div class="header">
        <div></div> 
        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>

    <div class="sidebar">
        <a href="admin_dashboard.php">Admin Dashboard</a>
        <a href="add_items.php">Add Menu Items</a>
        <a href="view_items.php">View Menu Items</a>
        <a href="view_order_items.php">View Orders</a>
        
    </div>

    <div class="main-content">
        <h2>View Menu Items</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Item Name</th>
                    <th>Item Price</th>
                    <th>Item Category</th>  
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><img src="../image/<?php echo $row['image']; ?>" alt="Item Image" style="width:80px;height:80px;"></td>
                    <td><?php echo $row['name']; ?></td>
                    <td>&#8377;<?php echo $row['price']; ?></td>
                    <td><?php echo $row['catagory']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
