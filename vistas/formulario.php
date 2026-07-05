<?php

require_once("../clases/myConexionPDO.php");

$db = new mod_db();

$conexion = $db->getConexion();

$sql = "SELECT * FROM paises ORDER BY nombre";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$paises = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT * FROM areas_interes ORDER BY nombre";
$stmt = $conexion->prepare($sql);
$stmt->execute();
$temas = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario ¡TECH!</title>

    <link rel="stylesheet" href="../css/estilo.css">

</head>
<body>

<h1>Formulario de Inscripción</h1>

<form action="../controladores/GuardarController.php" method="POST">
    <h2>Datos Personales</h2>

<label>Documento de Identificación</label>
<input type="text" name="identidad">

<div class="fila">

    <div class="grupo">
        <label>Nombre</label>
        <input type="text" name="nombre">
    </div>

    <div class="grupo">
        <label>Apellido</label>
        <input type="text" name="apellido">
    </div>

</div>

<div class="fila">

    <div class="grupo">
        <label>Edad</label>
        <input type="number" name="edad">
    </div>

    <div class="grupo">

        <label>Sexo</label>

        <select name="sexo">
            <option>Seleccione</option>
            <option>Masculino</option>
            <option>Femenino</option>
            <option>Otro</option>
        </select>

    </div>

</div>

<div class="fila">

    <div class="grupo">

        <label>País de Residencia</label>

        <select name="pais">

            <?php foreach($paises as $pais){ ?>

                <option value="<?= $pais['id'] ?>">
                    <?= $pais['nombre'] ?>
                </option>

            <?php } ?>

        </select>

    </div>

    <div class="grupo">

        <label>Nacionalidad</label>

        <select name="nacionalidad">

            <?php foreach($paises as $pais){ ?>

                <option value="<?= $pais['id'] ?>">
                    <?= $pais['nombre'] ?>
                </option>

            <?php } ?>

        </select>

    </div>

</div>

<h2>Información de Contacto</h2>

<label>Correo</label>
<input type="email" name="correo">

<label>Celular</label>
<input type="text" name="celular">

<h2>Temas Tecnológicos</h2>

<div class="checkbox">

<?php foreach($temas as $tema){ ?>

<label>

<input
type="checkbox"
name="temas[]"
value="<?= $tema['id'] ?>">

<?= $tema['nombre'] ?>

</label>

<?php } ?>

</div>

<h2>Observaciones</h2>

<textarea
name="observaciones"
rows="5">
</textarea>

<label>Fecha</label>

<input
type="date"
name="fecha">

<br><br>

<button type="submit">

Guardar Inscripción

</button>

</form>
<footer>

&copy; <?= date("Y") ?> ¡TECH. All rights reserved.

</footer>

</body>
</html>