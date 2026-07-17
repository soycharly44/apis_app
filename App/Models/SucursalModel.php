<?php

namespace App\Models;

use PDO;

/**
 * Post model
 *
 */
class SucursalModel extends \Core\Model
{

    public static $id;
    public static $search;
    public static $error;

    
    public static function obtener()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM sucursales;");
            $stmt->execute([]); 
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $result;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }



   


 
	
}
