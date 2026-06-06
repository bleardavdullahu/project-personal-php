<?php
session_start();

$bookings = $_SESSION['bookings'] ?? [];
$routes = $_SESSION['routes'] ?? [];

function getRoute($routes, $id) {
    foreach ($routes as $r) {
        if ($r['id'] == $id) return $r;
    }
    return null;
}

/* STATS */
$totalTickets = count($bookings);
$totalSeats = array_sum(array_map(fn($b) => $b['seats'], $bookings));
?>

<!DOCTYPE html>
<html>
<head>
<title>Tickets</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#eef2f7;
}

/* HEADER */
.header{
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
    padding:30px 20px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

.header h1{
    margin:0;
    font-size:28px;
}

.header p{
    margin-top:5px;
    opacity:0.8;
}

/* CONTAINER */
.container{
    width:90%;
    margin:auto;
    padding:20px 0;
}

/* STATS */
.stats{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:15px;
    margin-top:-30px;
}

.stat{
    background:white;
    padding:15px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    text-align:center;
}

.stat h2{
    margin:0;
    color:#2c5364;
}

.stat p{
    margin:5px 0 0;
    color:#666;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:20px;
    margin-top:20px;
}

/* CARD */
.card{
    background:white;
    border-radius:15px;
    padding:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    transition:0.3s;
    position:relative;
}

.card:hover{
    transform:translateY(-6px);
}

/* TICKET ID */
.badge-id{
    position:absolute;
    top:12px;
    right:12px;
    background:#203a43;
    color:white;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
}

/* TITLE */
h3{
    margin-top:0;
    color:#203a43;
}

/* INFO */
.info{
    margin:6px 0;
    color:#444;
}

/* TAGS */
.tag{
    display:inline-block;
    padding:5px 10px;
    background:#f1f5f9;
    border-radius:20px;
    font-size:12px;
    margin-right:5px;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:60px;
    color:#666;
}

.empty h2{
    color:#2c5364;
}

/* BUTTON */
.back{
    display:inline-block;
    margin-top:10px;
    text-decoration:none;
    background:white;
    color:#203a43;
    padding:10px 15px;
    border-radius:10px;
    font-weight:bold;
}

.back:hover{
    background:#f1f5f9;
}

/* SEARCH BAR (UI ONLY) */
.search{
    margin-top:20px;
    text-align:center;
}

.search input{
    width:60%;
    padding:10px;
    border-radius:10px;
    border:1px solid #ccc;
}
</style>
</head>

<body>

<div class="header">
    <h1>🎫 Ticket Dashboard</h1>
    <p>Manage all your bus reservations in one place</p>

    <a class="back" href="routes.php">⬅ Back to Routes</a>
</div>

<div class="container">

<!-- STATS -->
<div class="stats">

    <div class="stat">
        <h2><?= $totalTickets ?></h2>
        <p>Total Tickets</p>
    </div>

    <div class="stat">
        <h2><?= $totalSeats ?></h2>
        <p>Total Seats Booked</p>
    </div>

    <div class="stat">
        <h2><?= count($routes) ?></h2>
        <p>Available Routes</p>
    </div>

</div>

<!-- SEARCH (UI ONLY) -->
<div class="search">
    <input type="text" placeholder="Search tickets (UI demo only)...">
</div>

<?php if (empty($bookings)): ?>

<div class="empty">
    <h2>🚫 No Tickets Found</h2>
    <p>You haven't booked any tickets yet.</p>
</div>

<?php else: ?>

<div class="grid">

<?php foreach ($bookings as $b): 
$route = getRoute($routes, $b['route_id']);
?>

<div class="card">

    <div class="badge-id">#<?= $b['id'] ?></div>

    <h3>🎟 <?= $route['name'] ?? 'Unknown Route' ?></h3>

    <p class="info">👤 Passenger: <strong><?= $b['name'] ?></strong></p>

    <p class="info">
        📍 <?= $route['from'] ?? '?' ?> → <?= $route['to'] ?? '?' ?>
    </p>

    <p class="info">
        <span class="tag">📏 <?= $route['distance'] ?? '?' ?> km</span>
        <span class="tag">💶 <?= $route['price'] ?? '?' ?> €</span>
        <span class="tag">🪑 <?= $b['seats'] ?> seats</span>
    </p>

</div>

<?php endforeach; ?>

</div>

<?php endif; ?>

</div>

</body>
</html>