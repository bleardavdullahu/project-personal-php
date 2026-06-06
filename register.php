
<?php 
session_start();
include 'header.php'; 
?>

<style>
    body{
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        min-height: 100vh;
    }

    .register-card{
        border: none;
        border-radius: 20px;
        overflow: hidden;
    }

    .register-header{
        background: #4e73df;
        color: white;
        padding: 25px;
    }

    .form-control{
        border-radius: 12px;
        padding: 12px;
    }

    .btn-register{
        background: #1cc88a;
        border: none;
        border-radius: 12px;
        padding: 12px;
        font-size: 18px;
        font-weight: bold;
        transition: 0.3s;
    }

    .btn-register:hover{
        background: #17a673;
        transform: scale(1.02);
    }

    .card-body{
        padding: 35px;
    }

    label{
        font-weight: 600;
        margin-bottom: 5px;
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">

    <div class="col-md-6">
        <div class="card shadow-lg register-card">

            <div class="register-header text-center">
                <h2>Create Account</h2>
                <p class="mb-0">Fill your information below</p>
            </div>

            <div class="card-body">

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

                <!-- Display Success -->
                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>✓</strong> <?php echo htmlspecialchars($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php unset($_SESSION['success']); ?>
                <?php endif; ?>

                <form action="signup_process.php" method="POST">

                    <!-- Name -->
                    <div class="mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
                    </div>

                    <!-- User -->
                    <div class="mb-3">
                        <label>User</label>
                        <input type="text" name="user" class="form-control" placeholder="Enter user" required>
                    </div>

                    <!-- Username -->
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Choose username" required>
                    </div>

                    <!-- Surname -->
                    <div class="mb-3">
                        <label>Surname</label>
                        <input type="text" name="surname" class="form-control" placeholder="Enter surname" required>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email" required>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter password" required>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="Confirm password" required>
                    </div>

                    <!-- Button -->
                    <button type="submit" class="btn btn-register w-100">
                        Create Account
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>