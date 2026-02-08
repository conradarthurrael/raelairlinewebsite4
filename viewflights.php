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
table{
    justify-self: center;
    border: 2px solid black;
    background-color: white;
    margin-left: 84px;
    width: 1000px;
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
.h1th{
    justify-self: center;
    background-color: white;
    border-radius: 10px;
    color: black;
    padding: 4px;
}
.a5{
    background-color: white;
    color: black;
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
    <li><a href="bookflights.php" class="a3">Book Flights</a></li>
    <li class="a5"><a href="viewflights.php" class="a5">View Flights</a></li>
    <li><a href="aboutus.php">About Us</a></li>
    <li><a href="contactus.php">Contact Us</a></li>
</ul>
</nav>
<div class="formcontainer">
    <h1 class="h1th">Ticket History</h1>
<table>
        <tr>
            <th>Ticket No.</th>
            <th>Flight Name</th>
            <th>No. of Tickets</th>
        </tr>
    <?php
    include "db.php";
    $tickets = mysqli_query($conn, "SELECT * FROM tickets INNER JOIN flights ON 
    flights.flight_id = tickets.flight_id WHERE user_id = $user_id");
    while($row = mysqli_fetch_assoc($tickets)){
        ?>
        <tr class="tr">
        <td class="td"><?= $row['ticket_id'] ?></td>
        <td class="td"><?= $row['flight_name'] ?></td>
        <td class="td"><?= $row['ticket_quantity'] ?></td>
        <?php } ?>
    </tr>
    </table>
</div>
</body>
</html>