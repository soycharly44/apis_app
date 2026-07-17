<?php

namespace App\Models;

use PDO;

/**
 * Post model
 *
 */
class EntregaModel extends \Core\Model
{

    public static $id;
    public static $search;
    public static $estado;
    public static $barras;
    public static $id_usuario;
    public static $id_sucursal;
    public static $id_almacen;
    public static $almacen;
    public static $sucursal;
    public static $proveedor;
    public static $accion;
    public static $datos;
    public static $orden;
    public static $error;



     
     public static $interno;
     
     public static $cliente;
     public static $prevista;
     public static $documento;
     public static $politica_envio;
     public static $nota;
     public static $operador;
     public static $transporte;
     public static $bloqueado;
     public static $placas;
     public static $eco;
     public static $id_direccion;
     public static $id_proveedor;

     
     public static $id_inventario;
     
     public static $operacion;
     public static $destino;
     public static $origen;
     public static $entrega;
     

     

     public static $desde;
     public static $hasta;
     
     
     public static $producto;
     public static $id_producto;
     public static $po;
     public static $peso;
     public static $medida;
     public static $serial;
     public static $precio;
     public static $pedimento;
     public static $demanda;
     

     
     
     public static $responsable;
     public static $table_name="entregas";
     public static $vtable_name="entregas";
     public static $v_entregas_productos="v_entregas_productos";
     public static $table_name_entregas_productos = "entregas_productos";
     public static $id_entregas_productos;


     public static $folio;

     public static $condicion_fecha;
     public static $condicion_proveedor;
     public static $condicion_almacen;

     
     

     public static $scan;


     
     public static $bl;
     public static $numero;
     public static $peso_bruto;
     public static $codigo;
     public static $partida;
     public static $lote;
     public static $sap;
     public static $referencia;
     public static $division;
     public static $especificacion;

     public static $mensaje;
     public static $result;



    public static function obtenerbyId()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT e.*, (SELECT nombre FROM usuarios WHERE id = e.id_responsable) AS responsable,(SELECT nombre FROM proveedores WHERE id = e.id_proveedor) AS proveedor,(SELECT nombre FROM sucursales WHERE id = e.id_sucursal) AS sucursal,(SELECT nombre FROM almacenes WHERE id = e.id_almacen) AS almacen, (SELECT COUNT(*) FROM inventario WHERE id_entrega = e.id) AS total, (SELECT COUNT(*) FROM inventario WHERE id_entrega = e.id AND entregado = 1) as total_scaneados,(SELECT CONCAT(nombre, ' ',apellidos) as operador FROM operadores WHERE id = e.id_operador) AS operador, (SELECT nombre FROM transportes WHERE id = e.id_transporte) AS transporte FROM entregas e WHERE e.id=?");
            $stmt->execute([self::$id]); 
            $entrega = $stmt->fetch(PDO::FETCH_ASSOC);

            return $entrega;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
    


