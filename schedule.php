<?php
session_start();

$routes = $_SESSION['routes'] ?? [];

/* =========================
   FAKE SCHEDULE DATA
   (mund ta zëvendësosh më vonë me DB)
========================= */
$schedules = [
    1 => ["06:00", "09:00", "14:00", "17:00"],
    2 => ["07:00", "12:00", "16:00"],
    3 => ["Every 30 min"]
];

function getSchedule($routeId, $schedules) {
    return $schedules[$routeId] ?? [];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Schedule</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#eef2f7;
}

/* HEADER */
.header{
    background: linear-gradient(135deg,#1f4037,#99f2c8);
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
    opacity:0.85;
}

/* CONTAINER */
.container{
    width:90%;
    margin:auto;
    padding:20px 0;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:white;
    border-radius:15px;
    padding:18px;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

/* TITLE */
h3{
    margin-top:0;
    color:#1f4037;
}

/* INFO */
.info{
    margin:8px 0;
    color:#444;
}

/* BADGES */
.badge{
    display:inline-block;
    padding:6px 10px;
    border-radius:20px;
    background:#f1f5f9;
    margin:3px;
    font-size:12px;
}

/* TIME BOX */
.time-box{
    margin-top:10px;
}

/* NAV */
.nav{
    margin-top:10px;
}

.nav a{
    text-decoration:none;
    color:white;
    background:rgba(255,255,255,0.2);
    padding:8px 15px;
    border-radius:20px;
    margin:0 5px;
    transition:0.3s;
}

.nav a:hover{
    background:white;
    color:#1f4037;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:60px;
    color:#666;
}

.empty h2{
    color:#1f4037;
}
</style>
</head>

<body>

<div class="header">
    <h1>🕒 Bus Schedule</h1>
    <p>All departure times for available routes</p>

    <div class="nav">
        <a href="routes.php">Routes</a>
        <a href="tickets.php">Tickets</a>
    </div>
</div>

<div class="container">

<?php if (empty($routes)): ?>

<div class="empty">
    <h2>No routes found</h2>
</div>

<?php else: ?>

<div class="grid">

<?php foreach ($routes as $r): 
    $times = getSchedule($r['id'], $schedules);
?>

<div class="card">

    <h3>🚌 <?= $r['name'] ?></h3>

    <p class="info">📍 <?= $r['from'] ?> → <?= $r['to'] ?></p>

    <p class="info">
        📏 <span class="badge"><?= $r['distance'] ?> km</span>
        💶 <span class="badge"><?= $r['price'] ?> €</span>
    </p>

    <div class="time-box">
        <p class="info"><strong>Departure Times:</strong></p>

        <?php foreach ($times as $t): ?>
            <span class="badge">🕒 <?= $t ?></span>
        <?php endforeach; ?>
    </div>

</div>

<?php endforeach; ?>

</div>

<?php endif; ?>

</div>

</body>
</html>