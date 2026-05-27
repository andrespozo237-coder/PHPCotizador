<?php
//1.Sintaxis y semantica activar el modo tipado estricto en php v8.x
declare(strict_types=1);
//Verificar los datos que llegan desde el formulario a traves del metodo POST  fqdn=full quality domain name
if($_SERVER["REQUEST_METHOD"]=="POST"){
    //2.Recepcion y conversion de los tipos de datos casteo o parceo
    //?? por si el dato no existe
    $componenteRecibido= $_POST['componente'] ?? '';
    //convertir el string en un numero entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    //checkbox
    $esintitucional = isset($_POST['institucional'])  ? true : false;
    
    //Estructuras de control
    //funcion match (php 8.x) equivalente a  switch
    $precioUnitario = match ($componenteRecibido){
        'procesador'    => 350.50,
        'ram'           => 850.00,
        'almacenamiento'=> 160.75,
        default         => 0.00,
    };
    //calculo
    $subtotal = $precioUnitario * $cantidad;
    //descuento
    $descuento= 0.0;

    //if logica negocio

    if($esintitucional){
        $descuento= $subtotal *0.10;
    }
    //final
    $totalPagar= $subtotal - $descuento;

    //imprimir
    
}
?>