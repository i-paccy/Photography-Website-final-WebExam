<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Book Your Event | IP Lab</title>

<script src="script.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,Helvetica,sans-serif;
scroll-behavior:smooth;
}

body{
background:#111;
color:white;
}

/* Navigation */

nav{
background:#000;
display:flex;
justify-content:space-between;
align-items:center;
padding:20px 8%;
position:sticky;
top:0;
z-index:1000;
}

.logo{
font-size:32px;
font-weight:bold;
color:gold;
}

nav ul{
display:flex;
list-style:none;
}

nav ul li{
margin-left:30px;
}

nav ul li a{
text-decoration:none;
color:white;
font-size:17px;
transition:.3s;
}

nav ul li a:hover{
color:gold;
}

/* Hero */

.hero{
height:45vh;
background:url("https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80");
background-size:cover;
background-position:center;
display:flex;
justify-content:center;
align-items:center;
text-align:center;
position:relative;
}

.hero::before{
content:"";
position:absolute;
width:100%;
height:100%;
background:rgba(0,0,0,.65);
}

.hero-content{
position:relative;
z-index:2;
}

.hero h1{
font-size:55px;
color:gold;
margin-bottom:20px;
}

.hero p{
font-size:20px;
}

/* Booking */

.booking{
padding:80px 8%;
}

.booking h2{
text-align:center;
font-size:40px;
color:gold;
margin-bottom:15px;
}

.booking p{
text-align:center;
margin-bottom:50px;
color:#ccc;
}

form{
background:#1b1b1b;
padding:40px;
border-radius:10px;
max-width:1000px;
margin:auto;
}

.section-title{
font-size:28px;
color:gold;
margin-bottom:25px;
margin-top:20px;
}

.row{
display:flex;
gap:20px;
margin-bottom:20px;
flex-wrap:wrap;
}

.input-box{
flex:1;
display:flex;
flex-direction:column;
}

label{
margin-bottom:10px;
font-weight:bold;
}

input,
select,
textarea{

padding:15px;

border:none;

border-radius:6px;

background:#333;

color:white;

font-size:16px;

}

textarea{

height:150px;

resize:none;

}

button{
background:gold;
color:black;
padding:18px 60px;
font-size:20px;
font-weight:bold;
border:none;
border-radius:8px;
cursor:pointer;
transition:.3s;
display:block;
margin:30px auto 0;
}

button:hover{
background:white;
transform:translateY(-2px);
}

@media(max-width:768px){

nav{

flex-direction:column;

}

nav ul{

margin-top:20px;

flex-wrap:wrap;

justify-content:center;

}

nav ul li{

margin:10px;

}

.hero h1{

font-size:35px;

}

}

</style>

</head>

<body>

<nav>

<div class="logo">IP Lab</div>

<ul>

<li><a href="index.html">Home</a></li>

<li><a href="booking.php">Book Event</a></li>

<li><a href="view_bookings.php">View Bookings</a></li>

</ul>

</nav>

<section class="hero">

<div class="hero-content">

<h1>Book Your Event</h1>

<p>Reserve your photography session with IP Lab today.</p>

</div>

</section>

<section class="booking">

<h2>Photography Booking Form</h2>

<p>Please complete the form below to reserve your event.</p>

<form name="bookingForm" action="save_booking.php" method="POST" onsubmit="return validateForm()">

<h3 class="section-title">Personal Information</h3>

<div class="row">

<div class="input-box">

<label>Full Name</label>

<input type="text" name="fullname" required>

</div>

<div class="input-box">

<label>Email Address</label>

<input type="email" name="email" required>

</div>

</div>

<div class="row">

<div class="input-box">

<label>Phone Number</label>

<input type="text" name="phone" required>

</div>

<div class="input-box">

<label>Event Type</label>

<select name="event_type" required>

<option value="">Select Event</option>

<option>Wedding</option>

<option>Graduation</option>

<option>Birthday</option>

<option>Corporate Event</option>

<option>Church Event</option>

</select>

</div>

</div>

<div class="row">

<div class="input-box">

<label>Event Date</label>

<input type="date" name="event_date" required>

</div>

<div class="input-box">

<label>Event Time</label>

<input type="time" name="event_time" required>

</div>

</div>

<div class="row">

<div class="input-box">

<label>Location</label>

<input type="text" name="location" required>

</div>

<div class="input-box">

<label>Number of Guests</label>

<input type="number" name="guests" required>

</div>

</div>

<div class="row">

<div class="input-box">

<label>Package</label>

<select name="package" required>

<option>Basic Package</option>

<option>Standard Package</option>

<option>Premium Package</option>

<option>VIP Package</option>

</select>

</div>

</div>

<label>Special Requests</label>

<textarea name="special_requests"></textarea>

<button type="submit">Book My Event</button>

</form>

</section>

</body>
</html>