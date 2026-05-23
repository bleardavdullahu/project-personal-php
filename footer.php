<style>
    .footer{
        background: linear-gradient(135deg, #111827, #1f2937);
        color: white;
        padding-top: 60px;
    }

    .footer h4,
    .footer h5{
        color: #facc15;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .footer p,
    .footer a{
        color: #d1d5db;
        text-decoration: none;
        transition: 0.3s;
    }

    .footer a:hover{
        color: #facc15;
    }

    .footer ul{
        list-style: none;
        padding: 0;
    }

    .footer ul li{
        margin-bottom: 12px;
    }

    .social-icons a{
        display: inline-block;
        width: 42px;
        height: 42px;
        line-height: 42px;
        text-align: center;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        margin-right: 10px;
        font-size: 18px;
        transition: 0.3s;
    }

    .social-icons a:hover{
        background: #facc15;
        color: black !important;
        transform: translateY(-4px);
    }

    .footer-bottom{
        border-top: 1px solid rgba(255,255,255,0.1);
        margin-top: 40px;
        padding-top: 20px;
        text-align: center;
        color: #9ca3af;
    }

    .route-card{
        display: inline-block;
        background: rgba(255,255,255,0.08);
        padding: 10px 15px;
        border-radius: 12px;
        margin: 6px;
        transition: 0.3s;
        font-size: 14px;
    }

    .route-card:hover{
        background: #facc15;
        color: black !important;
        transform: scale(1.05);
    }

    .book-btn{
        background: #facc15;
        color: black !important;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 13px;
        margin-left: 8px;
        font-weight: bold;
    }

    .book-btn:hover{
        background: white;
    }
</style>

<footer class="footer">

    <div class="container">

        <div class="row">

            <!-- About -->
            <div class="col-md-4 mb-4">

                <h4>🚌 BusTicket</h4>

                <p>
                    Platformë moderne për rezervimin online të biletave të autobusit.
                    Udhëtoni shpejt, sigurt dhe me komoditet në gjithë rajonin.
                </p>

                <div class="mt-4">

                    <a href="reserve.php?route=Prishtine-Tirane" class="route-card">
                        Prishtinë → Tiranë
                    </a>

                    <a href="reserve.php?route=Prizren-Shkup" class="route-card">
                        Prizren → Shkup
                    </a>

                    <a href="reserve.php?route=Peje-Ulqin" class="route-card">
                        Pejë → Ulqin
                    </a>

                    <a href="reserve.php?route=Gjakove-Durres" class="route-card">
                        Gjakovë → Durrës
                    </a>

                    <a href="reserve.php?route=Mitrovice-Podgorice" class="route-card">
                        Mitrovicë → Podgoricë
                    </a>

                    <a href="reserve.php?route=Prishtine-Tetove" class="route-card">
                        Prishtinë → Tetovë
                    </a>

                </div>

            </div>

            <!-- Navigation -->
            <div class="col-md-2 mb-4">

                <h5>Navigation</h5>

                <ul>
                    <li><a href="index.php">🏠 Home</a></li>
                    <li><a href="routes.php">🛣 Routes</a></li>
                    <li><a href="tickets.php">🎫 Tickets</a></li>
                    <li><a href="schedule.php">⏰ Schedule</a></li>
                    <li><a href="contact.php">📞 Contact</a></li>
                </ul>

            </div>

            <!-- Routes -->
            <div class="col-md-3 mb-4">

                <h5>Reserve Ticket</h5>

                <ul>

                    <li>
                        <a href="reserve.php?route=Prishtine-Tirane">
                            🚌 Prishtinë → Tiranë
                        </a>
                    </li>

                    <li>
                        <a href="reserve.php?route=Prishtine-Shkup">
                            🚌 Prishtinë → Shkup
                        </a>
                    </li>

                    <li>
                        <a href="reserve.php?route=Prizren-Ulqin">
                            🚌 Prizren → Ulqin
                        </a>
                    </li>

                    <li>
                        <a href="reserve.php?route=Peje-Durres">
                            🚌 Pejë → Durrës
                        </a>
                    </li>

                    <li>
                        <a href="reserve.php?route=Gjilan-Tetove">
                            🚌 Gjilan → Tetovë
                        </a>
                    </li>

                    <li>
                        <a href="reserve.php?route=Ferizaj-Podgorice">
                            🚌 Ferizaj → Podgoricë
                        </a>
                    </li>

                </ul>

            </div>

            <!-- Contact -->
            <div class="col-md-3 mb-4">

                <h5>Contact Info</h5>

                <p>📍 Prishtinë, Kosovo</p>
                <p>📞 +383 44 123 456</p>
                <p>✉ info@busticket.com</p>
                <p>🕒 24/7 Customer Support</p>

                <div class="social-icons mt-4">

                    <a href="#">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="#">
                        <i class="bi bi-instagram"></i>
                    </a>

                    <a href="#">
                        <i class="bi bi-twitter-x"></i>
                    </a>

                    <a href="#">
                        <i class="bi bi-youtube"></i>
                    </a>

                </div>

            </div>

        </div>

        <div class="footer-bottom">
            © <?php echo date("Y"); ?> BusTicket |
            Online Bus Reservation System |
            Developed with ❤️ in Kosovo
        </div>

    </div>

</footer>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">