<?php

namespace Core;
use App\Config;


if(!isset($_SESSION)) 
{         
    session_cache_expire(720);
    ini_set("session.cookie_lifetime","0");
    ini_set("session.gc_maxlifetime","43200");
    ini_set("session.gc_probability","1");
    ini_set("session.gc_divisor","1000");
    session_start();
}


/**
 * Base controller
 *
 * PHP version 7.0
 */
abstract class Controller
{

    /**
     * Parameters from the matched route
     * @var array
     */
    protected $route_params = [];

    /**
     * Class constructor
     *
     * @param array $route_params  Parameters from the route
     *
     * @return void
     */
    public function __construct($route_params)
    {
        $this->route_params = $route_params;
    }

    /**
     * Magic method called when a non-existent or inaccessible method is
     * called on an object of this class. Used to execute before and after
     * filter methods on action methods. Action methods need to be named
     * with an "Action" suffix, e.g. indexAction, showAction etc.
     *
     * @param string $name  Method name
     * @param array $args Arguments passed to the method
     *
     * @return void
     */
    public function __call($name, $args)
    {
        $method = $name . 'Action';

        if (method_exists($this, $method)) {
            if ($this->before() !== false) {
                call_user_func_array([$this, $method], $args);
                $this->after();
            }
        } else {
            throw new \Exception("Method $method not found in controller " . get_class($this));
        }
    }

    /**
     * Before filter - called before an action method.
     *
     * @return void
     */
    protected function before()
    {

       
           
    }

    /**
     * After filter - called after an action method.
     *
     * @return void
     */
    protected function after()
    {
    }



     /**
     * Return token.
     *
     * @param int  $id
     * @param string $password
     */
    protected function token($id,$password){
           
		$time = time();
		$token =  array(
			"iat" => $time, //Tiempo en que inicia el token
		    "exp" => $time + (60*60*24), //Tiempo en que expira el token (1 dia)
		    "data" => [
				"id"=>$id,
				"password"=>$password
			]
		);


		return $token;

	}

        /**
     * Send API output.
     *
     * @param mixed  $data
     * @param string $httpHeader
     */
    protected function sendOutput($data, $httpHeaders=array())
    {
        header_remove('Set-Cookie');
 
        if (is_array($httpHeaders) && count($httpHeaders)) {
            foreach ($httpHeaders as $httpHeader) {
                header($httpHeader);
            }
        }
 
        echo $data;
        exit;
    }

}
