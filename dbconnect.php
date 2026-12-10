<?php
    $dsn = 'mysql:host=localhost;dbname=final_project';
    $username = 'root';
    $password = '';

    try {
        $db = new PDO($dsn, $username, $password);
        // DEBUG CODE 
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // DEBUG CODE _ 
    } catch (PDOException $e) {
        $error_message = $e -> getMessage();
        include('database_error.php');
        exit();
    }

?>