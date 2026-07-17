<?php

namespace App\Models;

use PDO;

/**
 * Post model
 *
 */
class UsuarioModel extends \Core\Model
{

    public static $id;
    public static $nombre;
    public static $email;
    public static $password;
    public static $telefono;
    public static $sobremi;
    public static $foto;
    public static $error;
    public static $token;
    public static $token_exp;
    

    public static function autenticar()
    {
       
        try {
           
            $db = static::getDB();

            $stmt = $db->prepare("SELECT * FROM usuarios WHERE usuario=? AND password=?");
            $stmt->execute([self::$email,self::$password]); 
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            return $usuario;
            
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }
     

    public static function obtenerUsuario()
    {    
        try 
        {
            $db = static::getDB();
            $stmt = $db->prepare("SELECT * FROM usuarios WHERE id=?");
            $stmt->execute([self::$id]); 
            $results = $stmt->fetch(PDO::FETCH_ASSOC);
            return $results;

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    }

    
    public static function registrar()
    {
        
        try {
            $db = static::getDB();

            $stmt = $db->prepare("SELECT COUNT(*) FROM usuarios WHERE email=?");
            $stmt->execute([self::$email]);
            $num_rows = $stmt->fetchColumn();
            if($num_rows==0){

                $stmt = $db->prepare("INSERT INTO usuarios (nombre,email,password) VALUES ( ?,?,?)");
                if($stmt->execute([self::$nombre, self::$email, self::$password])){
                    self::$id = $db->lastInsertId();
                    return self::obtenerUsuario();
                }else{
                    self::$error = 'ERROR AL REGISTRAR';
                    return false;
                }

            }else{
                self::$error = 'USUARIO YA EXISTE';
                return false;
            }

        } catch (PDOException $e) {
            self::$error = $e->getMessage();
            return false;
        } 
        
    }



    public static function cambiarpassword(){

        try {
            $db = static::getDB();
            $stmt = $db->prepare("UPDATE usuarios SET password=? WHERE id=? ");
            $stmt->execute([self::$password, self::$id]); 
            
            return self::obtenerUsuario();

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    
    }


    public static function updatesobremi(){

        try {
            $db = static::getDB();
            $stmt = $db->prepare("UPDATE usuarios SET sobremi=? WHERE id=? ");
            $stmt->execute([self::$sobremi, self::$id]); 
            
            return self::obtenerUsuario();

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    
    }


    



    public static function update(){

        try {
            $db = static::getDB();
            $stmt = $db->prepare("UPDATE usuarios SET nombre=? ,email=? ,telefono=? WHERE id=? ");
            $stmt->execute([self::$nombre, self::$email, self::$telefono, self::$id]); 
            
            return self::obtenerUsuario();

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    
    }


    
    
    public static function upload(){

        try {
            $db = static::getDB();
            $stmt = $db->prepare("UPDATE usuarios SET foto=? ,sobremi=? WHERE id=? ");
            $stmt->execute([self::$foto, self::$sobremi, self::$id]); 

            return self::obtenerUsuario();

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
    
    }



    public static function setToken(){
		
        try {
            $db = static::getDB();
            $stmt = $db->prepare("UPDATE usuarios SET token=? ,token_exp=? WHERE id=? ");
            $stmt->execute([self::$token, self::$token_exp, self::$id]); 
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
 
	}

    public static function guardar()
    {
        
        try {
            $db = static::getDB();
            $stmt = $db->prepare("UPDATE pacientes SET nombre=?, apellidos=?, nacimiento=?, edad=?, genero=?, email=?, telefono=?, religion=?, ocupacion=?, escolaridad=?, nacionalidad=?,direccion=?,estado=?,pais=?,notas=? WHERE id=? ");
            $stmt->execute([self::$nombre, self::$apellidos, self::$nacimiento,self::$edad, self::$genero,self::$email,self::$telefono,self::$religion,self::$ocupacion,self::$escolaridad,self::$nacionalidad,self::$direccion,self::$estado,self::$pais,self::$notas,self::$id]); 
        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        
    }


    public static function consultar()
    {
        
        try 
        {
            $db = static::getDB();
            $stmt = $db->prepare("SELECT * FROM pacientes WHERE id = ?");
            $stmt->execute([self::$id]); 
            $results = $stmt->fetch(PDO::FETCH_ASSOC);
            return $results;

        } catch (PDOException $e) {
            echo $e->getMessage();
        }
        
    }

    
	
}
