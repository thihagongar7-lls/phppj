<?php
session_start();
error_reporting(1);
include('connection.php');
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    // Enclose `login` table name in backticks
    $query = "SELECT * FROM `login` WHERE username= '$username' AND password='$password'";
    $con->query($query);
    echo "<script>window.location.href = 'index.php'</script>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biker-Login-Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background: linear-gradient(to right, #000000, #1a1a1a);
            font-family: 'Playfair Display', serif;
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            animation:fadeIn 1.5s ease-in-out;
        }

        h1{
            color: gold;
            font-weight: 500;
            text-align: center;
            font-size: bold;
        }

        .container {
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(255, 215, 0, 0.15);
            width: 100%;
            max-width: 400px;
            border: 3px solid gold;
        }

        .form-control{
            animation: slideUp 1.5s ease-out;
            background-color:var();
            color: var(--bg-color);
            border:1px solid #f3ff16ff ;
        }

        .from-label:focus{
            border-color: gold;
            box-shadow: 0 0 0 0.25rem rgb(255, 215, 0, 0.25);
        }

        .btn-gold{
            background-color: #d4af37;
            color: var(--bg-color);
            border: none;
            font-size: 1.3rem;
            font-weight: bold;
            transition: 0.5s;
        }

        .btn-gold:hover{
            background-color: #d4af34;
            color: green;
        }

        .register-title{
            text-decoration: overline;
            text-align: center;
            margin-bottom: 30px;
            color: gold;
            font-size: 2rem;
        }

        .reg{
            padding: 5px;
            margin-top: 1rem;
            align-items: center;
            text-decoration: none;
            width: 50%;
            color: var(--white-color);
        }

        .reg:hover{
            color:blue;
        }

        @keyframes fadeIn {
            from { opacity:0;}
            to { opacity:1; }
        }

        @keyframes slideUp {
            from { transform:translateY(50px); opacity: 0;}
            to {transform: translateY(0); opacity: 1;}
        }

    </style>

</head>

<body>
    <div class="container">
        <form action="login.php" method="post">
        
        <h1 class="register-title">Login</h1>
        <div class="mb-3">
            <label for="username" class="form-label">UserName</label>
            <input type="text" name="username" class="form-control" placeholder="User Name" value="<?php echo $_GET['username'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Password" value="<?php echo $_GET['password'] ?>" required>
        </div>

        <div class="d-grid">
            <button type="submit" name="login" class="btn btn-gold w-100">Login</button>
            <a href="signup.php" class="reg">New user? Click here</a>
        </div>
        </form>

    </div>
</body>
</html>
            

            

           

            

           
            