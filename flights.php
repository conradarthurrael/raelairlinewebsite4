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
.edit a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 32px;
    background-color: yellowgreen;
    padding-left: 22px;
    padding-right: 22px;
}
.del a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 32px;
    background-color: red;
    padding-left: 20px;
    padding-right: 20px;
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
    border-right: 2px solid black;
    border-bottom: 2px solid black;
}
.del {
    justify-self: center;
    text-align: center;
    border-bottom: 2px solid black;
}
.a4{
    color: black;
}
.flights {
    background-color: white;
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
    <li class="flights"><a href="flights.php" class="a4">Flights</a></li>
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
            <th>Ticket Price</th>
            <th>Actions</th>
            <th><a class="newbutton" href="newflight.php">New</a></th>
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
        <td class="td"><?= $row['ticket_price'] ?></td>
        <td class="edit"><a name = "edit" href="update3.php?flight_id=<?=$row['flight_id']?>">🖋</a></td>
        <td class="del"><a href="delete3.php?flight_id=<?=$row['flight_id']?>" onclick
        ="return confirm('Delete this Airplane?')">🗑</a></td>
        <?php } ?>
    </tr>
    </table>
</body>
</html>