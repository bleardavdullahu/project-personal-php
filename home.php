<?php 
session_start();
include 'header.php'; 

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit();
}
?>

<style>

    .hero{
        background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
        url('https://images.unsplash.com/photo-1544620347-c4fd4a3d5957?q=80&w=1600&auto=format&fit=crop');
        background-size: cover;
        background-position: center;
        height: 85vh;
        border-radius: 20px;
        display: flex;
        align-items: center;
        color: white;
        padding: 50px;
    }

    .hero h1{
        font-size: 60px;
        font-weight: bold;
    }

    .hero p{
        font-size: 20px;
        margin-top: 20px;
    }

    .search-box{
        background: white;
        padding: 30px;
        border-radius: 20px;
        margin-top: -70px;
        position: relative;
        z-index: 10;
    }

    .destination-card{
        border: none;
        border-radius: 18px;
        overflow: hidden;
        transition: 0.3s;
    }

    .destination-card:hover{
        transform: translateY(-8px);
    }

    .destination-card img{
        height: 220px;
        object-fit: cover;
    }

    .price{
        color: #16a34a;
        font-weight: bold;
        font-size: 20px;
    }

    .section-title{
        font-weight: bold;
        margin-bottom: 30px;
    }

</style>

<!-- HERO -->
<div class="hero shadow">

    <div>
        <h1>
            Travel Easy With BusTicket 🚌
        </h1>

        <p>
            Reserve your bus tickets online quickly, safely and comfortably.
        </p>

        <a href="tickets.php" class="btn btn-warning btn-lg mt-3">
            Book Ticket Now
        </a>
    </div>

</div>

<!-- SEARCH -->
<div class="search-box shadow-lg">

    <form action="reserve.php" method="GET">

        <div class="row g-3">

            <div class="col-md-4">
                <label>From</label>
                <input type="text"
                name="from"
                class="form-control"
                placeholder="City departure"
                required>
            </div>

            <div class="col-md-4">
                <label>To</label>
                <input type="text"
                name="to"
                class="form-control"
                placeholder="Destination city"
                required>
            </div>

            <div class="col-md-2">
                <label>Date</label>
                <input type="date"
                name="date"
                class="form-control"
                required>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-warning w-100">
                    Search
                </button>
            </div>

        </div>

    </form>

</div>

<!-- POPULAR ROUTES -->
<div class="mt-5">

    <h2 class="section-title">
        Popular Routes
    </h2>

    <div class="row">

        <!-- Card -->
        <div class="col-md-4 mb-4">

            <div class="card destination-card shadow">

                <img src="https://images.unsplash.com/photo-1524492412937-b28074a5d7da?q=80&w=1200&auto=format&fit=crop">

                <div class="card-body">

                    <h4>Prishtinë → Tiranë</h4>

                    <p>
                        Comfortable daily travel with WiFi and air conditioning.
                    </p>

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="price">15€</span>

                        <a href="reserve.php?route=Prishtine-Tirane"
                        class="btn btn-dark">
                            Reserve
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <!-- Card -->
        <div class="col-md-4 mb-4">

            <div class="card destination-card shadow">

                <img src="https://images.unsplash.com/photo-1517760444937-f6397edcbbcd?q=80&w=1200&auto=format&fit=crop">

                <div class="card-body">

                    <h4>Prizren → Shkup</h4>

                    <p>
                        Fast and secure transport with modern buses.
                    </p>

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="price">12€</span>

                        <a href="reserve.php?route=Prizren-Shkup"
                        class="btn btn-dark">
                            Reserve
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <!-- Card -->
        <div class="col-md-4 mb-4">

            <div class="card destination-card shadow">

                <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?q=80&w=1200&auto=format&fit=crop">

                <div class="card-body">

                    <h4>Pejë → Ulqin</h4>

                    <p>
                        Summer travel routes available every weekend.
                    </p>

                    <div class="d-flex justify-content-between align-items-center">

                        <span class="price">18€</span>

                        <a href="reserve.php?route=Peje-Ulqin"
                        class="btn btn-dark">
                            Reserve
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- WHY CHOOSE US -->
<div class="mt-5 mb-5">

    <h2 class="section-title text-center">
        Why Choose BusTicket?
    </h2>

    <div class="row text-center">

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 p-4">

                <i class="bi bi-shield-check display-4 text-warning"></i>

                <h4 class="mt-3">Safe Travel</h4>

                <p>
                    Professional drivers and secure travel experience.
                </p>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 p-4">

                <i class="bi bi-wifi display-4 text-warning"></i>

                <h4 class="mt-3">Free WiFi</h4>

                <p>
                    Stay connected during your travel journey.
                </p>

            </div>

        </div>

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 p-4">

                <i class="bi bi-clock-history display-4 text-warning"></i>

                <h4 class="mt-3">24/7 Booking</h4>

                <p>
                    Book your tickets anytime from anywhere.
                </p>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>