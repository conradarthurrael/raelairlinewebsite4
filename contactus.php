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
.contactus {
    background-color: white;
}
.divcontact {
            background-color: rgb(41, 40, 40);
            width: 800px;
            justify-self: center;
            padding: 30px;
            opacity: 80%;
            border-radius: 20px;
            box-shadow: 2px 2px 5px 2px white;
            margin-top: 20px;
        }
        p {
            color: white;
            font-size: 40px;
            text-align: center;
            border: 1px solid white;
            width: 500px;
            height: 50px;
            justify-self: center;
            align-items: center;
        }
        .divh1 {
            color: white;
            font-size: 40px;
            text-align: center;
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
    <li><a href="aboutus.php" class="a3">About Us</a></li>
    <li class="contactus"><a href="contactus.php" class="a4">Contact Us</a></li>
</ul>
</nav>

            <div class="divcontact">
                <h1 class="divh1">Communicate with us</h1>
            <p>Contact No. +189183748586</p>
            <p>Tel No. 722-1623</p>
            </div>

</body>
</html>