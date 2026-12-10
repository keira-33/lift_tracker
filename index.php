<?php
    if (!isset($_SESSION['currUser'])) {
        session_start();
        header('Location: login.php');
    }else{
        header('Location: dashboard.php');
    }

?>