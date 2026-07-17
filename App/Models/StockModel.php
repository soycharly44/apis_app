<?php

namespace App\Models;

use PDO;

/**
 * Post model
 *
 */
class StockModel extends \Core\Model
{

    public static $id;
    public static $search;
    public static $barras;
    public static $error;


    public static function buscarProductoBarras()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT i.*, (SELECT nombre FROM productos WHERE id= i.id_producto) AS producto, (SELECT nombre FROM sucursales WHERE id= i.id_sucursal) AS sucursal, (SELECT nombre FROM almacenes WHERE id= i.id_almacen) AS almacen FROM inventario i WHERE codigo=?");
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

            $stmt = $db->prepare("SELECT 
            SUM(CASE WHEN  i.recepcionado = 1 AND i.entregado = 0 THEN 1 ELSE 0 END) AS stok,
            SUM(CASE WHEN  i.recepcionado = 1 AND i.entregado = 0 AND id_entrega IS NULL THEN 1 ELSE 0 END) AS disponible,
            SUM(CASE WHEN i.id_recepcion IS NOT NULL AND id_entrega IS NULL AND i.recepcionado = 0 AND i.entregado = 0  THEN 1 ELSE 0 END) AS llegar, 
            SUM(CASE WHEN i.id_recepcion IS NOT NULL AND id_entrega IS NOT NULL AND i.recepcionado = 1 AND i.entregado = 0 THEN 1 ELSE 0 END) AS salir, 
            s.nombre AS sucursal, a.nombre AS almacen, p.nombre AS producto,i.peso,i.medida
            FROM inventario i, recepciones r, productos p, sucursales s, almacenes a 
                        WHERE i.id_producto = p.id AND 
                        i.id_sucursal = s.id AND 
                        i.id_almacen = a.id AND 
                        i.id_recepcion = r.id AND 
                        r.estado <> 'BORRADOR' AND i.id   
                            GROUP BY sucursal, almacen, producto, peso, medida;");
            $stmt->execute([]); 
            $stock = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $stock;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }


    
}
