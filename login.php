<?php 
session_start();
include 'header.php'; 
?>

<style>

    body{
        background: linear-gradient(135deg, #4f46e5, #111827);
    }

    .login-container{
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-card{
        background: white;
        border-radius: 25px;
        overflow: hidden;
        border: none;
    }

    .login-left{
        background: linear-gradient(135deg, #111827, #1f2937);
        color: white;
        padding: 60px 40px;
        height: 100%;
    }

    .login-left h1{
        font-size: 42px;
        font-weight: bold;
    }

    .login-right{
        padding: 50px;
    }

    .form-control{
        border-radius: 12px;
        padding: 12px;
    }

    .btn-login{
        background: #facc15;
        border: none;
        padding: 12px;
        border-radius: 12px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-login:hover{
        background: #111827;
        color: white;
    }

    .bus-icon{
        font-size: 70px;
        color: #facc15;
    }

</style>

<div class="container login-container">

    <div class="col-lg-10">

        <div class="card shadow-lg login-card">

            <div class="row g-0">

                <!-- LEFT SIDE -->
                <div class="col-md-6">

                    <div class="login-left d-flex flex-column justify-content-center">

                        <div class="text-center">

                            <div class="bus-icon">
                                🚌
                            </div>

                            <h1 class="mt-3">
                                Welcome Back
                            </h1>

                            <p class="mt-4">
                                Login to reserve bus tickets quickly and safely.
                            </p>

                            <hr class="bg-light">

                            <p>
                                ✔ Fast Reservations
                            </p>

                            <p>
                                ✔ Comfortable Travel
                            </p>

                            <p>
                                ✔ Online Payments
                            </p>

                        </div>

                    </div>

                </div>

                <!-- RIGHT SIDE -->
                <div class="col-md-6">

                    <div class="login-right">

                        <h2 class="mb-4 text-center">
                            Login Account
                        </h2>

                        <!-- Display Errors -->
                        <?php if (isset($_SESSION['errors']) && count($_SESSION['errors']) > 0): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php foreach ($_SESSION['errors'] as $error): ?>
                                    <p class="mb-1"><strong>✗</strong> <?php echo htmlspecialchars($error); ?></p>
                                <?php endforeach; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                            <?php unset($_SESSION['errors']); ?>
                        <?php endif; ?>

                        <form action="login_process.php" method="POST">

                            <!-- Email -->
                            <div class="mb-3">

                                <label>Email Address</label>

                                <input type="email"
                                name="email"
                                class="form-control"
                                placeholder="Enter your email"
                                required>

                            </div>

                            <!-- Password -->
                            <div class="mb-4">

                                <label>Password</label>

                                <input type="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter password"
                                required>

                            </div>

                            <!-- Remember -->
                            <div class="d-flex justify-content-between mb-4">

                                <div>
                                    <input type="checkbox">
                                    Remember Me
                                </div>

                                <a href="#" class="text-decoration-none">
                                    Forgot Password?
                                </a>

                            </div>

                            <!-- Button -->
                            <button type="submit"
                            class="btn btn-login w-100">

                                Login

                            </button>

                            <!-- Register -->
                            <div class="text-center mt-4">

                                Don't have an account?

                                <a href="register.php"
                                class="text-decoration-none fw-bold">

                                    Register 

                                </a>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include 'footer.php'; ?>