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
    margin-left: 84px;
    width: 700px;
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
    padding-left: 20px;
    padding-right: 20px;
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
    padding-left: 10px;
    padding-right: 10px;
    cursor: pointer;
}
.airplanebutton{
    background-color: white;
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
    <li class="airplanebutton"><a href="airplanes.php" class="a4">Airplanes</a></li>
    <li><a href="flights.php" class="a3">Flights</a></li>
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
            <th>Capacity</th>
            <th>Status</th>
            <th>Date Created</th>
            <th>Actions</th>
            <th><a class="newbutton" href="newairplane.php">New</a></th>
        </tr>
    <?php
    $airplanes = mysqli_query($conn, "SELECT * FROM airplanes");
    while($row = mysqli_fetch_assoc($airplanes)){
        ?>
        <tr class="tr">
        <td class="td"><?= $row['airplane_id'] ?></td>
        <td class="td"><?= $row['airplane_name'] ?></td>
        <td class="td"><?= $row['capacity'] ?></td>
        <td class="td"><?= $row['airplane_status'] ?></td>
        <td class="td"><?= $row['datetime_created'] ?></td>
        <td class="edit"><a name = "edit" href="update2.php?airplane_id=<?=$row['airplane_id']?>">🖋</a></td>
        <td class="del"><a href="delete2.php?airplane_id=<?=$row['airplane_id']?>" onclick
        ="return confirm('Delete this Airplane?')">🗑</a></td>
        <?php } ?>
    </tr>
    </table>
</body>
</html>