<?php

require_once 'modelo/persona.php';
require_once 'modelo/direccion.php';


$d = new Direccion();
$d->Calle = $_GET['pellegrini'];
$d->Numero = '333';
$d->Ciudad = 'Rosario';


$p = new Persona();
$p->Documento = '313131';
$p->Nombre = 'juan';
$p->Apellido = 'fernandez';
$p->Direccion = $d;

$p->imprimirInformacion();
