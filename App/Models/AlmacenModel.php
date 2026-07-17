<?php

namespace App\Models;

use PDO;

/**
 * Post model
 *
 */
class AlmacenModel extends \Core\Model
{

    public static $id;
    public static $search;
    public static $error;

    
    public static function obtener()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT A.*, S.nombre AS sucursal FROM almacenes A, sucursales S WHERE A.id_sucursal = S.id;");
            $stmt->execute([]); 
            $recepciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $recepciones;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }



    public static function buscar()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM entregas WHERE orden LIKE ?");
            $stmt->execute(["%".self::$search."%"]); 
             
            $recepciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $recepciones;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }


 
	
}
