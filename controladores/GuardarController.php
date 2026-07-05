<?php

require_once("../clases/Sanitizador.php");
require_once("../clases/Validador.php");
require_once("../clases/OpenSSLManager.php");
require_once("../modelos/InscriptorModel.php");

/* ==========================
   Sanitizar datos
========================== */

$identidad = Sanitizador::limpiarTexto($_POST["identidad"]);
$nombre = Sanitizador::titulo($_POST["nombre"]);
$apellido = Sanitizador::titulo($_POST["apellido"]);
$edad = Sanitizador::limpiarNumero($_POST["edad"]);
$sexo = Sanitizador::limpiarTexto($_POST["sexo"]);
$pais = Sanitizador::limpiarNumero($_POST["pais"]);
$nacionalidad = Sanitizador::limpiarNumero($_POST["nacionalidad"]);
$correo = Sanitizador::limpiarCorreo($_POST["correo"]);
$celular = Sanitizador::limpiarNumero($_POST["celular"]);
$observaciones = Sanitizador::limpiarTexto($_POST["observaciones"]);
$fecha = $_POST["fecha"];
$temas = $_POST["temas"] ?? [];

/* ==========================
   Validaciones
========================== */

$errores = [];

if (!Validador::requerido($identidad))
    $errores[] = "Debe ingresar la identificación.";

if (!Validador::requerido($nombre))
    $errores[] = "Debe ingresar el nombre.";

if (!Validador::requerido($apellido))
    $errores[] = "Debe ingresar el apellido.";

if (!Validador::edad($edad))
    $errores[] = "Edad inválida.";

if (!Validador::correo($correo))
    $errores[] = "Correo inválido.";

if (!Validador::celular($celular))
    $errores[] = "Celular inválido.";

if (empty($temas))
    $errores[] = "Seleccione al menos un área de interés.";

if (empty($fecha))
    $errores[] = "Seleccione la fecha.";

if (!empty($errores)) {

    echo "<h2>Errores encontrados</h2>";
    echo "<ul>";

    foreach($errores as $e){
        echo "<li>$e</li>";
    }

    echo "</ul>";
    echo "<a href='../vistas/formulario.php'>Volver</a>";
    exit;
}

/* ==========================
   Crear Firma Digital
========================== */

$cadena = OpenSSLManager::construirCadena(
    $identidad,
    $nombre,
    $correo,
    $celular,
    $sexo
);

$firma = OpenSSLManager::firmar($cadena);

/* ==========================
   Guardar
========================== */

$modelo = new InscriptorModel();

$idInscriptor = $modelo->guardarInscriptor(
    $identidad,
    $nombre,
    $apellido,
    $edad,
    $sexo,
    $pais,
    $nacionalidad,
    $correo,
    $celular,
    $observaciones,
    $fecha,
    $firma
);

$modelo->guardarTemas(
    $idInscriptor,
    $temas
);

/* ==========================
   Mensaje
========================== */

echo "
<!DOCTYPE html>
<html lang='es'>

<head>

<meta charset='UTF-8'>

<title>Registro exitoso</title>

<link rel='stylesheet' href='../css/estilo.css'>

</head>

<body>

<h2 style='color:green'>

Registro guardado correctamente.

</h2>

<p>ID generado: <strong>$idInscriptor</strong></p>

<br>

<a href='../vistas/formulario.php'>
<button>Nuevo Registro</button>
</a>

&nbsp;&nbsp;

<a href='../vistas/reporte.php'>
<button>Ver Reporte</button>
</a>

</body>

</html>
";