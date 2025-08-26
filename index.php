<?php
include "db.php";
session_start();
$sql="SELECT * from menu_items";
$result=mysqli_query($conn,$sql);
if(!$result){
    echo "Error: {$conn->error}";

}
else{

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Page</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            background: #f4f4f4; /* Prevent black background */
        }

        /* Navbar */
        .navbar {
            display: flex;
            padding: 10px 20px;
            background-color: #333;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            text-decoration: none;
            padding: 10px 15px;
            color: white;
            font-weight: bold;
            border-radius: 5px;
            transition: 0.3s;
        }
        .navbar ul {
            display: flex;
            gap: 10px;
        }
        .navbar ul li {
            list-style: none;
        }

        /* Unique button colors */
        .btn-login {
            background: #007bff;
        }
        .btn-login:hover {
            background: #0056b3;
        }
        .btn-register {
            background: #28a745;
        }
        .btn-register:hover {
            background: #1c7c31;
        }
        .btn-dashboard {
            background: #ffc107;
            color: black;
        }
        .btn-dashboard:hover {
            background: #e0a800;
        }

        /* Header */
        .header {
            background-color: lightcoral;
            padding: 40px;
            text-align: center;
            color: black;
        }
        .header h1 {
            margin-bottom: 5px;
        }

.product_card {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-evenly;  /* Distribute evenly */
    align-items: stretch;           /* All cards same height */
    padding: 20px;
    gap: 20px;
}

.card {
    background: #fff;
    padding: 15px;
    flex: 0 1 200px;               /* Uniform card width */
    height: 320px;                 /* Fixed height */
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card:hover {
    transform: translateY(-5px);
}

.card img {
    width: 100%;
    height: 150px;              /* Fixed image height */
    object-fit: cover;          /* Crop images neatly */
    border-radius: 8px;
}

.card h3 {
    margin: 10px 0 5px 0;
    font-size: 18px;
    flex-grow: 0;
    overflow: hidden;              /* Prevent text overflow */
    white-space: nowrap;
    text-overflow: ellipsis;
}

.card p {
    font-size: 14px;
    color: #555;
    margin-bottom: 10px;
}

        /* Buy Now button */
        .buy-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 15px;
            background-color: #22c55e;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s ease;
        }
        .buy-btn:hover {
            background-color: #16a34a;
        }

    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php">Home</a>
        <ul>
            <?php if(!isset($_SESSION['user_id'])){ ?>
            <li><a href="login.php" class="btn-login">Login</a></li>
            <li><a href="register.php" class="btn-register">Register</a></li>
            <?php } ?>
            <?php if(isset($_SESSION['user_id'])){ ?>
            <li><a href="user_dashboard.php" class="btn-dashboard">Dashboard</a></li> 
            <?php } ?>
        </ul>
    </nav>

    <header class="header">
        <h1>Order Your Favourite Items</h1>
        <hr>
         <?php if(isset($_GET['added_message'])) {
                $message=$_GET['added_message'];
                ?>
                <h2 style="color: green; margin-bottom: 16px; text-align: center; font-weight: bold;">
                  <?php echo $message; ?>
                </h2>
        <?php }?>
    </header>

    <section class="product_card">
        <?php while($row=mysqli_fetch_assoc($result)){ ?>
        <div class="card">
            
            <img src="image/<?php echo $row['image'];?>" alt="Menu Item">
            <h3><?php echo $row['name'];?></h3>
            <p>&#8377;<?php echo $row['price'];?></p>
            <?php if(isset($_SESSION['user_id'])){ ?>
             <a href="order_item.php?user_id=<?php echo $_SESSION['user_id']; ?>&menu_id=<?php echo $row['id'] ?>" class="buy-btn">Order Now</a>
            <?php } ?>
            <?php if(!isset($_SESSION['user_id'])){ ?>
            <a href="login.php" class="buy-btn">Order Now</a>
            <?php } ?>
        </div>
     <?php } ?>
    </section>
</body>
</html>
