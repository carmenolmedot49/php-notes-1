<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Laminas\Soap\AutoDiscover;
use Laminas\Soap\Server;
use Laminas\Soap\Server\DocumentLiteralWrapper;
use Laminas\Soap\Wsdl\ComplexTypeStrategy\ArrayOfTypeSequence;


class Utilidades {

    /**
     * Método para saludar
     * @param String $nombre
     * @return string
     * 
     */

    public function saludar ($nombre) {
        return "¡Bienvenida, " . $nombre . "!";

    }

       /**
     * Método para realizar un producto
     * @param float $num1
     * @param float $num2
     * @return float
     * 
     */

    public function producto ($num1, $num2) {
        return $num1 * $num2;
    }


}


    $serverUrl = "http://localhost/EjemploServicios/servicios/Utilidades.php"; 
    $wsdlFile = __DIR__ . '/Utilidades.wsdl';  /** Creamos una variable para guardar el archivo WSDL localmente */


    /** Si no existe el archivo WSDL, lo generamos automáticamente */
    if (!file_exists($wsdlFile)) {
        $soapAutoDiscover = new AutoDiscover(new ArrayOfTypeSequence()); /** Crear el objeto que va a permitir analizar la clase Utilidades y generar automáticamente el descriptor del servicio*/
        $soapAutoDiscover -> setBindingStyle(array('style' => 'document')); /** Decimos que el documento en sí va a ser estilo tipo documento  */
        $soapAutoDiscover -> setOperationBodyStyle(array('use' => 'literal')); /** Que el cuerpo de nuestro servicio va a coger literalmente toda la descripción */
        $soapAutoDiscover -> setClass('Utilidades'); /** Asignamos la clase que contiene los métodos que queremos exponer como operaciones del servicio SOAP */
        $soapAutoDiscover -> setUri($serverUrl); /** Establecemos la URL del servidor donde se va a publicar el servicio SOAP, esto es necesario para que el WSDL genere correctamente las rutas */

        // Generamos el XML como cadena y lo guardamos en un archivo físico
        $xml = $soapAutoDiscover->generate()->toXML();
        file_put_contents($wsdlFile, $xml);
    }


    /** Si se solicita el WSDL, devolvemos el XML guardado */
    if (isset($_GET['wsdl'])) {

        header("Content-Type: text/xml");
        readfile($wsdlFile); /** Leemos el archivo WSDL que ya está generado */
        exit;

    } else {

        $soap = new Server($wsdlFile); /** Usamos el archivo WSDL directamente para evitar autollamadas que dan error en PHP 8.4 */
        $soap -> setObject(new DocumentLiteralWrapper(new Utilidades()));
        $soap -> handle();  /** Atiende las peticiones SOAP del cliente: recibe la solicitud, llama al método de la clase y devuelve la respuesta. */

    }
