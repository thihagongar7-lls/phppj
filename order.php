<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Basic -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Site Metas -->
    <meta name="keywords" content="" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>BikerZone | Home</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" />
    <!-- responsive style -->
    <link href="css/responsive.css" rel="stylesheet" />
</head>

<body>
    <div class="row">
        <div class="col-5 cheat-center">
            &nbsp;<br>
            <img src="images/Questions-bro.png" width="450" style="margin-left:200px;
       border-radius: 20px; margin-top: 20px; " />
        </div>
        <div class="col-1"></div>
        <div class="col-5">
            <div class="container">
                <div class="header">
                    <h1 style="color:#28a745">Order Form</h1>
                    <div class="header-buttons">
                        <a href="index.php" id="addButton2" class="cool2">
                            < Back </a>
                    </div>
                </div>


                <?php
                error_reporting(1);
                include('connection.php');
                if (isset($_POST['sub'])) {
                    $bike_name = $_POST['bike_name'];
                    $brand = $_POST['brand'];
                    $category = $_POST['category'];
                    $engine = $_POST['engine'];
                    $mile_age = $_POST['mile_age'];
                    $top_speed = $_POST['top_speed'];
                    $fuel = $_POST['fuel'];
                    $price = $_POST['price'];
                    $phone = $_POST['phone'];
                    $address = $_POST['address'];
                    // Enclose `order` table name in backticks
                    $query = "INSERT INTO `order` VALUES (Null,'$bike_name','$brand','$category','$engine','$mile_age','$top_speed','$fuel','$price','$phone','$address')";
                    $con->query($query);
                    echo "<script>window.location.href = 'ordersuccess.php'</script>";
                }
                ?>
                <!-- Add Bikes Form -->
                <div id="addBikesForm">
                    <form method="POST" enctype="multipart/form-data">
                        <label for="bike_name">Bike_Name:</label>
                        <input type="text" id="bike_name" name="bike_name"
                            value="<?php echo $_GET['bike_name'] ?>" required><br>

                        <label for="brand">Brand:</label>
                        <input type="text" id="brand" name="brand"
                            value="<?php echo $_GET['brand'] ?>"
                            required><br>

                        <label for="category">Category:</label>
                        <input type="text" id="category" name="category"
                            value="<?php echo $_GET['category'] ?>"
                            required><br>

                        <label for="engine">Engine:</label>
                        <input type="text" id="engine" name="engine"
                            value="<?php echo $_GET['engine'] ?>"
                            required><br>

                        <label for="mile_age">Mile_Age:</label>
                        <input type="text" id="mile_age" name="mile_age"
                            value="<?php echo $_GET['mile_age'] ?>"
                            required><br>

                        <label for="top_speed">Top_Speed:</label>
                        <input type="text" id="top_speed" name="top_speed"
                            value="<?php echo $_GET['top_speed'] ?>"
                            required><br>

                        <label for="fuel">Fuel:</label>
                        <input type="text" id="fuel" name="fuel"
                            value="<?php echo $_GET['fuel'] ?>"
                            required><br>

                        <label for="price">Price:</label>
                        <input type="text" id="price" name="price"
                            value="<?php echo $_GET['price'] ?>"
                            required><br>

                        <label for="phone">Phone:</label>
                        <input type="text" name="phone" required><br>

                        <label for="address">Address:</label>
                        <textarea id="description" name="address" required></textarea><br>

                        <button type="submit" name="sub">Submit</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-1"></div>
    </div>


</body>

</html>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: tomato;
        /* Dark blue background */
        color: #E5E5E5;
        /* Light grey text */
        overflow-x: hidden;
    }

    .cheat-center {

        display: flex;
        /* Using Flexbox for alignment */
        justify-content: center;
        /* Center horizontally */
        align-items: center;
        /* Center vertically */

    }

    .cool2 {
        display: inline-block;
        background-color: maroon;
        color: white;
        /* White text */
        text-decoration: none;
        /* Remove underline */
        padding: 10px 20px;
        /* Padding around text */
        border-radius: 5px;
        /* Rounded corners */
        font-size: 1rem;
        /* Font size */
        font-weight: bold;
        /* Make text bold */
    }

    .cool2:hover {
        background-color: red;
        /* Darker green on hover */
        color: white !important;
    }


    .container {
        width: 80%;
        margin: 40px auto;
        padding: 20px;
        background: #eba887;
        /* Darker blue background */
        box-shadow: 0 8px 16px 0 rgba(0, 0, 0, 0.2);
        border-radius: 20px;
    }

    .header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }

    .header-buttons button {
        background-color: #0F3460;
        /* Dark blue */
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    }

    form {
        display: grid;
        grid-template-columns: 1fr;
        color: white;
        gap: 0;
    }

    label {
        display: block;
        margin-bottom: 5px;
        color: black;
    }

    input[type="text"],
    textarea,
    input[type="file"] {
        width: 100%;
        padding: 10px;
        background: white;
        /* Dark blue */
        border: 1px solid #4E9F3D;
        /* Greenish border */
        color: black;
        /* White text */
        border-radius: 5px;
    }

    button[type="submit"] {
        background-color: #28a745;
        ;
        /* Green */
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 5px;
        cursor: pointer;
        font-weight: bold;
    }

    button[type="submit"]:hover {
        background-color: green;
        /* Lighter green */
    }
</style>