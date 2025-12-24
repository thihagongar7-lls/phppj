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

    <style>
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

        /* Hero start */
        .hero {
            width: 100%;
            min-height: 100%;
            display: flex;
            align-items: center;
            background: linear-gradient(rgba(0, 0, 0, .75), rgba(0, 0, 0, .75));
        }

        .hero h1 span {
            color: tomato;
        }

        #bgVideo {
            padding: 2px;
            margin-left: 1rem;
            width: 100%;
            position: relative;
            height: 100vh;
            overflow: hidden;
        }

        #bgVideo video {
            width: 100%;
            height: 100%;
            position: absolute;
            object-fit: cover;
            filter: brightness(70%);
        }

        .btn-main {
            background: tomato;
            color: #fff;
            padding: 14px 35px;
            border-radius: 50px;
            border: none;
        }

        .btn-main:hover {
            background: #e63600;
        }

        /* Section start */
        .section {
            padding: 90px 0;
        }

        .card-custom {
            margin-left: 0;
            padding: 10px;
            background-color: #e63600;
            border-radius: 20px;
            transition: .3s;
        }

        .card-custom:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, .6);
        }

        /* Icon start */
        .icon-box i {
            font-size: 40px;
            color: tomato;
            margin-bottom: 15px;
            text-align: center;
        }

        /* sport bike pre */
        #bikes {
            background-color: #e63600;
            transition: .3s;

        }

        .card-img-top {
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            overflow: hidden;
        }

        .card-img-top:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, .6);
        }

        /* counter start */
        .counter {
            height: 150px;
            /* background: #41387eff; */
            align-items: center;
        }

        .counter h2 {
            margin-top: 10px;
            color: #ff3c00;
            font-weight: bold;
            border-radius: 10%;
            background-color: #fff;
        }

        .counter h2:hover {
            transform: translateY(20%);
            transition: .3s;
        }

        .counter p {
            font-size: 1.2rem;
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

    <!-- Hero start -->
    <section class="hero text-center">
        <video autoplay muted loop id="bgVideo">
            <source src="video/bike.mp4" type="video/mp4">
        </video>
        <div class="container">
            <h1 class="display-3 fw-fold">Ride Your <span>Dream Bike</span></h1>
            <p class="lead mt-4">Sport • & • Commuter</p>
            <a href="#" class="btn btn-main mt-4">Explore Bikes</a>
        </div>
    </section>
    <!-- Hero end -->

    <!-- Feature start -->
    <section>
        <dic class="container">
            <h2 class="text-center mb-5">🔥 Feature Bikes</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center">Bikes Image
                        <img src="images/Bajaj Platina 110.jpg" alt="Loading..." style="width: -webkit-fill-available;height:50%">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center">Bikes Image
                        <img src="images/honda shine.jpg" alt="Loading..." style="width: -webkit-fill-available;height:50%">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card-custom p-4 text-center">Bikes Image
                        <img src="images/Hero splendor.jpg" alt="Loading..." style="width: -webkit-fill-available;height:50%">
                    </div>
                </div>
            </div>
        </dic>
    </section><br><br>
    <!-- Feature end -->

    <!-- Counter start -->
    <section>
        <div class="container">
            <h2 style="text-align:center;text-decoration:none"><strong><mark style="font-size: 2rem;font-weight:500;background-color:#ff6e4d;margin-right:1rem;color:white">25 +</mark>Year Of Experience!</strong></h2>
            <div class="row text-center counter">
                <div class="col-md-3">
                    <h2 class="count" data-target="150">0</h2>
                    <p>Bikes</p>
                </div>
                <div class="col-md-3">
                    <h2 class="count" data-target="1200">0</h2>
                    <p>Users</p>
                </div>
                <div class="col-md-3">
                    <h2 class="count" data-target="50">0</h2>
                    <p>Brands</p>
                </div>
                <div class="col-md-3">
                    <h2>24/7</h2>
                    <p>Support</p>
                </div>
            </div>
        </div>
    </section><br>
    <hr>
    <!-- Counter end -->

    <!-- Categories start -->
    <section class="bg-gray">
        <div class="container">
            <h2 class="text-center mb-5">🚥 Categories</h2>
            <div class="row text-center">
                <div class="col-md-6 icon-box">
                    <i class="fa-solid fa-motorcycle"></i>
                    <h5>Sport Bikes</h5>
                </div>
                <div class="col-md-6 icon-box">
                    <i class="fa-solid fa-road"></i>
                    <h5>Commuter Bikes</h5>
                </div>
            </div>
        </div>
    </section><br>
    <!-- Categories end -->

    <!-- SportBikes Previews start-->
    <section id="bikes" class="py-5">
        <div class="container">
            <h2 class="mb-4"><b><i>Sport Bikes -</i></b></h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card bg-secondary text-light h-100">
                        <img src="images/yamaha r15 v4.jpg" alt="Loading..." class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Yamaha R15 V4</h5>
                            <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloribus facere inventore eos quibusdam deleniti molestiae.</p>
                            <a href="sport_bikes.php" class="btn btn-outline-light">View More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-secondary text-light h-100">
                        <img src="images/kawasaki ninja 400.jpg" alt="Loading..." class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Kawasaki Ninja 400</h5>
                            <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloribus facere inventore eos quibusdam deleniti molestiae.</p>
                            <a href="sport_bikes.php" class="btn btn-outline-light">View More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-secondary text-light h-100">
                        <img src="images/Honda CBR650R.jpg" alt="Loading..." class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Honda CBR 650R</h5>
                            <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloribus facere inventore eos quibusdam deleniti molestiae.</p>
                            <a href="sport_bikes.php" class="btn btn-outline-light">View More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- SportBikes Previews end-->

    <!-- CommuterBikes Previews start-->
    <section id="bikes" class="py-5">
        <div class="container">
            <h2 class="mb-4"><b><i>Commuter Bikes -</i></b></h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card bg-secondary text-light h-100">
                        <img src="images/honda shine.jpg" alt="Loading..." class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Honda Shine</h5>
                            <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloribus facere inventore eos quibusdam deleniti molestiae.</p>
                            <a href="commuter_bikes.php" class="btn btn-outline-light">View More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-secondary text-light h-100">
                        <img src="images/Bajaj Platina 110.jpg" alt="Loading..." class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Bajaj Platina</h5>
                            <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloribus facere inventore eos quibusdam deleniti molestiae.</p>
                            <a href="commuter_bikes.php" class="btn btn-outline-light">View More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-secondary text-light h-100">
                        <img src="images/Hero splendor.jpg" alt="Loading..." class="card-img-top">
                        <div class="card-body">
                            <h5 class="card-title">Hero Splendor Plus</h5>
                            <p class="card-text">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloribus facere inventore eos quibusdam deleniti molestiae.</p>
                            <a href="commuter_bikes.php" class="btn btn-outline-light">View More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <hr><br><br>
    <!-- SportBikes Previews end-->

    <section class="client_section layout_padding">
        <div class="container">
            <div class="heading_container">
                <h2>What our clients say is... </h2>
                <hr>
            </div>
            <div id="carouselIndicators" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-target="#carouselIndicators" data-slide-to="0" class="active"></li>
                    <li data-target="#carouselIndicators" data-slide-to="1"></li>
                    <li data-target="#carouselIndicators" data-slide-to="2"></li>
                </ol>
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="box">
                            <div class="client-box">
                                <img src="images/biker.jpg" alt="Loading..." style="width:80px;height:80px;border-radius:50%;">

                            </div>
                            <div class="detail-box">
                                <h4 style="color: #000;">Matt Lloyd</h4>
                                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Accusantium modi fugiat itaque sit rem pariatur?</p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="box">
                            <div class="client-box">
                                <img src="images/biker1.jpg" alt="Loading..." style="width:80px;height:80px;border-radius:50%;">
                            </div>
                            <div class="detail-box">
                                <h4 style="color: #000;">David Ireland</h4>
                                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Accusantium modi fugiat itaque sit rem pariatur?</p>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="box">
                            <div class="client-box">
                                <img src="images/biker2.jpg" alt="Loading..." style="width:80px;height:80px;border-radius:50%;">
                            </div>
                            <div class="detail-box">
                                <h4 style="color: #000;">Mark A Wilson</h4>
                                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Accusantium modi fugiat itaque sit rem pariatur?</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer start -->
    <footer>
        <p>©️ 2025 BikerZone | Final PHP Project</p>
    </footer>
    <!-- Footer end -->
    <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
    <script type="text/javascript" src="js/bootstrap.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- owl carousel script -->
    <script type="text/javascript">
        $(".owl-carousel").owlCarousel({
            loop: true,
            margin: 35,
            navText: [],
            autoplay: true,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });
    </script>
    <!-- end owl carousel script -->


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