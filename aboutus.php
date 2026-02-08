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
}

table{
    justify-self: center;
    border: 2px solid black;
    background-color: white;
    width: 1200px;
}
.td{
    color: black;
    font-size: 24px;
    justify-self: center;
    background-color: white;
    text-align: center;
    border-right: 2px solid black;
    border-top: 2px solid black;
}
th{
    color: black;
    font-size: 24px;
    justify-self: center;
    background-color: darkgray;
    text-align: center;
    border-right: 2px solid black;
}
.newbutton{
    background-color: yellowgreen;
    color: white;
    padding: 1px;
    padding-left: 8px;
    padding-right: 8px;
    cursor: pointer;
}
.airplanebutton{
    color: black;
}
.a3{
    color: white;
}
.a4{
    color: black;
}
.aboutus {
    background-color: white;
}
.airlineimg{
    width: 600px;
    margin: 25px;
    box-shadow: 4px 4px 4px 4px black;
}
p{
    color: white;
    margin: 60px;
    font-size: 30px;
    text-align: center;
}
.divp{
    position: absolute;
    display: flex;
    right: 0%;
}
.divp2{
    background-color: black;
    opacity: 80%;
    border-bottom: 2px solid white;
    border-right: 2px solid white;
}
</style>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <nav class="navbar">
    <ul>
    <h1 class="h1title">Airline Management System</h1>
    <li><a href="homepage.php" class="a3">Home</a></li>
    <li class="userbutton"><a class="a3" href="passengers.php">Users</a></li>
    <li class="airplanebutton"><a href="airplanes.php" class="a3">Airplanes</a></li>
    <li><a href="flights.php" class="a3">Flights</a></li>
    <li class="aboutus"><a href="aboutus.php" class="a4">About Us</a></li>
    <li><a href="contactus.php" class="a3">Contact Us</a></li>
</ul>
</nav>
<div class="divp">
<img src="pilot1.avif" class="airlineimg">
<div class="divp2">
<p>We are the developers of this system, we own multiple systems
    that are similar to this system, in partnership with other companies,
    this system ensures that users feel happy about their user experience,
    it is our duty to make you feel happy. We are ready to provide you with the
    best user experience as possible, and try to make it easier for you to
    book your flights.
</p>
</div>
</div>
</body>
</html>