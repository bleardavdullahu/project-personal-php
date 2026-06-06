<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validation
    $errors = [];
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    }
    
    if (count($errors) > 0) {
        // Store errors in session and redirect back
        $_SESSION['errors'] = $errors;
        header('Location: login.php');
        exit();
    }
    
    try {
        // Query to find user by email
        $query = "SELECT * FROM users WHERE email = :email";
        $stmt = $connect->prepare($query);
        $stmt->execute([':email' => $email]);
        
        if ($stmt->rowCount() == 0) {
            $_SESSION['errors'] = ["Email or password is incorrect"];
            header('Location: login.php');
            exit();
        }
        
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Verify password
        if (!password_verify($password, $user['password'])) {
            $_SESSION['errors'] = ["Email or password is incorrect"];
            header('Location: login.php');
            exit();
        }
        
        // Login successful - store user info in session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['logged_in'] = true;
        
        // Redirect to home page
        header('Location: home.php');
        exit();
        
    } catch (Exception $e) {
        $_SESSION['errors'] = ["Database error: " . $e->getMessage()];
        header('Location: login.php');
        exit();
    }
} else {
    // If not POST request, redirect to login
    header('Location: login.php');
    exit();
}
?>
