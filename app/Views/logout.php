<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION = array();

    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time()-42000, '/');
    }

    session_destroy();
    header("Location: ../../public/index.php");
    exit();
?>