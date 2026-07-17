<?php

namespace App\Controllers;

use \Core\View;
use App\Models\RecepcionModel;
use App\Config;
use Firebase\JWT\JWT;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Recepciones extends \Core\Controller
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


            RecepcionModel::$id = $_POST['id'];
            $recepcion = RecepcionModel::obtenerbyId();

        if($recepcion){
            
            $responseData = json_encode($recepcion);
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

            RecepcionModel::$id = $_POST['id_recepcion'];
            RecepcionModel::$barras = trim($_POST['codigo']);
            RecepcionModel::$id_usuario = $_POST['id_usuario'];
            
            RecepcionModel::scan();
      
            self::sendOutput(
                json_encode(array('resultado' => RecepcionModel::$estado)),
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


            RecepcionModel::$id = $_POST['id_recepcion'];
            RecepcionModel::$barras = $_POST['codigo'];
            RecepcionModel::$id_usuario = $_POST['id_usuario'];
            
            RecepcionModel::addProductoRecepcion();

            self::sendOutput(
                json_encode(array('resultado' => RecepcionModel::$estado)),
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


            RecepcionModel::$id = $_POST['id_recepcion'];
            RecepcionModel::$estado = $_POST['estado'];
            RecepcionModel::$id_usuario = $_POST['id_usuario'];
            
            $resultado = RecepcionModel::changeEstado();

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


            RecepcionModel::$estado = $_POST['estado'];
            RecepcionModel::$id_sucursal = $_POST['id_sucursal'];

            $recepciones = RecepcionModel::obtener();

        if($recepciones){
            
            $responseData = json_encode($recepciones);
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
 
         RecepcionModel::$search = $_POST['search'];
         RecepcionModel::$estado = $_POST['estado'];
         RecepcionModel::$id_sucursal = $_POST['id_sucursal'];

         $recepciones = RecepcionModel::buscar();
 
         if($recepciones){
             
             $responseData = json_encode($recepciones);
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
 
 
             RecepcionModel::$id = $_POST['id'];
             $productos = RecepcionModel::obtenerbyProductos();
 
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
