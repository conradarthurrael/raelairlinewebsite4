<!DOCTYPE html>
<style>
    body{
        background-image: url("airline5.avif");
        background-repeat: no-repeat;
        background-size: cover;
    }
h2 {
    color: white;
}
label{
    color: white;
}
.navbar{
justify-content: space-between;
display: flex;
background-color: black;
opacity: 80%;
}
li{
    list-style: none;
    display: inline-block;
    color: white;
    margin: 8px;
    padding: 8px;
    border: 2px solid white;
}
li:hover{
    background-color: white;
    color: black;
    cursor: pointer;
}
label{
    font-size: 20px;
}
input{
    font-size: 20px;
}
h2{
    font-size: 30px;
}
.h1title{
    justify-self: center;
    align-text: center;
    background-color: white;
    color: black;
    padding: 8px;
    border-radius: 10px;
    margin-left: 600px;
}
a{
    text-decoration: none;
    color: white;
}
.img2 {
            scroll-snap-align: start;
            width: 100%;
            height: auto;
            object-fit: cover;
            margin: 0 auto;
            animation-name: animate;
            animation-duration: 15s;
            animation-iteration-count: infinite;
}
@keyframes animate{
            0%{
                transform: translateX(0);
            }
            25%{
                transform: translateX(-100%);
            }
            50%{
                transform: translateX(-200%);
            }
            75%{
                transform: translateX(-300%);
            }
            100%{
                transform: translateX(-400%);
            }
        }
        .buttons {
            margin-left: 280px;
        }
        .buttons a {
            border-radius: 0.5rem;
            border: 5px solid white;
            background-color: transparent;
            display: inline-block;
            position: relative;
            opacity: 1;
        }

        .buttons a:hover {
            border: 8px solid black;
        }
        .slides {
            position: relative;
            display: flex;
            overflow: hidden;
            scroll-snap-type: mandatory;
            scroll-behavior: smooth;
            max-width: 600px;
            max-height: 400px;
            margin-left: 10px;
            margin-top: 20px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 3px 4px 4px 4px black;
        }
        .h1{
            color: white;
            font-size: 50px;
            text-align: center
        }
        .h12{
            background-color: white;
            color: black;
            padding: 2px;
            border-radius: 10px;
        }
        .ams{
            position: absolute;
            margin-left: 820px;
            margin-top: 200px;
            text-align: center;
        }
        .p1{
            color: white;
            text-align: center;
            font-size: 20px;
        }
        .divp{
            width: 550px;
            border-bottom: 2px solid white;
            border-right: 2px solid white;
        }
        .logout{
            background-color: white;
            color: black;
            padding: 2px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 20px;
            margin-top: 40px;
        }
        .logout:hover{
            background-color: black;
            color: white;
        }
        .h11 {
            color: black;
            background-color: white;
            border-radius: 4px;
            width: 350px;
            text-align: center;
        }
</style>
<html>
<head>
    <title>Login</title>
</head>
<body>
<?php
    session_start();

    if(!isset($_SESSION['user_id']) && $_SESSION['user_type'] !== 'manager'){
        header("Location: dashboard.php");
        exit();
    }
    ?>
    <nav class="navbar">
    <ul>
    <h1 class="h1title">Airline Management System</h1>
    <li><a href="homepage.php">Home</a></li>
    <li><a href="avflights.php">Available Flights</a></li>
    <li><a href="bookflights.php" class="a3">Book Flights</a></li>
    <li><a href="viewflights.php">View Flights</a></li>
    <li><a href="aboutus.php">About Us</a></li>
    <li><a href="contactus.php">Contact Us</a></li>
    <h1 class="h11">Welcome, <?= $_SESSION['name']; ?></h1>
    <br>
    <br>
    <div class="slides">
            <img src="airline1.avif" class="img2" id="slide1">
            <img src="airline3.avif" class="img2" id="slide2">
            <img src="airline4.avif" class="img2" id="slide3">
            <img src="pilot1.avif" class="img2" id="slide4">
            <img src="airline5.avif" class="img2" id="slide5">
            </div>
            <div class="buttons">
                <a href="#slide1"></a>
                <a href="#slide2"></a>
                <a href="#slide3"></a>
                <a href="#slide4"></a>
                <a href="#slide5"></a>
            </div>
    </ul>
    <br>
    <br>
    <div class="ams">
                <h1 class="h1">Welcome to <b class="h12">AirlineMS</b></h1>
                <div class="divp">
                <p class="p1">Welcome to the airline management system where you
                    are taken to the fastest flights available around the
                    world. It can take you quickly to a desired destination
                    you want. It is quick and easy fast and affordable for passengers
                    who uses our system, thank you passengers for trying to use our system.
                </p>
    </div>
    <br>
    <br>
    <br>

    <a class="logout" href="logout.php"><b>Log Out</b></a>
            </div>
</nav>
</body>
</html>