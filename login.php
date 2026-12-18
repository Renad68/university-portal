<?php
session_start();

// Demo account stored in the code (no database needed for this task)
$demoEmail    = 'ahmad@example.com';
$demoPassword = 'demo123';

// Student information that is saved in the session after a successful login
$demoStudent = [
    'name'  => 'Ahmad Ali',
    'id'    => '2026001',
    'email' => $demoEmail,
];

// Already logged in? Go straight to the dashboard
if (isset($_SESSION['student'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Account created on register.php (if any)
    $user = $_SESSION['users'][strtolower($email)] ?? null;

    if ($email === $demoEmail && $password === $demoPassword) {
        session_regenerate_id(true);
        $_SESSION['student'] = $demoStudent;
        $_SESSION['registered'] = [];
        header('Location: dashboard.php');
        exit;
    } elseif ($user !== null && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['student'] = ['name' => $user['name'], 'id' => $user['id'], 'email' => $user['email']];
        $_SESSION['registered'] = [];
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Incorrect email or password. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>University Portal - Login</title>
    <style>
body {
    margin: 0;
    font-family: Arial;
    background-color: #f9ebe6;
    color: #693019;
}

.navbar {
    background-color: white;
    padding: 22px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar h2 {
    margin: 0;
    font-size: 24px;
}
.navbar span {
    color: #ca3416;
}
.navbar a {
    margin-left: 20px;
    text-decoration: none;
    color: #b33808;
    font-size: 14px;
    font-weight: bold;
}

.container {
    display: flex;
    width: 960px;
    max-width: 90%;
    min-height: 444px;
    margin: 70px auto 0;
    background-color: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 15px 35px #732b2b;
}

.welcome {
    width: 50%;
    padding: 48px 42px;
    box-sizing: border-box;
    background: linear-gradient(to bottom right, #702519, #b53c24);
    color: white;
}

.welcome h4 {
    font-size: 12px;
    letter-spacing: 2px;
    color: #ffcac5;
}
.welcome h1 {
    font-size: 34px;
    margin: 10px 0 20px;
}
.welcome p {
    font-size: 16px;
}
.welcome .icon {
    font-size: 75px;
    margin-top: 40px;
}

.login {
    width: 50%;
    padding: 26px 44px;
    box-sizing: border-box;
}
.login h2 {
    font-size: 24px;
}
.login p {
    color: #a07271;
}

label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-top: 20px;
    color: #502020;
}

input {
    width: 100%;
    padding: 13px;
    margin-top: 7px;
    box-sizing: border-box;
    border: 1px solid #e8cdcc;
    border-radius: 6px;
    font-size: 14px;
}

button {
    width: 100%;
    padding: 14px;
    margin-top: 23px;
    background-color: #bf3a19;
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
}

.error {
    background-color: #fdecea;
    border: 1px solid #f5b5ae;
    color: #a12a1d;
    padding: 10px 12px;
    border-radius: 6px;
    font-size: 14px;
    margin-top: 12px;
}

.services {
    text-align: center;
    margin-top: 20px;
}

footer {
    text-align: center;
    margin-top: 100px;
    color: #af8787;
    font-size: 12px;
}
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🎓 University <span>Portal</span></h2>
        <div>
            <a href="login.html">Login</a>
            <a href="register.php">Register</a>
        </div>
    </div>
    <div class="container">
        <div class="welcome">
            <h4>UNIVERSITY STUDENT PORTAL</h4>
            <h1>Welcome Back!</h1>
            <p>Manage your courses and grades.</p>
            <div class="icon">🎓</div>
        </div>
        <div class="login">
            <h2>Student Login</h2>
            <p>Enter your student information.</p>
            <?php if ($error !== ''): ?>
                <div class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endif; ?>
            <form action="login.php" method="post">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Email Address" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required>
                <label>Password</label>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Sign In</button>
            </form>
            <p class="services">University Student Services</p>
        </div>
    </div>
    <footer>University Student Portal · Web Programming Lab</footer>
</body>
</html>