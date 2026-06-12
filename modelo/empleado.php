<?php

class Empleado
{
    public $Nombre;
    public $Apellido;
    public $Puesto;

    public function MostrarEmpleado()
    {
        echo "Nombre: " . $this->Nombre . "<br>";
        echo "Apellido: " . $this->Apellido . "<br>";
        echo "Puesto: " . $this->Puesto . "<br><br>";
    }
}