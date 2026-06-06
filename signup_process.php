<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Get form data
    $name = trim($_POST['name'] ?? '');
    $user = trim($_POST['user'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $surname = trim($_POST['surname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Full name is required";
    }
    if (empty($user)) {
        $errors[] = "User field is required";
    }
    if (empty($username)) {
        $errors[] = "Username is required";
    }
    if (empty($surname)) {
        $errors[] = "Surname is required";
    }
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    }
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (count($errors) > 0) {
        // Store errors in session and redirect back
        $_SESSION['errors'] = $errors;
        header('Location: register.php');
        exit();
    }
    
    try {
        // Check if username already exists
        $check_query = "SELECT * FROM users WHERE username = :username OR email = :email";
        $check_stmt = $connect->prepare($check_query);
        $check_stmt->execute([
            ':username' => $username,
            ':email' => $email
        ]);
        
        if ($check_stmt->rowCount() > 0) {
            $_SESSION['errors'] = ["Username or email already exists"];
            header('Location: register.php');
            exit();
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);
        
        // Insert new user
        $insert_query = "INSERT INTO users (name, user, username, surname, email, password) 
                        VALUES (:name, :user, :username, :surname, :email, :password)";
        $insert_stmt = $connect->prepare($insert_query);
        $insert_result = $insert_stmt->execute([
            ':name' => $name,
            ':user' => $user,
            ':username' => $username,
            ':surname' => $surname,
            ':email' => $email,
            ':password' => $hashed_password
        ]);
        
        if ($insert_result) {
            // Successful registration - redirect to login
            $_SESSION['success'] = "Registration successful! Please login with your credentials.";
            header('Location: login.php');
            exit();
        } else {
            $_SESSION['errors'] = ["Registration failed. Please try again."];
            header('Location: register.php');
            exit();
        }
        
    } catch (Exception $e) {
        $_SESSION['errors'] = ["Database error: " . $e->getMessage()];
        header('Location: register.php');
        exit();
    }
} else {
    // If not POST request, redirect to register
    header('Location: register.php');
    exit();
}
?>
