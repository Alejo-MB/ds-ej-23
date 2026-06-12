<?php

require_once 'modelo/empresa.php';
require_once 'modelo/empleado.php';

$empresa = new Empresa();
$empresa->RazonSocial = "Soluciones Informaticas S.A.";
$empresa->Direccion = "Av. Pellegrini 1234";

$empleado1 = new Empleado();
$empleado1->Nombre = "Juan";
$empleado1->Apellido = "Perez";
$empleado1->Puesto = "Programador";

$empleado2 = new Empleado();
$empleado2->Nombre = "Maria";
$empleado2->Apellido = "Lopez";
$empleado2->Puesto = "Analista";

$empleado3 = new Empleado();
$empleado3->Nombre = "Carlos";
$empleado3->Apellido = "Gomez";
$empleado3->Puesto = "Administrador";

$empleado4 = new Empleado();
$empleado4->Nombre = "Sofia";
$empleado4->Apellido = "Martinez";
$empleado4->Puesto = "Recursos Humanos";

$empleado5 = new Empleado();
$empleado5->Nombre = "Lucia";
$empleado5->Apellido = "Fernandez";
$empleado5->Puesto = "Contadora";

$empresa->Empleados[] = $empleado1;
$empresa->Empleados[] = $empleado2;
$empresa->Empleados[] = $empleado3;
$empresa->Empleados[] = $empleado4;
$empresa->Empleados[] = $empleado5;

$empresa->MostrarEmpresa();