<?php
    session_start();
    require_once('dbconnect.php');
    //get parameters for query 
    $user = $_SESSION["currUser"];
    $weight = filter_input(INPUT_GET,'weight');
    $exercise = filter_input(INPUT_GET,'exercise');    
    $muscle_group =     filter_input(INPUT_GET,'muscle_group');
    $table_name = ($muscle_group == "lower") ? 'lower_lift' : (($score == "upper") ? 'upper_lift' : 'core_lift');

    //make query 
    $query = "INSERT INTO `{$table_name}` (`user`, `weight`, `exercise_name`) 
            VALUES (:username,:weight,:exercise)";
    $statement = $db->prepare($query);
    $statement->bindValue(':username', $user);
    $statement->bindValue(':weight', $weight);
    $statement->bindValue(':exercise', $exercise);
    $statement->execute();    
    $statement->closeCursor();    
      
    if($table_name == "lower_lift"){
        header('Location: statPages/lowerStats.php');
    }elseif($table_name == "upper_lift"){
        header('Location: statPages/upperStats.php');
    }elseif($table_name == "core_lift"){
        header('Location: statPages/coreStats.php');
    }
       
?>