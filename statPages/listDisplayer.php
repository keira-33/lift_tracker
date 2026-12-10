<?php
class ListDisplayer{
    // Class properties
    private $db;
    private $lift_stats_array;
    private $table_name;

    public function __construct($table_name, $db){
        $this->table_name = $table_name;
        $this->db = $db;
        $this->lift_stats_array = $this->getStatsChart();

    }

    private function getStatsChart(){
        $query = "SELECT * FROM `{$this->table_name}` 
            WHERE user = :username 
            ORDER BY date DESC;";
        $statement = $this->db->prepare($query);
        $statement->bindValue(':username', $_SESSION["currUser"]);
        $statement->execute();    
        $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
        $statement->closeCursor(); 
        return $rows;
    }

    public function getDisplayArray(){
        return $this->lift_stats_array;
    }
}
?>