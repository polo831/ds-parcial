<?php

class Producto{
    public $Id;
    public $Nombre;
    public $Precio;
    public $TipoProducto;
    
    public function MostrarDatos(){
        echo 'Producto <br>';
        echo '--------------------------- <br>';
        echo 'Nombre del producto: '.  $this->Nombre . '<br>';
        echo 'Precio: '. $this->Precio . '<br>';
        
        if($this->Id >=100){
            echo 'El id debe ser menor a 100 <br>';
        }

       echo 'Id del tipo de producto: '. $this->TipoProducto->Id . '<br>';
       echo 'Descripcion del tipo de producto: '. $this->TipoProducto->Descripcion . '<br>';
    }
}