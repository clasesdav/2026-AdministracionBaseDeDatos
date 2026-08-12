<?php

declare(strict_types=1);


class Producto
{

    public  $cod;

    public  $nombre;

    public  $descripcion;

    public  $precio;

    public  $imagen;

    public  $estado;






    /**
     * Default constructor
     */
    public function __construct()
    {
        // ...
    }

    /**
     * @param  $datos
     */
    public function registrar( $datos)
    {
        // TODO implement here
    }

    /**
     * @param  $datos
     */
    public function modificar( $datos)
    {
        // TODO implement here
    }

    /**
     * @param  $cod
     */
    public function eliminar( $cod)
    {
        // TODO implement here
    }

    /**
     * @param  $cod
     */
    public function buscar( $cod)
    {
        // TODO implement here
    }

    /**
     * 
     */
    public function listar()
    {
        // TODO implement here
    }

    /**
     * @param  $descrip
     */
    public function listar( $descrip)
    {
        // TODO implement here
    }

}
