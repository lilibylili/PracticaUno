<?php
//1. ACTIVAMOS EL TIPADO PARA PHP 8x
declare(strict_types=1); //2. RECIBIMOS LOS DATOS DEL FORMULARIO PERO QUE SEAN LOS QUE DICEN SER
//2.VERIFICAMOS SI LOS DATOS LLEGAN A TRAVES DEL MÉTODO POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') { //SE INVOCA AL SERVIDOR (XAMPP) //REQUEST ES UNA VARIABLE SUPERGLOBAL QUE CONTIENE LOS DATOS DE LA SOLICITUD HTTP 
    //3. RECEPCION (FORMULARIO) Y CONVERSION DE TIPOS (CASTEO/PARSEO)
    //utilizamos un operador ?? null si el dato no existe
    $componenteRecibido = $_POST['componente'] ?? null; //recibimos el dato del formulario
    //convertimos el string a numero entero
    $cantidad = (int) ($_POST['cantidad'] ?? 0); //recibimos el dato del formulario y lo convertimos a entero
    //4. TRABAJAMOS CON EL CHECKBOX PARA QUE SE MARQUE (LO CONVERTIMOS EN BOOLEANO)
    $esInstitucional = isset($_POST['institucional']) ? true : false; //isset VERIFICA SI LA VARIABLE EXISTE, SI EXISTE LA CONVIERTE A BOOLEANO, SI NO EXISTE LA ASIGNA COMO FALSO
    //5. ESTRUCTURAS DE CONTROL funcion de php 8.x 'match' para validar el componente recibido
    $precioUnitario = match ($componenteRecibido) { //match es una estructura de control que compara el valor de la variable con los casos definidos    
        'Procesador' => 350.50,
        'Memoria RAM' => 85.00,
        'Almacenamiento' => 120.25,
        default => 0.00, //si no coincide con ninguno de los casos anteriores, se asigna un valor por defecto
    };
    //6. OPERADORES Y EXPRESIONES PARA CALCULAR EL PRECIO TOTAL
    $subtotal = $precioUnitario * $cantidad; //calculamos el subtotal multiplicando el precio unitario por la cantidad
    //descuento
    $descuento = 0.00; //inicializamos el descuento
    //estruvtura de control para aplicar el descuento si es institucional
    if ($esInstitucional) { //si es institucional, aplicamos un descuento del 10%
        $descuento = $subtotal * 0.10; //calculamos el descuento multiplicando el subtotal por el porcentaje de descuento   
    } 
    //EXPRESION FINAL
    $totalPagar = $subtotal - $descuento; //calculamos el total restando el descuento al subtotal
}
?>