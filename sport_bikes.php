<?php
include("connection.php");
?>
<!DOCTYPE html>
<html>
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
  <style>
    body {
      background: #0e0e0e;
      color: #fff;
      font-family: Arial, sans-serif;
    }

    p {
      color: #fff;
    }

    p:hover {
      color: tomato;
    }

    /* Navbar start */
    .navbar {
      width: 100%;
      background: tomato;
      padding: 15px 0;
    }

    .navbar-brand {
      font-weight: 700;
      color: white !important;
      letter-spacing: 1px;
    }

    #menu {
      margin-left: 0;
    }

    .dropdown-menu {
      border-radius: 12px;
    }

    .dropdown-item:hover {
      transition: .3s;
      color: tomato;
    }

    .card {
      background-color: tomato;
      border-radius: 20px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      width: 300px;
      margin: 1rem;
      transition: transform 0.2s;
      justify-content: center;
      gap: 1rem;
      display: flex;
      flex-wrap: wrap;
    }

    .card:hover {
      transform: scale(1.05);
    }

    .imageee:hover {
      transform: scale(1.3);
    }

    .card-content {
      padding: 1rem;
    }

    .card-content h2 {
      color: #fff;
      margin-top: 0;
      font-size: 1.5rem;
    }

    .card-content p {
      color: #fff;
    }

    .card-img-top {
      transition: transform 0.4s ease, box-shadow 0.4s ease;
      overflow: hidden;
    }

    .card-img-top:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, .6);
    }

    /* footer start */
    footer {
      background: #000;
      padding: 25px 0;
      text-align: center;
      color: #999;
    }
  </style>

</head>

<body>
    <!-- Nav start -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a href="index.php" class="navbar-brand">🏍️ BikerZone</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" id="bikeDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Bikes
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a href="sport_bikes.php" class="dropdown-item">🏍️ Sport Bikes</a></li>
                            <li><a href="commuter_bikes.php" class="dropdown-item">🚲 Commuter Bikes</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="contact.php" class="nav-link">ContactUs</a>
                    </li>
                    <li class="nav-item">
                        <a href="login.php" class="nav-link">Login</a>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php" class="nav-link">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Nav end -->
  <!-- dish section -->
  <section class="dish_section layout_padding">
    <div class="container">
      <div class="row">
        <div class="col-md-6">
          <div class="dish_container">
            <div class="box">
              <img src="images/yamaha r15 v4.jpg" style="border-radius:20px" alt="Loading..">
            </div>
            <div class="box">
              <img src="images/kawasaki ninja 400.jpg" style="border-radius:20px" alt="Loading..">
            </div>
            <div class="box">
              <img src="images/Honda CBR650R.jpg" style="border-radius:20px" alt="Loading..">
            </div>
            </button>
            <div class="box">
              <img src="images/bmw s1000 rr.jpg" style="border-radius:20px" alt="Loading..">
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="detail-box">
            <div class="heading_container">
              <hr>
              <h2>
                About <br>
                Our <br>
                Sport Bikes
              </h2>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur adipisicing elit.
              Maxime eaque, perspiciatis, optio sit corrupti voluptatum, doloremque error assumenda nisi nemo unde
              praesentium ea quis odit officia nesciunt in explicabo! Totam?
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end dish section -->
  <!-- hot section -->
  <section class="hot_section layout_padding">
    <div class="container">
      <div class="heading_container">
        <h2>
          Our Sport Bikes List
        </h2>
        <hr>
      </div>
      <p>
        You can choose whatever you want!
      </p>
    </div>
  </section>
  <div class="container">
    <div class="row">
      <?php
      error_reporting(1);
      include('connection.php');
      $data = "SELECT * FROM sport_bikes ORDER BY id DESC";
      $val = $con->query($data);
      if ($val->num_rows > 0) {
        while (list($id, $bike_name, $brand, $category, $engine, $mile_age, $top_speed, $fuel, $price, $description, $img) = mysqli_fetch_array($val)) {
          echo "<div class='col-4'>
      <div class='card'>
          <img src='admin/img/$img 'height='300' width='300' style='border-radius:20px;'/>
          <div class='card-content'>
            <h2 style='color: white;font-size:1rem'>Bike_Name - $bike_name</h2>
            <p style='color: white;font-size:1rem'>Fuel - $fuel</p>
            <p style='color:white'>Price - $price USD</p>
            <p style='color: white;font-size:1rem'>Description - $description</p>
            <center>  
            <a href='order.php?bike_name=$bike_name&fuel=$fuel&description=$description&price=$price'>
            <img src='images/app.png' width=80 class='imageee'/> </a></center>
          </div>
      </div>
        <br><br>
    </div>";
        }
      } else {
        echo "<h1 colspan='8' class='text-center'>
   <b> No data available</b></h1>";
      }
      ?>
    </div>
  </div>
  <!-- Footer start -->
  <footer>
    <p>©️ 2025 BikerZone | Final PHP Project</p>
  </footer>
  <!-- Footer end -->
  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <script type="text/javascript" src="js/bootstrap.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const counters = document.querySelectorAll('.count');
    const speed = 200;

    const animateCounter = () => {
      counters.forEach(counter => {
        const target = +counter.getAttribute('data-target')

        let count = 0;

        const update = () => {
          const inc = target / speed;
          if (count < target) {
            count += inc;
            counter.innerHTML = Math.ceil(count);
            setTimeout(update, 20);
          } else {
            counter.innerText = target + '+';
          }
        };
        update();
      });
    };

    const observer = new IntersectionObserver(entries => {
      if (entries[0].isIntersecting) {
        animateCounter();
        observer.disconnect();
      }
    });
    observer.observe(document.querySelector('.counter'));
  </script>
</body>

</html>