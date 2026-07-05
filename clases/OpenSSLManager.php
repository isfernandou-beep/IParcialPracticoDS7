<?php

class OpenSSLManager
{
    private static $rutaPrivada = __DIR__ . "/../llaves/private.pem";
    private static $rutaPublica = __DIR__ . "/../llaves/public.pem";

    public static function construirCadena(
        $identidad,
        $nombre,
        $correo,
        $celular,
        $sexo
    ){
        return implode("|",[
            trim($identidad),
            trim($nombre),
            trim($correo),
            trim($celular),
            trim($sexo)
        ]);
    }

    public static function firmar($cadena)
    {
        $privateKey = openssl_pkey_get_private(
            file_get_contents(self::$rutaPrivada)
        );

        if(!$privateKey){
            die("No se pudo cargar la llave privada.");
        }

        $firma = "";

        openssl_sign(
            $cadena,
            $firma,
            $privateKey,
            OPENSSL_ALGO_SHA256
        );

        return base64_encode($firma);
    }

    public static function verificar($cadena,$firma)
    {
        $publicKey = openssl_pkey_get_public(
            file_get_contents(self::$rutaPublica)
        );

        if(!$publicKey){
            return false;
        }

        $resultado = openssl_verify(
            $cadena,
            base64_decode($firma),
            $publicKey,
            OPENSSL_ALGO_SHA256
        );

        return $resultado === 1;
    }
}