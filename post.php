<?php

require_once 'modelo/producto.php';
require_once 'modelo/tipoproducto.php';

$tp= new TipoProducto();
$tp->Id= $_POST['id'];
$tp->Descripcion= $_POST['descripcion'];

$p=new Producto();
$p->Id=  $_POST['id'];
$p->Nombre= $_POST['nombre'];
$p->Precio= $_POST['precio'];
$p->TipoProducto=$tp;

$p->MostrarDatos();