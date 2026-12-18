<?php
session_start();

// Log out: remove the student and their courses, but keep the registered accounts
unset($_SESSION['student'], $_SESSION['registered'], $_SESSION['flash']);
session_regenerate_id(true);

header('Location: login.php');
exit;