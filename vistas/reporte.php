<?php

require_once("../clases/myConexionPDO.php");
require_once("../clases/OpenSSLManager.php");

$db = new mod_db();
$conexion = $db->getConexion();

$sql = "
SELECT
    i.id,
    i.identidad,
    i.nombre,
    i.apellido,
    i.edad,
    i.sexo,
    pr.nombre AS pais,
    na.nombre AS nacionalidad,
    i.correo,
    i.celular,
    i.observaciones,
    i.fecha_formulario,
    i.firma,
    GROUP_CONCAT(ai.nombre SEPARATOR ', ') AS temas

FROM inscriptores i

INNER JOIN paises pr
ON pr.id = i.pais_residencia_id

INNER JOIN paises na
ON na.id = i.nacionalidad_id

LEFT JOIN inscriptor_temas it
ON it.inscriptor_id = i.id

LEFT JOIN areas_interes ai
ON ai.id = it.area_interes_id

GROUP BY
    i.id,
    i.identidad,
    i.nombre,
    i.apellido,
    i.edad,
    i.sexo,
    pr.nombre,
    na.nombre,
    i.correo,
    i.celular,
    i.observaciones,
    i.fecha_formulario,
    i.firma

ORDER BY i.id DESC;
";

$stmt = $conexion->prepare($sql);
$stmt->execute();

$inscriptores = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="es">

<head>

<meta charset="UTF-8">

<title>Reporte</title>

<link rel="stylesheet" href="../css/estilo.css">

<style>

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ccc;
    padding:8px;
    font-size:14px;
    text-align:center;
}

th{
    background:#0b5ed7;
    color:white;
}

.ok{
    color:green;
    font-weight:bold;
}

.error{
    color:red;
    font-weight:bold;
}

.sinfirma{
    color:orange;
    font-weight:bold;
}

</style>

</head>

<body>

<h1>Reporte de Inscriptores</h1>

<table>

<tr>

<th>ID</th>
<th>Identidad</th>
<th>Nombre</th>
<th>Apellido</th>
<th>Edad</th>
<th>Sexo</th>
<th>País</th>
<th>Nacionalidad</th>
<th>Correo</th>
<th>Celular</th>
<th>Temas</th>
<th>Fecha</th>
<th>Integridad</th>

</tr>

<?php foreach($inscriptores as $fila){ ?>

<?php

$cadena = OpenSSLManager::construirCadena(
    $fila["identidad"],
    $fila["nombre"],
    $fila["correo"],
    $fila["celular"],
    $fila["sexo"]
);

$estado = "sin_firma";

if(!empty($fila["firma"])){

    if(OpenSSLManager::verificar($cadena,$fila["firma"])){

        $estado = "valido";

    }else{

        $estado = "alterado";

    }

}

?>

<tr>

<td><?= $fila["id"] ?></td>
<td><?= $fila["identidad"] ?></td>
<td><?= $fila["nombre"] ?></td>
<td><?= $fila["apellido"] ?></td>
<td><?= $fila["edad"] ?></td>
<td><?= $fila["sexo"] ?></td>
<td><?= $fila["pais"] ?></td>
<td><?= $fila["nacionalidad"] ?></td>
<td><?= $fila["correo"] ?></td>
<td><?= $fila["celular"] ?></td>
<td><?= $fila["temas"] ?></td>
<td><?= $fila["fecha_formulario"] ?></td>

<td>

<?php

switch($estado){

    case "valido":

        echo "<span class='ok'>🟢 Válido</span>";

    break;

    case "alterado":

        echo "<span class='error'>🔴 Alterado</span>";

    break;

    default:

        echo "<span class='sinfirma'>🟡 Sin firma</span>";

}

?>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="formulario.php">
<button>Nuevo Registro</button>
</a>

&nbsp;

<a href="../controladores/ExcelController.php">
<button>Exportar a Excel</button>
</a>

</body>

</html>