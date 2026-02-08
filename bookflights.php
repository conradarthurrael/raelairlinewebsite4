<!DOCTYPE html>
<style>
    body{
        background-image: url("airline5.avif");
        background-repeat: no-repeat;
        background-size: cover;
    }
.formcontainer{
justify-self: center;
padding-left: 50px;
padding-right: 50px;
padding-bottom: 50px;
padding-top: 20px;
border: 4px solid white;
margin-top: 20px;
background-color: black;
margin-left: 90px;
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
.loginbutton{
    background-color: transparent;
    box-shadow: 1px 1px 1px 2px white;
    font-size: 20px;
    align-text: center;
    justify-self: center;
    padding-left: 100px;
    padding-right: 105px;
    padding-bottom: 10px;
    padding-top: 10px;
    border: 2px solid white;
    color: white;
    cursor: pointer;
    margin-top: 10px;
}
.loginbutton:hover{
    background-color: white;
    color: black;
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
.signupnote{
    color: white;
}
.signup{
    background-color: white;
    color: black;
    border-radius: 4px;
    box-shadow: 2px 2px 3px 4px white;
    font-size: 20px;
    width: 62px;
    cursor: pointer;
    padding: 5px;
}
a{
    text-decoration: none;
    color: white;
}
.transbutton{
    background-color: transparent;
    box-shadow: 1px 1px 1px 2px white;
    font-size: 20px;
    align-text: center;
    justify-self: center;
    padding-left: 96px;
    padding-right: 96px;
    padding-bottom: 10px;
    padding-top: 10px;
    border: 2px solid white;
    color: white;
    cursor: pointer;
    margin-top: 10px;
}
.transbutton:hover{
    background-color: white;
    color: black;
}
.a3{
    background-color: white;
    color: black;
}
h3{
    background-color: white;
    color: black;
    padding: 4px;
    width: 176px;
    border-radius: 4px;
}
</style>
<html>
<head>
    <title>Login</title>
</head>
<body>
<?php
    session_start();
    $user_id = $_SESSION['user_id'];
    ?>
    <nav class="navbar">
    <ul>
    <h1 class="h1title">Airline Management System</h1>
    <li><a href="homepage.php">Home</a></li>
    <li><a href="avflights.php">Available Flights</a></li>
    <li class="a3"><a href="bookflights.php" class="a3">Book Flights</a></li>
    <li><a href="viewflights.php">View Flights</a></li>
    <li><a href="aboutus.php">About Us</a></li>
    <li><a href="contactus.php">Contact Us</a></li>
</ul>
</nav>
<div class="formcontainer">
    <form method="POST" action="buytickets.php">
<h2>Buy a ticket</h2>
<h3>Current User ID is <?= $user_id ?></h3>
<label>Enter Your user ID</label><br>
<input type="text" name="user_id5" required><br><br>
<label>Enter Flight ID</label><br>
<input type="text" name="foreignfid" required><br><br>
<label>Enter Debit/Credit Card number</label><br>
<input type="text" name="card_number" required><br><br>
<label>Enter Pin</label><br>
<input type="text" name="card_pin" required><br><br>
<label>Enter Ticket Quantity</label><br>
<input type="text" name="ticket_quantity" required><br><br>
<input type="submit" name="submit8" class="transbutton">
</form>
</div>
</body>
</html>