<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    // Determine the path to login.php based on current directory
    $current_dir = basename(dirname($_SERVER['PHP_SELF']));
    $redirect_path = ($current_dir == 'shaaciye travel agence') ? 'login.php' : '../login.php';
    
    header("Location: $redirect_path");
    exit();
}
?>
