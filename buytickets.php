<?php
include "db.php";
$user_id4 = $_POST['user_id5'];
$flight_id4 = $_POST['foreignfid'];
$card_number = $_POST['card_number'];
$card_pin = $_POST['card_pin'];
$ticket_quantity = $_POST['ticket_quantity'];

$sql7 = "INSERT INTO tickets(user_id, flight_id, card_number, card_pin, ticket_quantity)
VALUES('$user_id4','$flight_id4','$card_number','$card_pin','$ticket_quantity');";
mysqli_query($conn, $sql7);
header("Location: viewflights.php");
?>