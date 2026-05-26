<?php
//1. Activamos el tipado para php 8x

declare(strict_types=1);
//Verificamos si los datos llegan a traves del metodo POST
if($_SERVER['REQUEST_METHOD'] === 'POST'){
     //Recepcion (formulario) y conversion de tipos (casteo/parseo)
    //usamos un operador ?? null si el dato no existe
    $componenteRecibido = ($_POST['componente'] ?? '');
    //convertimos el string a numero entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0);
    //trabajamos con el checkbox, lo convertimos en booleano
    $esInstitucional = isset($_POST['institucional']) ? true : false;
    //Estructuras de control con funcion de php 8.x llamada 'match' equivalente a un switch
    $precioUnitario = match ($componenteRecibido) {
        'procesador' => 350.50,
        'ram' => 85.00,
        'almacenamiento' => 120.25,
        default => 0.00 //valor por defecto 
    };

    //Operadores y expresiones
    $subtotal = $precioUnitario * $cantidad;
    //Declaramos el descuento
    $descuento = 0.0;
    //estructura de control para aplicar la logica del negocio 
    if($esInstitucional){
        $descuento = $subtotal * 0.10; //10% de descuento
    }

    //expresion final
    $totalPagar = $subtotal - $descuento;
    
    }
?>