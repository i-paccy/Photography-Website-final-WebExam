<?php
include "connect.php";

if(isset($_POST['fullname'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $event_type = $_POST['event_type'];
    $event_date = $_POST['event_date'];
    $event_time = $_POST['event_time'];
    $location = $_POST['location'];
    $guests = $_POST['guests'];
    $package = $_POST['package'];
    $special_requests = $_POST['special_requests'];

    $sql = "INSERT INTO bookings(fullname,email,phone,event_type,event_date,event_time,location,guests,package,special_requests)
            VALUES(?,?,?,?,?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssssiss", $fullname, $email, $phone, $event_type, $event_date, $event_time, $location, $guests, $package, $special_requests);

    $success = $stmt->execute();

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Confirmation | IP Lab</title>
<style>
body{
    font-family:Arial, Helvetica, sans-serif;
    background:#111;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}
.box{
    background:#1b1b1b;
    padding:40px;
    border-radius:12px;
    text-align:center;
    max-width:600px;
    box-shadow:0 0 20px rgba(0,0,0,0.5);
}
h1{
    color:gold;
}
p{
    line-height:1.8;
    color:#ddd;
}
.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 30px;
    background:gold;
    color:black;
    text-decoration:none;
    font-weight:bold;
    border-radius:8px;
}
.btn:hover{
    background:white;
}
</style>
</head>
<body>

<div class="box">

<?php if($success){ ?>

    <h1>🎉 Booking Confirmed!</h1>
    <p>Dear <strong><?php echo $fullname; ?></strong>, thank you for booking your event with IP Lab.</p>
    <p>Your booking for a <strong><?php echo $event_type; ?></strong> on <strong><?php echo $event_date; ?></strong> has been successfully received.</p>
    <p>Our team will contact you within 24 hours to confirm the details.</p>

<?php } else { ?>

    <h1>❌ Booking Failed</h1>
    <p>Sorry, something went wrong while saving your booking. Please try again.</p>

<?php } ?>

<a href="booking.php" class="btn">Book Another Event</a>
<a href="view_bookings.php" class="btn">View Bookings</a>

</div>

</body>
</html>