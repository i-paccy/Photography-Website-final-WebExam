<?php
include "connect.php";

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM bookings WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];

    $sql = "UPDATE bookings SET fullname=?, email=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $fullname, $email, $id);

    if($stmt->execute()){
        header("Location: view_bookings.php");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Booking | IP Lab</title>
<style>
body{
    font-family:Arial, Helvetica, sans-serif;
    background:#111;
    color:white;
}
.container{
    max-width:600px;
    margin:50px auto;
    background:#1b1b1b;
    padding:40px;
    border-radius:10px;
}
h2{
    text-align:center;
    color:gold;
}
input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:none;
    border-radius:6px;
    background:#333;
    color:white;
}
button{
    width:100%;
    padding:15px;
    background:gold;
    color:black;
    border:none;
    border-radius:8px;
    font-size:18px;
    font-weight:bold;
    cursor:pointer;
}
button:hover{
    background:white;
}
</style>
</head>
<body>

<div class="container">

<h2>Edit Booking</h2>

<form method="POST">

    <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>" required>

    <input type="email" name="email" value="<?php echo $row['email']; ?>" required>

    <button type="submit" name="update">Update Booking</button>

</form>

</div>

</body>
</html>