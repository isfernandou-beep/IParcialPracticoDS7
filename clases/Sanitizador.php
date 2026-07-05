<?php

class Sanitizador
{
    public static function limpiarTexto($texto)
    {
        return trim(htmlspecialchars($texto));
    }

    public static function titulo($texto)
    {
        $texto = self::limpiarTexto($texto);

        return ucwords(strtolower($texto));
    }

    public static function limpiarCorreo($correo)
    {
        return filter_var(trim($correo), FILTER_SANITIZE_EMAIL);
    }

    public static function limpiarNumero($numero)
    {
        return preg_replace('/[^0-9]/', '', $numero);
    }
    
}
