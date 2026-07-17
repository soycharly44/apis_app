<?php

namespace App\Controllers;

use \Core\View;
use App\Models\UsuarioModel;
use App\Config;
use Firebase\JWT\JWT;

/**
 * Home controller
 *
 * PHP version 7.0
 */
class Usuarios extends \Core\Controller
{


    /**  
     * Show the index page
     *
     * @return void
     */
    public function indexAction()
    {
       
        
    }



    public function autenticarAction()
    {
        try {

        $strErrorDesc = '';
        $requestMethod = $_SERVER["REQUEST_METHOD"];

        if (strtoupper($requestMethod) == 'POST'){

            UsuarioModel::$email = $_POST['usuario'];
            UsuarioModel::$password = $_POST['password'];

            $usuario = UsuarioModel::autenticar();

        if($usuario){
            
            $usuario['foto'] = Config::HOST.Config::DIRECTORY.'photos/'.$usuario['id']."/".$usuario['foto'];
            $token = self::token($usuario['id'],$usuario['usuario']);
            $jwt = JWT::encode($token,"_sgdjd7671hjgluyh3638jfyrg3455",'HS256');
            
            UsuarioModel::$id = $usuario['id'];
            UsuarioModel::$token = $jwt;
            UsuarioModel::$token_exp = $token["exp"];
            UsuarioModel::setToken();

            $usuario['token'] = $jwt;
            $usuario['token_exp'] = $token["exp"];

            $responseData = json_encode($usuario);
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


  


    public function salirAction()
    {

        try {

            

        }
        catch (Exception $e)
        {
            echo $e->errorMessage();
        }


    }



}
