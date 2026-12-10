<?php

namespace Models;

use Exception;
use PDO;

class Theme extends Database{

    function getAll()
    {
        $sql = "SELECT * FROM `theme`";
        $QueryExecute = $this->db->prepare($sql);
        $QueryExecute->execute();
        return $QueryExecute->fetchAll();
    }
}