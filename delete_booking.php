<?php
include "connect.php";

$id = $_GET['id'];

$conn->query("DELETE FROM bookings WHERE id=$id");

header("Location: view_bookings.php");
?>