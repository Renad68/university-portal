
<?php
session_start();

// Already logged in? Go to the dashboard
if (isset($_SESSION['student'])) {
    header('Location: dashboard.php');
    exit;
}

// Registered accounts are kept in the session (no database for this task)
if (!isset($_SESSION['users'])) {
    $_SESSION['users'] = [];
}

$name = '';
$studentNumber = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = trim(filter_input(INPUT_POST, 'full_name') ?? '');
    $studentNumber = trim(filter_input(INPUT_POST, 'student_number') ?? '');
    $email         = trim(filter_input(INPUT_POST, 'email') ?? '');
    $password      = $_POST['password'] ?? '';

    if ($name === '' || $studentNumber === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $message = 'Enter a name, student number, a valid email and a password of at least 6 characters.';
    } elseif (isset($_SESSION['users'][strtolower($email)]) || strtolower($email) === 'ahmad@example.com') {
        $message = 'This email is already registered. Please log in.';
    } else {
        // Save the new account (password is stored hashed, never as plain text)
        $_SESSION['users'][strtolower($email)] = [
            'name'     => $name,
            'id'       => $studentNumber,
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ];

        // Log the new student in and open the dashboard
        session_regenerate_id(true);
        $_SESSION['student'] = [
            'name'  => $name,
            'id'    => $studentNumber,
            'email' => $email,
        ];
        $_SESSION['registered'] = [];
        header('Location: dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>University Portal - Register</title>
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
    width: 1060px;
    max-width: 90%;
    min-height: 500px;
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
    display:-moz-groupbox; 
    font-size: 13px;
    font-weight: bold;
    margin-top: 33px;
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
.clear {
    background-color: #e8cdcc;
    color: #502020;
}
.bo {
    display: flex;
    gap: 10px;
}
.one {
    display: flex;
    gap: 10px;
}
.two {
    display: flex;
    gap: 10px;
}

.login p.error {
    background-color: #fdecea;
    border: 1px solid #f5b5ae;
    color: #a12a1d;
    padding: 10px 12px;
    border-radius: 6px;
    font-size: 14px;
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
        <div>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>
        <h2>🎓 University <span>Portal</span></h2>
    </div>
    <div class="container">
        <div class="welcome">
            <h4>UNIVERSITY STUDENT PORTAL</h4>
            <h1> Start Your Academic Journey </h1>
    <p> create your account, select your courses, and manage your academic progress. </p>
            
            <div class="icon">🎓</div>
        </div>
        <div class="login">
            <h2>Create an Account</h2>
            <p>register using your university information</p>
            <?php if ($message !== ''): ?>
                <p class="error" role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form action="register.php" method="post">
                <div class="one">
        <label>Full Name<br> <input name="full_name" placeholder="Renad Alzeitawi" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" required></label>
        
        <label>Student Number<br> <input name="student_number" type="number" placeholder="123456" value="<?= htmlspecialchars($studentNumber, ENT_QUOTES, 'UTF-8') ?>" required></label>
        </div>
        <div class="two">
        <label>Email<br> <input type="email" name="email" placeholder="example@university.edu" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" required></label>
        
        <label>Password<br> <input type="password" name="password" placeholder="Password (min 6 characters)" required></label>
        </div>
        <hr style="margin-top: 20px;">
        <div class="bo">
        <button type="submit"> submit -> </button>
        <button type="reset" class="clear"> Clear</button>
        </div>
        
    
    </form>
<p class="services">University Student Services</p>
        </div>
    </div>
    <footer>University Student Portal · Web Programming Lab</footer>
</body>
</html>
