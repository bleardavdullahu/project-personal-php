<?php

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $message = trim($_POST["message"] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = "Ju lutem plotësoni të gjitha fushat.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email i pavlefshëm.";
    } else {

        $to = "yourmail@example.com"; // 🔁 ndrysho këtu
        $subject = "Mesazh i ri nga website";

        $body = "Emri: $name\n";
        $body .= "Email: $email\n\n";
        $body .= "Mesazhi:\n$message\n";

        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";

        if (mail($to, $subject, $body, $headers)) {
            $success = "Mesazhi u dërgua me sukses!";
        } else {
            $error = "Dërgimi dështoi. Provo përsëri.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="sq">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Me</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #1f1c2c, #928dab);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container {
    width: 100%;
    max-width: 450px;
    padding: 30px;
}

.card {
    background: rgba(255, 255, 255, 0.12);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    color: white;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 28px;
}

input, textarea {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: none;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
}

textarea {
    resize: none;
    height: 120px;
}

button {
    width: 100%;
    padding: 12px;
    background: #00c6ff;
    background: linear-gradient(to right, #0072ff, #00c6ff);
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: scale(1.05);
}

.success {
    background: rgba(0,255,0,0.2);
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
    text-align: center;
}

.error {
    background: rgba(255,0,0,0.2);
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
    text-align: center;
}

.footer {
    text-align: center;
    margin-top: 10px;
    font-size: 12px;
    opacity: 0.7;
}
</style>

</head>
<body>

<div class="container">
<div class="card">

    <h2>📩 Contact Me</h2>

    <?php if ($success): ?>
        <div class="success"><?= $success ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Emri juaj" required>
        <input type="email" name="email" placeholder="Email juaj" required>
        <textarea name="message" placeholder="Shkruaj mesazhin..." required></textarea>
        <button type="submit">Dërgo Mesazhin</button>
    </form>

    <div class="footer">
        Powered by PHP Contact Form
    </div>

</div>
</div>

</body>
</html>