<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Laminas\Soap\Client;

// Crear el cliente SOAP apuntando al WSDL de nuestro servicio
$client = new Client("http://localhost/EjemploServicios/servicios/Utilidades.php?wsdl"); 

// Llamada correcta al método 'saludar'
$resultadoSaludar = $client->saludar(['nombre' => 'Carmen']);

// Imprimir resultados
echo "Mostrar resultado ";
echo "<br>";
print_r($resultadoSaludar->saludarResult);


// Espacios 
echo "<br>";
echo "<br>";


// Llamada a producto pasando los dos productos
$resultadoProducto = $client->producto(['num1' => 4, 'num2' => 30]);


// Imprimir resultados

echo "Mostrar resultado ";
echo "<br>";
print_r($resultadoProducto);
