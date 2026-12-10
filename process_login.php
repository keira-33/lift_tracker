<?php
    session_start();
    require_once('dbconnect.php');
    //get user and passw variables
    $username = filter_input(INPUT_GET,'username');
    $password = filter_input(INPUT_GET,'password');        
    //confirm that they match in database 

    $query = 'SELECT password
            FROM users 
            WHERE username = :username';
    $statement = $db->prepare($query);
    $statement->bindValue(':username', $username);
    $statement->execute();    
    $retrieved_password = $statement->fetch();
    $statement->closeCursor();    
    $retrieved_password = $retrieved_password['password'];

    //if they match, set session variable as user = entered user
    // if they dont match, redirect back to the login page  
    if($retrieved_password == $password){
        $_SESSION["currUser"] = $username;
        header('Location: dashboard.php');
    }else{
        // $_SESSION['error'] = "Username or password is incorrect.";
        header('Location: index.php');
    }
       
?>