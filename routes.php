<?php
session_start();

/* ========================
   DATA
======================== */
if (!isset($_SESSION['routes'])) {
    $_SESSION['routes'] = [
        ["id"=>1,"name"=>"Kukës - Tirana","from"=>"Kukës","to"=>"Tirana","distance"=>180,"price"=>7],
        ["id"=>2,"name"=>"Kukës - Shkodër","from"=>"Kukës","to"=>"Shkodër","distance"=>140,"price"=>5],
        ["id"=>3,"name"=>"Tirana - Durrës","from"=>"Tirana","to"=>"Durrës","distance"=>35,"price"=>2]
    ];
}

if (!isset($_SESSION['bookings'])) {
    $_SESSION['bookings'] = [];
}

if (isset($_POST['book'])) {
    $_SESSION['bookings'][] = [
        "id" => rand(1000,9999),
        "route_id" => $_POST['route_id'],
        "name" => $_POST['name'],
        "seats" => $_POST['seats']
    ];
    $success = "✔ Ticket booked successfully!";
}

function getRoute($id){
    foreach($_SESSION['routes'] as $r){
        if($r['id']==$id) return $r;
    }
    return null;
}

$page = $_GET['page'] ?? 'home';
?>

<!DOCTYPE html>
<html>
<head>
<title>Bus System</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#eef2f7;
}

/* HEADER */
header{
    background: linear-gradient(135deg,#1e3c72,#2a5298);
    color:white;
    padding:25px 10px;
    text-align:center;
    box-shadow:0 4px 10px rgba(0,0,0,0.2);
}

header h1{
    margin:0;
    font-size:26px;
}

/* NAV */
.nav{
    margin-top:10px;
}
.nav a{
    color:white;
    text-decoration:none;
    margin:0 10px;
    padding:8px 15px;
    border-radius:20px;
    background:rgba(255,255,255,0.15);
    transition:0.3s;
}
.nav a:hover{
    background:white;
    color:#1e3c72;
}

/* CONTAINER */
.container{
    width:90%;
    margin:auto;
    padding:20px 0;
}

/* SUCCESS */
.success{
    background:#2ecc71;
    color:white;
    padding:12px;
    border-radius:8px;
    margin-bottom:15px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:white;
    padding:18px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}
.card:hover{
    transform:translateY(-5px);
}

/* TEXT */
.card h3{
    margin-top:0;
    color:#1e3c72;
}

/* FORM */
input,button{
    width:100%;
    padding:10px;
    margin-top:8px;
    border-radius:8px;
    border:1px solid #ddd;
}

button{
    background:#1e3c72;
    color:white;
    border:none;
    cursor:pointer;
    transition:0.3s;
}
button:hover{
    background:#2a5298;
}

/* BADGE */
.badge{
    display:inline-block;
    padding:4px 10px;
    background:#f1f1f1;
    border-radius:20px;
    font-size:12px;
}

/* TITLE */
h2{
    color:#1e3c72;
}
</style>
</head>

<body>

<header>
    <h1>🚌 Bus Management System</h1>

    <div class="nav">
        <a href="?page=home">Routes</a>
        <a href="?page=bookings">Bookings</a>
    </div>
</header>

<div class="container">

<?php if(!empty($success)): ?>
    <div class="success"><?= $success ?></div>
<?php endif; ?>

<!-- ROUTES -->
<?php if($page=='home'): ?>

<h2>Available Routes</h2>

<div class="grid">

<?php foreach($_SESSION['routes'] as $r): ?>

<div class="card">
    <h3><?= $r['name'] ?></h3>

    <p>📍 <?= $r['from'] ?> → <?= $r['to'] ?></p>
    <p>📏 <span class="badge"><?= $r['distance'] ?> km</span></p>
    <p>💶 <span class="badge"><?= $r['price'] ?> €</span></p>

    <form method="POST">
        <input type="hidden" name="route_id" value="<?= $r['id'] ?>">
        <input type="text" name="name" placeholder="Your name" required>
        <input type="number" name="seats" placeholder="Seats" required>
        <button name="book">Book Ticket</button>
    </form>
</div>

<?php endforeach; ?>

</div>

<?php endif; ?>

<!-- BOOKINGS -->
<?php if($page=='bookings'): ?>

<h2>All Bookings</h2>

<?php if(empty($_SESSION['bookings'])): ?>
<p>No bookings yet.</p>
<?php endif; ?>

<div class="grid">

<?php foreach($_SESSION['bookings'] as $b): 
$route = getRoute($b['route_id']);
?>

<div class="card">
    <h3>🎫 Booking #<?= $b['id'] ?></h3>
    <p>Name: <?= $b['name'] ?></p>
    <p>Route: <?= $route['name'] ?? 'Unknown' ?></p>
    <p>Seats: <?= $b['seats'] ?></p>
</div>

<?php endforeach; ?>

</div>

<?php endif; ?>

</div>

</body>
</html>