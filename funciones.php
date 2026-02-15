<?php
/**
 * Archivo de funciones para consumir la API de Rick and Morty.
 * 
 * @package TareaAPI
 */

/**
 * Realiza una petición a la API y devuelve los datos descodificados.
 *
 * Esta función utiliza cURL para conectar con el endpoint proporcionado,
 * obtiene la respuesta en formato JSON y la convierte a un array asociativo.
 *
 * @param string $url La URL del endpoint de la API a consultar.
 * @return array|null Devuelve un array con los datos si la petición es correcta, o null si falla.
 */
function obtenerDatosApi($url) {
    // Iniciamos cURL
    $ch = curl_init();
    
    // Configuramos opciones
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    // Ejecutamos la petición
    $response = curl_exec($ch);
    
    // Cerramos la conexión
    curl_close($ch);
    
    // Decodificamos el JSON
    return json_decode($response, true);
}
?>
