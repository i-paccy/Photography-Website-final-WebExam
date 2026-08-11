<?php
include "connect.php";
$result = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Bookings | IP Lab</title>
<style>
body{
    font-family:Arial, Helvetica, sans-serif;
    background:#111;
    color:white;
}
h2{
    text-align:center;
    color:gold;
    margin-top:30px;
}
table{
    width:95%;
    margin:30px auto;
    border-collapse:collapse;
    background:#1b1b1b;
}
th,td{
    border:1px solid #444;
    padding:12px;
    text-align:center;
}
th{
    background:gold;
    color:black;
}
a{
    color:gold;
    text-decoration:none;
    font-weight:bold;
}
.btn{
    display:block;
    width:220px;
    margin:20px auto;
    text-align:center;
    background:gold;
    color:black;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}
</style>
</head>
<body>

<h2>All Event Bookings</h2>

<table>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Event</th>
    <th>Date</th>
    <th>Package</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['event_type']; ?></td>
    <td><?php echo $row['event_date']; ?></td>
    <td><?php echo $row['package']; ?></td>
    <td>
        <a href="edit_booking.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="delete_booking.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this booking?')">Delete</a>
    </td>
</tr>
<?php } ?>
</table>

<a class="btn" href="booking.php">Add New Booking</a>

</body>
</html>