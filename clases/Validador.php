<?php

class Validador
{
    public static function requerido($valor)
    {
        return !empty(trim($valor));
    }

    public static function correo($correo)
    {
        return filter_var($correo, FILTER_VALIDATE_EMAIL) !== false;
    }
    public static function edad($edad)
    {
        return is_numeric($edad) && $edad >= 1 && $edad <= 120;
    }

    public static function celular($celular)
    {
        return preg_match('/^[0-9]{7,15}$/', $celular);
    }
}