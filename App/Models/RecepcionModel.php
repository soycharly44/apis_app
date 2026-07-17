<?php

namespace App\Models;

use PDO;

/**
 * Post model
 *
 */
class RecepcionModel extends \Core\Model
{

    public static $id;
    public static $search;
    public static $estado;
    public static $barras;
    public static $id_usuario;
    public static $id_sucursal;
    public static $error;
    

    public static function obtener()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT r.*, (SELECT nombre FROM proveedores WHERE id= r.id_proveedor) AS proveedor, (SELECT nombre FROM sucursales WHERE id= r.id_sucursal) AS sucursal, (SELECT nombre FROM almacenes WHERE id= r.id_almacen) AS almacen FROM recepciones r WHERE r.estado=? and r.id_sucursal = ?");
            $stmt->execute([self::$estado,self::$id_sucursal]); 
            $recepciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $recepciones;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }





    public static function scan()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM inventario WHERE codigo=? AND id_recepcion = ?");
            $stmt->execute([self::$barras,self::$id]); 
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if($producto){
                
                $id_producto = $producto['id'];
                //$id_producto = $producto['id_producto'];
                //$stmt = $db->prepare("SELECT * FROM recepciones_productos WHERE id_recepcion=? AND id_producto=?");
                //$stmt->execute([self::$id,$id_producto]); 
                //$result = $stmt->fetch(PDO::FETCH_ASSOC);

                //if($result){
                    //Existe el producto en recepción, se agrega al scanner
                    //$stmt = $db->prepare("INSERT INTO `recepciones_productos_scanner` ( `id_recepcion_producto`, `id_producto`,  `id_usuario`) VALUES ( ?,?,?)");
                    //$stmt->execute([$id_producto_recepcion, $id_producto, self::$id_usuario]); 

                    $stmt = $db->prepare("UPDATE `inventario` SET recepcionado = ? WHERE id=?");
                    $stmt->execute([1, $id_producto]); 

                    self::$estado = 'ACTUALIZADO'; 
                                               
                //}else{
                    //No existe el producto en la recepcion, se agrega
                  //  self::$estado = 'NORECEPCION';
                //}
                
            }else{
                     self::$estado = 'NOPRODUCTO'; 
            }

            
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }



    
    public static function addProductoRecepcion()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM productos WHERE barras=?");
            $stmt->execute([self::$barras]); 
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if($producto){
                
                $id_producto = $producto['id'];
                $stmt = $db->prepare("SELECT * FROM recepciones_productos WHERE id_recepcion=? AND id_producto=?");
                $stmt->execute([self::$id,$id_producto]); 
                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                if($result){
                    //Existe el producto en recepción, se agrega al scanner
                    $stmt = $db->prepare("INSERT INTO `recepciones_productos_scanner` ( `id_recepcion`, `id_producto`,  `id_usuario`) VALUES ( ?,?,?)");
                    $stmt->execute([self::$id, $id_producto, self::$id_usuario]); 
                    self::$estado = 'ACTUALIZADO'; 
                                               
                }else{
                    //No existe el producto en la recepcion, se agrega

                    $stmt = $db->prepare("INSERT INTO `recepciones_productos` ( `id_recepcion`, `id_producto`,  `demanda`) VALUES ( ?,?,?)");
                    $result = $stmt->execute([self::$id, $id_producto, 1]);
                    if($result){

                        $stmt = $db->prepare("INSERT INTO `recepciones_productos_scanner` ( `id_recepcion`, `id_producto`,  `id_usuario`) VALUES ( ?,?,?)");
                        $stmt->execute([self::$id, $id_producto, self::$id_usuario]);

                        self::$estado = 'AGREGADO';

                    }else{
                        self::$estado = 'NOAGREGADO';

                    }
                    
                    
                    
                }
                
            }else{
                     self::$estado = 'NOPRODUCTO'; 
            }
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }



    public static function changeEstado()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("UPDATE recepciones SET estado=? WHERE id=? ");
            $result = $stmt->execute([self::$estado, self::$id]);

            if($result){

               return true; 
                
            }else{
                return false; 
            }
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }



    public static function obtenerbyId()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT r.*, (SELECT nombre FROM proveedores WHERE id = r.id_proveedor) AS proveedor,(SELECT nombre FROM sucursales WHERE id = r.id_sucursal) AS sucursal,(SELECT nombre FROM almacenes WHERE id = r.id_almacen) AS almacen, (SELECT COUNT(*) FROM inventario WHERE id_recepcion = r.id) AS total, (SELECT COUNT(*) FROM inventario WHERE id_recepcion = r.id AND recepcionado = 1) as total_scaneados FROM recepciones r WHERE r.id=?");
            $stmt->execute([self::$id]); 
            $recepcion = $stmt->fetch(PDO::FETCH_ASSOC);

            return $recepcion;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }


    
    public static function obtenerbyProductos()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT i.*, p.nombre AS producto FROM inventario i, productos p WHERE i.id_recepcion=? AND i.id_producto = p.id");
            $stmt->execute([self::$id]); 
            $recepcion = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $recepcion;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }




    public static function buscar()
    {
       
        try {
           
            $db = static::getDB();

            
            $stmt = $db->prepare("SELECT r.*,(SELECT nombre FROM proveedores WHERE id= r.id_proveedor) AS proveedor, (SELECT nombre FROM sucursales WHERE id= r.id_sucursal) AS sucursal, (SELECT nombre FROM almacenes WHERE id= r.id_almacen) AS almacen FROM recepciones r WHERE r.orden LIKE ? AND r.estado=? AND r.id_sucursal =?");
            $stmt->execute(["%".self::$search."%",self::$estado, self::$id_sucursal]); 
             
            $recepciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $recepciones;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }


 
	
}
