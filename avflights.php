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
    width: 1400px;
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
.edit a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 24px;
    background-color: black;
}
.del a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 24px;
    background-color: black;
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
.edit {
    justify-self: center;
    text-align: center;
}
.del {
    justify-self: center;
    text-align: center;
}
.a4{
    color: black;
}
.flights {
    background-color: white;
}
.a7{
    color: white;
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
    <li><a href="userhomepage.php" class="a3">Home</a></li>
    <li class="flights"><a href="avflights.php" class="a4">Available Flights</a></li>
    <li><a href="bookflights.php" class="a3">Book Flights</a></li>
    <li><a href="viewflights.php" class="a7">View Flights</a></li>
    <li><a href="aboutus.php" class="a3">About Us</a></li>
    <li><a href="contactus.php" class="a3">Contact Us</a></li>
</ul>
</nav>

<?php
    include "db.php";
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Airplane Name</th>
            <th>Departure</th>
            <th>From</th>
            <th>To</th>
            <th>Date</th>
            <th>Created At</th>
        </tr>
    <?php
    $airplanes = mysqli_query($conn, "SELECT * FROM flights INNER JOIN airplanes ON airplanes.airplane_id = flights.airplane_id");
    while($row = mysqli_fetch_assoc($airplanes)){
        ?>
        <tr class="tr">
        <td class="td"><?= $row['flight_id'] ?></td>
        <td class="td"><?= $row['flight_name'] ?></td>
        <td class="td"><?= $row['airplane_name'] ?></td>
        <td class="td"><?= $row['departure'] ?></td>
        <td class="td"><?= $row['origin'] ?></td>
        <td class="td"><?= $row['destination'] ?></td>
        <td class="td"><?= $row['flight_date'] ?></td>
        <td class="td"><?= $row['date_created'] ?></td>
        <?php } ?>
    </tr>
    </table>
</body>
</html>