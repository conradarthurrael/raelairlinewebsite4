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
    color: black;
}
table{
    justify-self: center;
    border: 2px solid black;
    background-color: white;
    margin-left: 80px;
}
.td{
    color: black;
    font-size: 24px;
    justify-self: center;
    background-color: white;
    text-align: center;
    border-right: 2px solid black;
    border-bottom: 2px solid black;
}
th{
    color: black;
    font-size: 24px;
    justify-self: center;
    background-color: darkgray;
    text-align: center;
    border-right: 2px solid black;
    border-bottom: 2px solid black;
}
.edit a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 32px;
    background-color: yellowgreen;
    padding-left: 5px;
    padding-right: 5px;
}
.del a{
    text-align: center;
    border: 2px solid white;
    color: white;
    font-size: 32px;
    background-color: red;
    padding-left: 10px;
    padding-right: 10px;
}
.userbutton{
    background-color: white;
    color: black;
}
a{
    text-decoration: none;
    color: white;
}
.a2{
    color: black;
}
.edit{
    background-color: white;
    border-right: 2px solid black;
    border-bottom: 2px solid black;
}
.del{
    background-color: white;
    border-bottom: 2px solid black;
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
    <li><a href="homepage.php">Home</a></li>
    <li class="userbutton"><a class="a2" href="passengers.php">Users</a></li>
    <li><a href="airplanes.php">Airplanes</a></li>
    <li><a href="flights.php">Flights</a></li>
    <li><a href="aboutus.php">About Us</a></li>
    <li><a href="contactus.php">Contact Us</a></li>
    </ul>
</nav>
    <?php
    include "db.php";
    ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Sex</th>
            <th>Address</th>
            <th>Role</th>
            <th colspan=2>Actions</th>
        </tr>
    <?php
    $passengers = mysqli_query($conn, "SELECT * FROM users");
    while($row = mysqli_fetch_assoc($passengers)){
        ?>
        <tr class="tr">
        <td class="td"><?= $row['user_id'] ?></td>
        <td class="td"><?= $row['name'] ?></td>
        <td class="td"><?= $row['age'] ?></td>
        <td class="td"><?= $row['sex'] ?></td>
        <td class="td"><?= $row['address'] ?></td>
        <td class="td"><?= $row['user_type'] ?></td>
        <td class="edit"><a name = "edit" href="update.php?user_id=<?=$row['user_id']?>">🖋</a></td>
        <td class="del"><a href="delete.php?user_id=<?=$row['user_id']?>" onclick
        ="return confirm('Delete this user?')">🗑</a></td>
        <?php } ?>
    </tr>
    </table>
</body>
</html>