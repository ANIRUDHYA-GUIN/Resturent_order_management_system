<?php
session_start();
include "../db.php";

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_type'] == "admin") {
        if (isset($_POST['submit'])) {
            // Handle file upload
            $image = $_FILES['image']['name'];
            $temp_location = $_FILES['image']['tmp_name'];
            $target_location = '../image/' . basename($image);
            
            if (move_uploaded_file($temp_location, $target_location)) {
                $name = $_POST['name'];
                $price = $_POST['price'];
                $catagory = $_POST['catagory'];

                $sql = "INSERT INTO menu_items (image, name, price, catagory) 
                        VALUES ('$image', '$name', '$price', '$catagory')";

                $result = mysqli_query($conn, $sql);

                if (!$result) {
                    echo "Error!: {$conn->error}";
                } else {
                    echo "<div class='success'>Item added successfully!</div>";
                }
            } else {
                echo "<div class='error'>Failed to upload image.</div>";
            }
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
    <title>Admin Dashboard - Add Items</title>
    <style>
        /* Reset default margins and fonts */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background-color: #f4f4f4;
        }

        /* Header */
        .header {
            padding: 20px 30px;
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

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 70px; /* flush with header */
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

        /* Main content */
        .main {
            margin-left: 20%;
            margin-top: 70px;
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: calc(100vh - 70px);
        }
        form {
            background: #fff;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            width: 350px;
        }
        form h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            font-weight: bold;
            display: block;
            margin: 10px 0 5px;
            color: #555;
        }
        input[type="file"],
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }
        input[type="submit"] {
            width: 100%;
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
        input:focus {
            outline: none;
            border-color: #28a745;
            box-shadow: 0px 0px 5px rgba(40, 167, 69, 0.3);
        }

        /* Success and error messages */
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            width: 400px;
            margin: 100px auto 20px;
            text-align: center;
            font-size: 20px;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            width: 400px;
            margin: 100px auto 20px;
            text-align: center;
            font-size: 20px;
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
        <a href="view_items.php">View Menu Items</a>
    </div>

    <div class="main">
        <form method="post" action="add_items.php" enctype="multipart/form-data">
            <h2>Add New Item</h2>
            <label for="image">Upload Item Image:</label>
            <input type="file" name="image" id="image" required>
            <label for="name">Enter Item Name:</label>
            <input type="text" name="name" id="name" required>
            <label for="price">Enter Item Price (₹):</label>
            <input type="number" step="any" name="price" id="price" required>
            <label for="catagory">Enter Item Category:</label>
            <input type="text" name="catagory" id="catagory" required>
            <input type="submit" name="submit" value="Add Item">
        </form>
    </div>
</body>
</html>