    public static function obtenerbyProductos()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT i.*, p.nombre AS producto FROM inventario i, productos p WHERE i.id_entrega=? AND i.id_producto = p.id");
            $stmt->execute([self::$id]); 
            $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $productos;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }



    public static function obtener()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT e.*, (SELECT nombre FROM proveedores WHERE id= e.id_proveedor) AS proveedor, (SELECT nombre FROM sucursales WHERE id= e.id_sucursal) AS sucursal, (SELECT nombre FROM almacenes WHERE id= e.id_almacen) AS almacen, (SELECT CONCAT(nombre, ' ',apellidos) as operador FROM operadores WHERE id = e.id_operador) AS operador, (SELECT nombre FROM transportes WHERE id = e.id_transporte) AS transporte FROM entregas e WHERE e.estado=? AND e.id_sucursal=?");
            $stmt->execute([self::$estado,self::$id_sucursal]); 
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

            $stmt = $db->prepare("SELECT e.*, (SELECT nombre FROM proveedores WHERE id= e.id_proveedor) AS proveedor, (SELECT nombre FROM sucursales WHERE id= e.id_sucursal) AS sucursal, (SELECT nombre FROM almacenes WHERE id= e.id_almacen) AS almacen FROM entregas e WHERE e.orden LIKE ? AND e.estado=? AND e.id_sucursal =?");
            $stmt->execute(["%".self::$search."%",self::$estado, self::$id_sucursal]); 
             
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return $result;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }




    public static function scan()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM inventario WHERE codigo=? AND id_entrega = ?");
            $stmt->execute([self::$barras,self::$id]); 
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if($producto){
                
                self::$id_inventario = $producto['id'];


                $fecha_entregado = date('Y-m-d');
                $stmt = $db->prepare("UPDATE inventario SET entregado = ?, fecha_entregado = ? WHERE id=? AND id_entrega=?");
                $stmt->execute([1, $fecha_entregado, self::$id_inventario,self::$id]); 


                $stmt = $db->prepare('SELECT e.*,(SELECT nombre FROM proveedores WHERE id = e.id_proveedor) AS proveedor, (SELECT CONCAT(clave,"-",nombre) AS sucursal FROM sucursales WHERE id = e.id_sucursal) AS sucursal, (SELECT CONCAT(clave,"-",nombre) AS almacen FROM almacenes WHERE id = e.id_almacen) AS almacen FROM entregas e WHERE e.id = ?');
            $stmt->execute([self::$id]); 
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $borrador = false;

            if($result){

                
                self::$id = $result['id'];
                self::$id_sucursal = $result['id_sucursal'];
                self::$sucursal = $result['sucursal'];
                self::$proveedor = $result['proveedor'];
                self::$id_almacen = $result['id_almacen'];
                self::$almacen = $result['almacen'];
                self::$orden = $result['orden'];

                


                $stmt = $db->prepare('SELECT * FROM inventario WHERE id = ?');
                $stmt->execute([self::$id_inventario]); 
                $result = $stmt->fetch(PDO::FETCH_ASSOC);


                self::$id_producto = $result['id_producto'];
                self::$bl = $result['bl'];
                self::$numero = $result['numero'];
                self::$po = $result['po'];
                self::$pedimento = $result['pedimento'];
                self::$peso = $result['peso'];
                self::$peso_bruto = $result['peso_bruto'];
                self::$medida = $result['medida'];
                self::$codigo = $result['codigo'];
                self::$partida = $result['partida'];
                self::$lote = $result['lote'];
                self::$sap = $result['sap'];
                self::$referencia = $result['referencia'];
                self::$division = $result['division'];
                self::$especificacion = $result['especificacion'];


                self::$scan = 1;
                                                
                // self::$id_inventario = $db->lastInsertId();
                self::$operacion = 'Entrega ESCANEO PRODUCTO - '.self::$scan;
                self::$origen = self::$proveedor;
                self::$destino = self::$sucursal.' / '.self::$almacen; 
                self::$entrega = self::$scan;
                self::addHistorial();


                self::$accion = 'ENTREGA / ESCANEO PRODUCTO - '.self::$scan;
                self::$datos = self::$orden.' / ID:'.self::$id_producto.'BL:'.self::$bl.'PO:'.self::$po.'PEDIMENTO:'.self::$pedimento.'PESO:'.self::$peso.'CODIGO:'.self::$codigo ;
                self::agregarLog();


                                                    
                                                
                                                

                                                
            }
               



                   /* $stmt = $db->prepare("UPDATE `inventario` SET entregado = ? WHERE id=?");
                    $stmt->execute([1, $id_producto]); 
                    */


                    self::$estado = 'ACTUALIZADO'; 
                                               
                
                
            }else{
                     self::$estado = 'NOPRODUCTO'; 
            }

            
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }




    public static function addProductoEntrega()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM productos WHERE barras=?");
            $stmt->execute([self::$barras]); 
            $producto = $stmt->fetch(PDO::FETCH_ASSOC);

            if($producto){
                
                $id_producto = $producto['id'];
                $stmt = $db->prepare("SELECT * FROM entregas_productos WHERE id_recepcion=? AND id_producto=?");
                $stmt->execute([self::$id,$id_producto]); 
                $result = $stmt->fetch(PDO::FETCH_ASSOC);

                if($result){
                    //Existe el producto en recepción, se agrega al scanner
                    $stmt = $db->prepare("INSERT INTO `entregas_productos_scanner` ( `id_entrega`, `id_producto`,  `id_usuario`) VALUES ( ?,?,?)");
                    $stmt->execute([self::$id, $id_producto, self::$id_usuario]); 
                    self::$estado = 'ACTUALIZADO'; 
                                               
                }else{
                    //No existe el producto en la recepcion, se agrega

                    $stmt = $db->prepare("INSERT INTO `entregas_productos` ( `id_recepcion`, `id_producto`,  `demanda`) VALUES ( ?,?,?)");
                    $result = $stmt->execute([self::$id, $id_producto, 1]);
                    if($result){

                        $stmt = $db->prepare("INSERT INTO `entregas_productos_scanner` ( `id_recepcion`, `id_producto`,  `id_usuario`) VALUES ( ?,?,?)");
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


/*

    public static function changeEstado()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("UPDATE entregas SET estado=? WHERE id=? ");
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

*/



    public static function changeEstado()
    {
        
        try {

            $db = static::getDB();

            $stmt = $db->prepare('SELECT e.*,(SELECT nombre FROM proveedores WHERE id = e.id_proveedor) AS proveedor, (SELECT CONCAT(clave,"-",nombre) AS sucursal FROM sucursales WHERE id = e.id_sucursal) AS sucursal, (SELECT CONCAT(clave,"-",nombre) AS almacen FROM almacenes WHERE id = e.id_almacen) AS almacen FROM entregas e WHERE e.id = ?');
            $stmt->execute([self::$id]); 
            $result = $stmt->fetch(PDO::FETCH_ASSOC);


            if($result){

                
                
                self::$id_sucursal = $result['id_sucursal'];
                self::$sucursal = $result['sucursal'];
                self::$proveedor = $result['proveedor'];
                self::$id_almacen = $result['id_almacen'];
                self::$almacen = $result['almacen'];
                self::$orden = $result['orden'];

                $estado = $result['estado'];

                

            }


              if(self::$estado == 'VALIDADO'){

                $stmt = $db->prepare('SELECT COUNT(*) total FROM inventario WHERE id_entrega = ?');
                $stmt->execute([self::$id]); 
                $registro = $stmt->fetch(PDO::FETCH_ASSOC);
                $total = $registro['total'];
                

                $stmt = $db->prepare('SELECT COUNT(*) totalentrega FROM inventario WHERE id_entrega = ? AND entregado = ? AND bloqueado = ?');
                $stmt->execute([self::$id,1,0]); 
                $registro = $stmt->fetch(PDO::FETCH_ASSOC);
                $total_entrega = $registro['totalentrega'];


                if($total == $total_entrega){


                    $stmt = $db->prepare("UPDATE entregas SET estado = ? WHERE id=? ");
                    $stmt->execute([self::$estado, self::$id]); 
        
                   

                        self::$accion = 'ENTREGA / ESTADO';
                        self::$datos = self::$orden.' / '.$estado;
                        self::agregarLog();

                    //echo "OK";
                    return true;


                }else{

                    //echo "NOT_COMPLETE_SCAN";
                    return false;

                }

            }else if(self::$estado == 'CANCELADO') {


                    $stmt = $db->prepare("UPDATE entregas SET estado = ? WHERE id=? ");
                    $stmt->execute([self::$estado, self::$id]); 

                    $stmt = $db->prepare('UPDATE inventario SET entregado =?, bloqueado = ? WHERE id_entrega = ?');
                    $stmt->execute([0,0,self::$id]); 
        
                    
                    //echo "OK";
                    return true;
                
            }else{


                $stmt = $db->prepare("UPDATE entregas SET estado = ? WHERE id=? ");
                    $stmt->execute([self::$estado, self::$id]); 
        
                    
                    //echo "OK";
                    return true;


            }

           

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        
    }



     public static function addHistorial()
    {
        $db = static::getDB();
        
        $db = static::getDB();
        $stmt = $db->prepare("INSERT INTO historial (
            id_producto,
            bl,
            numero,
            po,
            pedimento,
            peso,
            peso_bruto,
            medida,
            codigo,
            partida,
            lote,
            sap,
            referencia,
            division,
            especificacion,
            user_created,
            id_sucursal,
            id_almacen,
            operacion,
            origen,
            destino,
            entrega) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
       
           $stmt->execute([
            self::$id_producto,
            self::$bl,
            self::$numero,
            self::$po,
            self::$pedimento,
            self::$peso,
            self::$peso_bruto,
            self::$medida,
            self::$codigo,
            self::$partida,
            self::$lote,
            self::$sap,
            self::$referencia,
            self::$division,
            self::$especificacion,
        self::$id_usuario,//$_SESSION['altacargo']['id'],
        self::$id_sucursal,
        self::$id_almacen,
        self::$operacion,
        self::$origen,
        self::$destino,
        self::$entrega]);

    }



    public static function agregarLog()
    {
        
        try {
               $db = static::getDB();
               
                $stmt = $db->prepare("INSERT INTO log ( user_created, accion, datos, id_sucursal, id_almacen ) VALUES ( ?,?,?,?,?)");
                $stmt->execute([self::$id_usuario, self::$accion, self::$datos,self::$id_sucursal, self::$id_almacen]); 
            
               

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        
    }
 
	
}
