<?php
session_start();

// Only a logged-in student may see this page
if (!isset($_SESSION['student'])) {
    header('Location: login.php');
    exit;
}

$student = $_SESSION['student'];

// Available courses (stored in the PHP code, no database needed)
$courses = [
   ['code' => 'WEB101', 'name' => 'Web Applications', 'instructor' => 'Dr. Yousef Otoum', 'day' => 'Sunday',  'time' => '10:00', 'hours' => 3],
    ['code' => 'EHK101', 'name' => 'ETHICAL HACKING', 'instructor' => 'Dr. mohamed Ahed', 'day' => 'Sunday', 'time' => '12:00',   'hours'=> 3],
    ['code' => 'DB102',  'name' => 'Database Systems',  'instructor' => 'Dr. Ahmad Khalid',  'day' => 'Monday',  'time' => '11:00', 'hours' => 3],
    ['code' => 'NET103', 'name' => 'Computer Networks', 'instructor' => 'Dr. Sara Emad',   'day' => 'Tuesday', 'time' => '09:00', 'hours' => 3],
    ['code' => 'AI104',  'name' => 'Artificial Intelligence', 'instructor' => 'Dr. Ali Nasser', 'day' => 'Wednesday', 'time' => '14:00', 'hours' => 3],
    ['code' => 'ML105',  'name' => 'Machine Learning',  'instructor' => 'Dr. Lina Mohamed',   'day' => 'Thursday',  'time' => '13:00', 'hours' => 3],
    ['code' => 'SE106',  'name' => 'Software Engineering',  'instructor' => 'Dr. Omar Hashem',   'day' => 'Friday',  'time' => '10:00', 'hours' => 3],
    ['code' => 'ALG202',  'name' => 'Data Structure',  'instructor' => 'Dr. Noor Ibrahim',   'day' => 'Monday',  'time' => '09:00', 'hours' => 3],
    ['code' => 'OS201',  'name' => 'Operating Systems',  'instructor' => 'Dr. Sami Zaid',   'day' => 'Wednesday',  'time' => '11:00', 'hours' => 3],
    ['code' => 'web202',  'name' => 'Web Desigen',  'instructor' => 'Dr. Fadi Qasem',   'day' => 'Friday',  'time' => '13:00', 'hours' => 3],
];
$maxHours = 15;

// Selected course codes live in the session
if (!isset($_SESSION['registered'])) {
    $_SESSION['registered'] = [];
}

// Find a course by its code (returns null when the code does not exist)
function findCourse(array $courses, string $code): ?array
{
    foreach ($courses as $course) {
        if ($course['code'] === $code) {
            return $course;
        }
    }
    return null;
}

// Handle "Register" and "Drop" (POST) then redirect so a refresh does not resubmit the form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'register';
    $code   = trim($_POST['course_code'] ?? '');
    $course = findCourse($courses, $code);

    // Hours of the courses already registered
    $usedNow = 0;
    foreach ($_SESSION['registered'] as $c) {
        $usedNow += findCourse($courses, $c)['hours'];
    }

    if ($course === null) {
        $_SESSION['flash'] = ['error', 'This course does not exist.'];
    } elseif ($action === 'drop') {
        if (in_array($code, $_SESSION['registered'], true)) {
            // Remove the code and re-number the array so the for loop still works
            $_SESSION['registered'] = array_values(array_diff($_SESSION['registered'], [$code]));
            $_SESSION['flash'] = ['success', $course['name'] . ' (' . $code . ') was dropped.'];
        } else {
            $_SESSION['flash'] = ['error', $code . ' is not in your registered courses.'];
        }
    } elseif (in_array($code, $_SESSION['registered'], true)) {
        $_SESSION['flash'] = ['error', $code . ' is already registered.'];
    } elseif ($usedNow + $course['hours'] > $maxHours) {
        $_SESSION['flash'] = ['error', 'You cannot register ' . $code . ': the limit is ' . $maxHours . ' credit hours.'];
    } else {
        $_SESSION['registered'][] = $code;
        $_SESSION['flash'] = ['success', $course['name'] . ' (' . $code . ') was registered.'];
    }
    header('Location: dashboard.php');
    exit;
}

