<?php

namespace App;

/**
 * Application configuration
 *
 * PHP version 7.0
 */
class Config
{

    /**
     * Database host
     * @var string
     */
    const DB_HOST = 'localhost';

    /**
     * Database name
     * @var string
     */
    const DB_NAME = 'altacargo';

    /**
     * Database user
     * @var string
     */
    const DB_USER = 'altacargo';

    /**
     * Database password
     * @var string
     */
    const DB_PASSWORD = 'Alt@c@rg0';

    /**
     * Program name
     * @var string
     */
    const NAMEPROGRAM = 'Altacargo - Sistema de Administración';


    /**
     * HOST name
     * @var string
     */
    
    const HOST = 'https://altacargo.gesdes.com/apis/';


    /**
     * DIRECTORY name
     * @var string
     */
    const DIRECTORY = 'endpoint/';


    /**
     * Assets name
     * @var string
     */
    const ASSETS = Config::HOST.Config::DIRECTORY;


    /**
     * Show or hide error messages on screen
     * @var boolean
     */
    const SHOW_ERRORS = true;


     /**
     * Show or hide error messages on screen
     * @var boolean
     */
    const NOMBRE = '';


     /**
     * Show or hide error messages on screen
     * @var boolean
     */
    const EMAIL = '';

    /**
     * Assets name
     * @var string
     */
    
}
