<?php

namespace App\Models;

use PDO;

/**
 * Post model
 *
 */
class InventarioModel extends \Core\Model
{

    public static $id;
    public static $search;
    public static $barras;
    public static $error;



    
    public static function buscarProductoBarras()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM inventario WHERE codigo=?");
            $stmt->execute([self::$barras]); 
            $inventario = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $inventario;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }


    public static function obtener()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT SUM(i.recepcionado) AS total_recibido, SUM(i.entregado) AS total_entregado, COUNT(*) AS total, s.nombre AS sucursal, a.nombre AS almacen, p.clave,p.nombre AS producto,i.* 
            FROM inventario i, recepciones r, productos p, sucursales s, almacenes a 
            WHERE i.id_producto = p.id AND 
            i.id_sucursal = s.id AND 
            i.id_almacen = a.id AND 
            i.id_recepcion = r.id AND 
            r.estado <> 'BORRADOR' 
            GROUP BY producto, peso, medida, sucursal, almacen;");
            
            $stmt->execute([]); 
            $recepciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $recepciones;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }



    public static function historial()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM movimientos");
            $stmt->execute([]); 
            $recepciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $recepciones;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }


 
	
}
