<?php

require_once("../vendor/autoload.php");
require_once("../clases/myConexionPDO.php");

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$db = new mod_db();
$conexion = $db->getConexion();

$sql = "
SELECT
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
    GROUP_CONCAT(ai.nombre SEPARATOR ', ') AS temas

FROM inscriptores i

INNER JOIN paises pr
ON pr.id=i.pais_residencia_id

INNER JOIN paises na
ON na.id=i.nacionalidad_id

LEFT JOIN inscriptor_temas it
ON it.inscriptor_id=i.id

LEFT JOIN areas_interes ai
ON ai.id=it.area_interes_id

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
i.fecha_formulario

ORDER BY i.id DESC
";

$stmt = $conexion->prepare($sql);
$stmt->execute();

$datos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$excel = new Spreadsheet();

$hoja = $excel->getActiveSheet();

$hoja->setTitle("Inscriptores");

$hoja->setCellValue("A1","Identidad");
$hoja->setCellValue("B1","Nombre");
$hoja->setCellValue("C1","Apellido");
$hoja->setCellValue("D1","Edad");
$hoja->setCellValue("E1","Sexo");
$hoja->setCellValue("F1","País");
$hoja->setCellValue("G1","Nacionalidad");
$hoja->setCellValue("H1","Correo");
$hoja->setCellValue("I1","Celular");
$hoja->setCellValue("J1","Observaciones");
$hoja->setCellValue("K1","Fecha");
$hoja->setCellValue("L1","Temas");

$fila = 2;

foreach($datos as $d){

    $hoja->setCellValue("A".$fila,$d["identidad"]);
    $hoja->setCellValue("B".$fila,$d["nombre"]);
    $hoja->setCellValue("C".$fila,$d["apellido"]);
    $hoja->setCellValue("D".$fila,$d["edad"]);
    $hoja->setCellValue("E".$fila,$d["sexo"]);
    $hoja->setCellValue("F".$fila,$d["pais"]);
    $hoja->setCellValue("G".$fila,$d["nacionalidad"]);
    $hoja->setCellValue("H".$fila,$d["correo"]);
    $hoja->setCellValue("I".$fila,$d["celular"]);
    $hoja->setCellValue("J".$fila,$d["observaciones"]);
    $hoja->setCellValue("K".$fila,$d["fecha_formulario"]);
    $hoja->setCellValue("L".$fila,$d["temas"]);

    $fila++;

}

foreach(range('A','L') as $col){

    $hoja->getColumnDimension($col)->setAutoSize(true);

}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

header('Content-Disposition: attachment;filename="Reporte_Inscriptores.xlsx"');

header('Cache-Control: max-age=0');

$writer = new Xlsx($excel);

$writer->save('php://output');

exit;