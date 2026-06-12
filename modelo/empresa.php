<?php

require_once 'Empleado.php';

class Empresa
{
    public $RazonSocial;
    public $Direccion;
    public $Empleados = array();

    public function MostrarEmpresa()
    {
        echo "RAZON SOCIAL: " . $this->RazonSocial . "<br>";
        echo "DIRECCION: " . $this->Direccion . "<br><br>";

        echo "EMPLEADOS:<br><br>";

        foreach ($this->Empleados as $empleado) {
            $empleado->MostrarEmpleado();
        }
    }
}