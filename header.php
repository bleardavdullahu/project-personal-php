<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BusTicket</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar{
            background: linear-gradient(135deg, #111827, #1f2937);
            padding: 15px 0;
        }

        .navbar-brand{
            color: #facc15 !important;
            font-size: 28px;
            font-weight: bold;
        }

        .navbar-brand span{
            color: white;
        }

        .nav-link{
            color: #e5e7eb !important;
            margin-left: 15px;
            transition: 0.3s;
            font-weight: 500;
        }

        .nav-link:hover{
            color: #facc15 !important;
        }

        .btn-login{
            border: 1px solid #facc15;
            color: #facc15;
            border-radius: 10px;
            padding: 8px 18px;
            transition: 0.3s;
        }

        .btn-login:hover{
            background: #facc15;
            color: black;
        }

        .btn-register{
            background: #facc15;
            color: black;
            border-radius: 10px;
            padding: 8px 18px;
            font-weight: bold;
            margin-left: 10px;
            transition: 0.3s;
        }

        .btn-register:hover{
            background: white;
        }

        .user-welcome{
            color: #facc15;
            font-weight: bold;
            margin-right: 15px;
        }

        .btn-logout{
            background: #dc3545;
            color: white;
            border-radius: 10px;
            padding: 8px 18px;
            font-weight: bold;
            transition: 0.3s;
            text-decoration: none;
            border: none;
        }

        .btn-logout:hover{
            background: #c82333;
            color: white;
        }

    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow">

    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand" href="index.php">
            🚌 <span>BusTicket</span>
        </a>

        <!-- Mobile Button -->
        <button class="navbar-toggler bg-light"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav">

            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-center">

                <li class="nav-item">
                    <a class="nav-link" href="home.php">
                        <i class="bi bi-house-door"></i> Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="routes.php">
                        <i class="bi bi-signpost-split"></i> Routes
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="tickets.php">
                        <i class="bi bi-ticket-perforated"></i> Tickets
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="schedule.php">
                        <i class="bi bi-clock-history"></i> Schedule
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="contact.php">
                        <i class="bi bi-envelope"></i> Contact
                    </a>
                </li>

                <?php if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                    <!-- User logged in - show welcome and logout -->
                    <li class="nav-item">
                        <span class="user-welcome">
                            👤 <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                    </li>

                    <li class="nav-item">
                        <a href="logout.php" class="btn btn-logout">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>

                <?php else: ?>
                    <!-- User not logged in - show login and register -->
                    <!-- Login -->
                    <li class="nav-item ms-3">
                        <a href="login.php" class="btn btn-login">
                            Login
                        </a>
                    </li>

                    <!-- Register -->
                    <li class="nav-item">
                        <a href="register.php" class="btn btn-register">
                            Register
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>

    </div>

</nav>

<div class="container mt-4"></div>