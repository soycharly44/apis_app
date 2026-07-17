<?php

namespace App\Controllers;

use \Core\View;
use App\Models\EntregaModel;
use App\Config;
use Firebase\JWT\JWT;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Entregas extends \Core\Controller
{


    /**  
     * Show the index page
     *
     * @return void
     */
    public function indexAction()
    {
       
        
    }






    public function obtenerbyIdAction()
    {
        try {

        $strErrorDesc = '';
        $requestMethod = $_SERVER["REQUEST_METHOD"];

        if (strtoupper($requestMethod) == 'POST'){

            EntregaModel::$id = $_POST['id'];
            $entrega = EntregaModel::obtenerbyId();


        if($entrega){
            
            $responseData = json_encode($entrega);
            self::sendOutput(
                $responseData,
                array('Content-Type: application/json', 'HTTP/1.1 200 OK')
            );
        }else{
            $strErrorDesc = 'NO AUTORIZADO';
            self::sendOutput(
                json_encode(array('error' => $strErrorDesc)),
                array('Content-Type: application/json', 'HTTP/1.1 200 OK')
            );
        }

        }else{

            $strErrorDesc = 'Method not supported';
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );  
        }

    }
    catch (Exception $e)
        {
            $strErrorDesc = $e->errorMessage();
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );
        }
    }



    public function scanAction()
    {
        try {

        $strErrorDesc = '';
        $requestMethod = $_SERVER["REQUEST_METHOD"];

        if (strtoupper($requestMethod) == 'POST'){

            EntregaModel::$id = $_POST['id_entrega'];
            EntregaModel::$barras = trim($_POST['codigo']);
            EntregaModel::$id_usuario = $_POST['id_usuario'];
            
            EntregaModel::scan();
      
            self::sendOutput(
                json_encode(array('resultado' => EntregaModel::$estado)),
                array('Content-Type: application/json', 'HTTP/1.1 200 OK')
            );
              
        }else{

            $strErrorDesc = 'Method not supported';
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );  
        }

    }
    catch (Exception $e)
        {
            $strErrorDesc = $e->errorMessage();
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );
        }
    }



    public function addProductoRecepcionAction()
    {
        try {

        $strErrorDesc = '';
        $requestMethod = $_SERVER["REQUEST_METHOD"];

        if (strtoupper($requestMethod) == 'POST'){


            EntregaModel::$id = $_POST['id_entrega'];
            EntregaModel::$barras = $_POST['codigo'];
            EntregaModel::$id_usuario = $_POST['id_usuario'];
            
            EntregaModel::addProductoEntrega();

            self::sendOutput(
                json_encode(array('resultado' => EntregaModel::$estado)),
                array('Content-Type: application/json', 'HTTP/1.1 200 OK')
            );

        }else{

            $strErrorDesc = 'Method not supported';
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );  
        }

    }
    catch (Exception $e)
        {
            $strErrorDesc = $e->errorMessage();
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );
        }
    }



    public function changeEstadoAction()
    {
        try {

        $strErrorDesc = '';
        $requestMethod = $_SERVER["REQUEST_METHOD"];

        if (strtoupper($requestMethod) == 'POST'){


            EntregaModel::$id = $_POST['id_entrega'];
            EntregaModel::$estado = $_POST['estado'];
            EntregaModel::$id_usuario = $_POST['id_usuario'];
            
            $resultado = EntregaModel::changeEstado();

            if($resultado){

                self::sendOutput(
                    json_encode(array('resultado' => true)),
                    array('Content-Type: application/json', 'HTTP/1.1 200 OK')
                );

            }else{

                self::sendOutput(
                    json_encode(array('resultado' => false)),
                    array('Content-Type: application/json', 'HTTP/1.1 200 OK')
                );

            }

            

        }else{

            $strErrorDesc = 'Method not supported';
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );  
        }

    }
    catch (Exception $e)
        {
            $strErrorDesc = $e->errorMessage();
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );
        }
    }





    public function obtenerAction()
    {
        try {

        $strErrorDesc = '';
        $requestMethod = $_SERVER["REQUEST_METHOD"];

        if (strtoupper($requestMethod) == 'POST'){

            EntregaModel::$estado = $_POST['estado'];
            EntregaModel::$id_sucursal = $_POST['id_sucursal'];

            $entregas = EntregaModel::obtener();

        if($entregas){
            
            $responseData = json_encode($entregas);
            self::sendOutput(
                $responseData,
                array('Content-Type: application/json', 'HTTP/1.1 200 OK')
            );
        }else{
            
            self::sendOutput(
                json_encode(array()),
                array('Content-Type: application/json', 'HTTP/1.1 200 OK')
            );
        }

        }else{

            $strErrorDesc = 'Method not supported';
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );  
        }

    }
    catch (Exception $e)
        {
            $strErrorDesc = $e->errorMessage();
            $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
            
            self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                array('Content-Type: application/json', $strErrorHeader)
            );
        }
    }


     /****BUSCAR */

     public function buscarAction()
     {
         try {
 
         $strErrorDesc = '';
         $requestMethod = $_SERVER["REQUEST_METHOD"];
 
         if (strtoupper($requestMethod) == 'POST'){
 
         EntregaModel::$estado = $_POST['estado'];
         EntregaModel::$id_sucursal = $_POST['id_sucursal'];
         EntregaModel::$search = $_POST['search'];
         
         $entregas = EntregaModel::buscar();
 
         if($entregas){
             
             $responseData = json_encode($entregas);
             self::sendOutput(
                 $responseData,
                 array('Content-Type: application/json', 'HTTP/1.1 200 OK')
             );
         }else{
             $strErrorDesc = 'NO AUTORIZADO';
             self::sendOutput(
                 json_encode(array('error' => $strErrorDesc)),
                 array('Content-Type: application/json', 'HTTP/1.1 200 OK')
             );
         }
 
         }else{
 
             $strErrorDesc = 'Method not supported';
             $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
             
             self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                 array('Content-Type: application/json', $strErrorHeader)
             );  
         }
 
     }
     catch (Exception $e)
         {
             $strErrorDesc = $e->errorMessage();
             $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
             
             self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                 array('Content-Type: application/json', $strErrorHeader)
             );
         }
     }



     public function obtenerbyProductosAction()
     {
         try {
 
         $strErrorDesc = '';
         $requestMethod = $_SERVER["REQUEST_METHOD"];
 
         if (strtoupper($requestMethod) == 'POST'){
 
 
             EntregaModel::$id = $_POST['id'];
             $productos = EntregaModel::obtenerbyProductos();
 
         if($productos){
             
             $responseData = json_encode($productos);
             self::sendOutput(
                 $responseData,
                 array('Content-Type: application/json', 'HTTP/1.1 200 OK')
             );
         }else{
             $strErrorDesc = 'NO AUTORIZADO';
             self::sendOutput(
                 json_encode(array('error' => $strErrorDesc)),
                 array('Content-Type: application/json', 'HTTP/1.1 200 OK')
             );
         }
 
         }else{
 
             $strErrorDesc = 'Method not supported';
             $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
             
             self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                 array('Content-Type: application/json', $strErrorHeader)
             );  
         }
 
     }
     catch (Exception $e)
         {
             $strErrorDesc = $e->errorMessage();
             $strErrorHeader = 'HTTP/1.1 422 Unprocessable Entity';
             
             self::sendOutput(json_encode(array('error' => $strErrorDesc)), 
                 array('Content-Type: application/json', $strErrorHeader)
             );
         }
     }




}
