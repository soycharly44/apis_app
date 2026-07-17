<?php

namespace App\Controllers;

use \Core\View;
use App\Models\SucursalModel;
use App\Config;
use Firebase\JWT\JWT;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Sucursales extends \Core\Controller
{


    /**  
     * Show the index page
     *
     * @return void
     */
    public function indexAction()
    {
       
        
    }




    public function obtenerAction()
    {
        try {

        $strErrorDesc = '';
        $requestMethod = $_SERVER["REQUEST_METHOD"];

        if (strtoupper($requestMethod) == 'POST'){

            $sucursales = SucursalModel::obtener();

        if($sucursales){
            
            $responseData = json_encode($sucursales);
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