// Show the one-time message, then clear it
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Summary numbers
$registered     = $_SESSION['registered'];
$registeredCount = count($registered);
$usedHours = 0;
foreach ($registered as $code) {
    $usedHours += findCourse($courses, $code)['hours'];
}
$availableHours = $maxHours - $usedHours;

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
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
.navbar h2 { margin: 0; font-size: 24px; }
.navbar span { color: #ca3416; }
.navbar a {
    margin-left: 20px;
    text-decoration: none;
    color: #b33808;
    font-size: 14px;
    font-weight: bold;
}

main { width: 960px; max-width: 90%; margin: 30px auto 0; }

section, .card {
    background: white;
    border-radius: 12px;
    padding: 20px 26px;
    margin-bottom: 20px;
    box-shadow: 0 6px 18px #e8cdcc;
}
h1 { margin: 0 0 6px; font-size: 28px; }
h2 { margin: 0 0 12px; font-size: 20px; }
p { margin: 6px 0; }
.muted { color: #a07271; }

table { width: 100%; border-collapse: collapse; }
th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #f0dcd8; font-size: 14px; }
th { color: #502020; }
td.empty { color: #a07271; text-align: center; }

button {
    padding: 8px 18px;
    background-color: #bf3a19;
    color: white;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
}
button.drop { background-color: #8a8a8a; }
        button:disabled { background-color: #e8cdcc; cursor: not-allowed; }

.msg { padding: 10px 12px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; }
.msg.success { background: #e6f4ea; border: 1px solid #b7dfc2; color: #1d6b34; }
.msg.error   { background: #fdecea; border: 1px solid #f5b5ae; color: #a12a1d; }

footer { text-align: center; margin: 40px 0 20px; color: #af8787; font-size: 12px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>🎓 Renad's University <span>Portal</span></h2>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
    </div>

    <main>
        <?php if ($flash): ?>
            <div class="msg <?= e($flash[0]) ?>" role="status"><?= e($flash[1]) ?></div>
        <?php endif; ?>

        <div class="card">
            <h1>Welcome, <?= e($student['name']) ?>! 👨‍🎓</h1>
            <p class="muted">Manage your semester courses and academic progress.</p>
            <p><strong>Student ID:</strong> <?= e($student['id']) ?> &nbsp;&nbsp; <strong>Email:</strong> <?= e($student['email']) ?></p>
        </div>

        <section>
            <h2>Semester Summary</h2>
            <p><strong>Registered Courses: <?= $registeredCount ?></strong></p>
            <p><strong>Credit hours: <?= $usedHours ?>/<?= $maxHours ?></strong></p>
            <p><strong>Hours available: <?= $availableHours ?></strong></p>
        </section>

        <section>
            <h2>📚 My Registered Courses</h2>
            <table>
                <thead>
                    <tr><th>Code</th><th>Course</th><th>Instructor</th><th>Day</th><th>Time</th><th>Hours</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php if ($registeredCount === 0): ?>
                    <tr><td class="empty" colspan="7">No courses registered yet.</td></tr>
                <?php else: ?>
                    <?php for ($i = 0; $i < $registeredCount; $i++): ?>
                        <?php $c = findCourse($courses, $registered[$i]); ?>
                        <tr>
                            <td><?= e($c['code']) ?></td>
                            <td><?= e($c['name']) ?></td>
                            <td><?= e($c['instructor']) ?></td>
                            <td><?= e($c['day']) ?></td>
                            <td><?= e($c['time']) ?></td>
                            <td><?= (int) $c['hours'] ?></td>
                            <td>
                                <form method="post" action="dashboard.php">
                                    <input type="hidden" name="action" value="drop">
                                    <input type="hidden" name="course_code" value="<?= e($c['code']) ?>">
                                    <button type="submit" class="drop">Drop</button>
                                </form>
                            </td>
                        </tr>
                    <?php endfor; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>➕ Available Courses</h2>
            <p class="muted">Choose up to <?= $maxHours ?> credit hours.</p>
            <table>
                <thead>
                    <tr><th>Code</th><th>Course</th><th>Instructor</th><th>Day</th><th>Time</th><th>Hours</th><th>Action</th></tr>
                </thead>
                <tbody>
                <?php foreach ($courses as $course): ?>
                    <?php
                        $already  = in_array($course['code'], $registered, true);
                        $tooMany  = !$already && ($usedHours + $course['hours'] > $maxHours);
                    ?>
                    <tr>
                        <td><strong><?= e($course['code']) ?></strong></td>
                        <td><?= e($course['name']) ?></td>
                        <td><?= e($course['instructor']) ?></td>
                        <td><?= e($course['day']) ?></td>
                        <td><?= e($course['time']) ?></td>
                        <td><?= (int) $course['hours'] ?></td>
                        <td>
                            <form method="post" action="dashboard.php">
                                <input type="hidden" name="action" value="register">
                                <input type="hidden" name="course_code" value="<?= e($course['code']) ?>">
                                <button type="submit" <?= ($already || $tooMany) ? 'disabled' : '' ?>><?= $already ? 'Registered' : ($tooMany ? 'Limit reached' : 'Register') ?></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section>
            <h2>📊 My Grades</h2>
            <table>
                <thead><tr><th>Code</th><th>Course</th><th>Midterm</th><th>Final</th><th>Total</th></tr></thead>
                <tbody><tr><td class="empty" colspan="5">No grades have been published yet.</td></tr></tbody>
            </table>
        </section>
    </main>

    <footer>University Student Portal — Web Programming Lab</footer>
</body>
</html>
